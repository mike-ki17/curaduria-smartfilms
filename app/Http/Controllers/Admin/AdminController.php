<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Corto;
use App\Models\User;
use App\Models\Category;
use App\Models\Subcategory;
use App\Services\DistributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    protected $distributionService;

    public function __construct(DistributionService $distributionService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->distributionService = $distributionService;
    }

    public function dashboard(Request $request)
    {
        // Estadísticas generales
        $stats = [
            'total_cortos' => Corto::count(),
            'pending_cortos' => Corto::where('evaluation_status', 'pending')->count(),
            'completed_cortos' => Corto::where('evaluation_status', 'completed')->count(),
            'total_curators' => User::role('curator')->count(),
            'unassigned_cortos' => Corto::whereNull('curator_id')->count(),
            'total_categories' => Category::count(),
            'total_subcategories' => Subcategory::count(),
        ];

        // Progreso de curadores con filtros
        $curatorQuery = User::role('curator')->with('assignedCortos');
        
        if ($request->filled('category_id')) {
            $curatorQuery->whereHas('assignedCortos', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $curatorProgress = $curatorQuery->get()->map(function ($curator) {
            $assigned = $curator->assignedCortos->count();
            $completed = $curator->assignedCortos->where('evaluation_status', 'completed')->count();
            $inProgress = $curator->assignedCortos->where('evaluation_status', 'in_progress')->count();
            
            return [
                'id' => $curator->id,
                'name' => $curator->name,
                'email' => $curator->email,
                'assigned' => $assigned,
                'completed' => $completed,
                'in_progress' => $inProgress,
                'pending' => $assigned - $completed - $inProgress,
                'percentage' => $assigned > 0 ? round(($completed / $assigned) * 100, 2) : 0
            ];
        });

        // Estadísticas por categoría
        $categoryStats = Category::withCount([
            'cortos as total',
            'cortos as pending' => function($query) {
                $query->where('evaluation_status', 'pending');
            },
            'cortos as completed' => function($query) {
                $query->where('evaluation_status', 'completed');
            }
        ])->get();

        // Cortos recientes
        $recentCortos = Corto::with(['category', 'curator'])
            ->latest()
            ->limit(10)
            ->get();

        // Progreso de evaluación por subcategoría
        $subcategoryProgress = DB::table('evaluations')
            ->join('subcategories', 'evaluations.subcategory_id', '=', 'subcategories.id')
            ->select('subcategories.name', DB::raw('AVG(evaluations.score) as avg_score'), DB::raw('COUNT(*) as total_evaluations'))
            ->groupBy('subcategories.id', 'subcategories.name')
            ->orderBy('avg_score', 'desc')
            ->get();

        $categories = Category::where('active', true)->get();

        return view('admin.dashboard', compact(
            'stats', 
            'curatorProgress', 
            'categoryStats', 
            'recentCortos', 
            'subcategoryProgress',
            'categories'
        ));
    }

    public function distributeCortos(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'method' => 'required|in:equal,weighted,random'
        ]);

        $categoryId = $request->input('category_id');
        $method = $request->input('method', 'equal');
        
        try {
            $result = $this->distributionService->distributeCortos($categoryId, $method);

            return response()->json([
                'success' => true,
                'message' => "Se distribuyeron {$result['distributed']} cortos entre {$result['curators']} curadores",
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function reassignCorto(Request $request, Corto $corto)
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
            'message' => 'Corto reasignado exitosamente'
        ]);
    }

    public function bulkReassign(Request $request)
    {
        $request->validate([
            'corto_ids' => 'required|array',
            'curator_id' => 'required|exists:users,id'
        ]);

        $updated = Corto::whereIn('id', $request->corto_ids)
            ->update([
                'curator_id' => $request->curator_id,
                'assigned_at' => now(),
                'evaluation_status' => 'pending'
            ]);

        return response()->json([
            'success' => true,
            'message' => "Se reasignaron {$updated} cortos exitosamente"
        ]);
    }

    public function getCuratorWorkload()
    {
        $workload = $this->distributionService->getCuratorWorkload();
        
        return response()->json([
            'success' => true,
            'data' => $workload
        ]);
    }
}