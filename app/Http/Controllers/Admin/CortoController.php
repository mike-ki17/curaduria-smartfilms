<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Corto;
use App\Models\Category;
use App\Models\User;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CortoController extends Controller
{
    public function index(Request $request)
    {
        $query = Corto::with(['category', 'curator', 'evaluations']);

        // Filtros
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('evaluation_status', $request->status);
        }

        if ($request->filled('curator_id')) {
            $query->where('curator_id', $request->curator_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('director', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $cortos = $query->paginate(15);
        $categories = Category::where('active', true)->get();
        $curators = User::role('curator')->get();

        return view('admin.cortos.index', compact('cortos', 'categories', 'curators'));
    }

    public function show(Corto $corto)
    {
        $corto->load(['category', 'curator', 'evaluations.subcategory']);
        $evaluationsBySubcategory = $corto->evaluations->groupBy('subcategory.name');
        
        return view('admin.cortos.show', compact('corto', 'evaluationsBySubcategory'));
    }

    public function assign(Request $request, Corto $corto)
    {
        $request->validate([
            'curator_id' => 'required|exists:users,id'
        ]);

        $corto->update([
            'curator_id' => $request->curator_id,
            'assigned_at' => now(),
            'evaluation_status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Corto asignado exitosamente'
        ]);
    }

    public function bulkAssign(Request $request)
    {
        $request->validate([
            'corto_ids' => 'required|array',
            'curator_id' => 'required|exists:users,id'
        ]);

        $assigned = Corto::whereIn('id', $request->corto_ids)
            ->whereNull('curator_id')
            ->update([
                'curator_id' => $request->curator_id,
                'assigned_at' => now(),
                'evaluation_status' => 'pending'
            ]);

        return response()->json([
            'success' => true,
            'message' => "Se asignaron {$assigned} cortos exitosamente"
        ]);
    }

    public function statistics()
    {
        $stats = [
            'total_cortos' => Corto::count(),
            'pending_cortos' => Corto::where('evaluation_status', 'pending')->count(),
            'in_progress_cortos' => Corto::where('evaluation_status', 'in_progress')->count(),
            'completed_cortos' => Corto::where('evaluation_status', 'completed')->count(),
            'unassigned_cortos' => Corto::whereNull('curator_id')->count(),
        ];

        // Estadísticas por categoría
        $categoryStats = Category::withCount(['cortos as total', 'cortos as pending' => function($query) {
            $query->where('evaluation_status', 'pending');
        }, 'cortos as completed' => function($query) {
            $query->where('evaluation_status', 'completed');
        }])->get();

        // Estadísticas por curador
        $curatorStats = User::role('curator')
            ->withCount(['assignedCortos as total', 'assignedCortos as completed' => function($query) {
                $query->where('evaluation_status', 'completed');
            }])
            ->get()
            ->map(function($curator) {
                $curator->completion_rate = $curator->total > 0 
                    ? round(($curator->completed / $curator->total) * 100, 2) 
                    : 0;
                return $curator;
            });

        // Progreso promedio por subcategoría
        $subcategoryProgress = DB::table('evaluations')
            ->join('subcategories', 'evaluations.subcategory_id', '=', 'subcategories.id')
            ->select('subcategories.name', DB::raw('AVG(evaluations.score) as avg_score'), DB::raw('COUNT(*) as total_evaluations'))
            ->groupBy('subcategories.id', 'subcategories.name')
            ->get();

        return view('admin.statistics', compact('stats', 'categoryStats', 'curatorStats', 'subcategoryProgress'));
    }
}

