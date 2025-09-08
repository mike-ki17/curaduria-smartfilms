<?php
namespace App\Http\Controllers\Curator;

use App\Http\Controllers\Controller;
use App\Models\Corto;
use App\Models\Subcategory;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CuratorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:curator']);
    }

    public function dashboard()
    {
        $curator = Auth::user();
        
        $assignedCortos = $curator->assignedCortos()
            ->with(['category', 'evaluations'])
            ->get();

        $stats = [
            'total_assigned' => $assignedCortos->count(),
            'completed' => $assignedCortos->where('evaluation_status', 'completed')->count(),
            'in_progress' => $assignedCortos->where('evaluation_status', 'in_progress')->count(),
            'pending' => $assignedCortos->where('evaluation_status', 'pending')->count(),
        ];

        return view('curator.dashboard', compact('assignedCortos', 'stats'));
    }

    public function showCorto(Corto $corto)
    {
        // Verificar que el curador puede acceder a este corto
        if ($corto->curator_id !== Auth::id()) {
            abort(403, 'No tienes permiso para evaluar este corto.');
        }

        $subcategories = Subcategory::where('active', true)->get();
        $existingEvaluations = $corto->evaluations()
            ->where('curator_id', Auth::id())
            ->get()
            ->keyBy('subcategory_id');

        return view('curator.evaluate', compact('corto', 'subcategories', 'existingEvaluations'));
    }

    public function saveEvaluation(Request $request, Corto $corto)
    {
        if ($corto->curator_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'evaluations' => 'required|array',
            'evaluations.*.subcategory_id' => 'required|exists:subcategories,id',
            'evaluations.*.score' => 'required|integer|min:1|max:10',
            'evaluations.*.comments' => 'nullable|string|max:1000',
        ]);

        foreach ($request->evaluations as $evaluationData) {
            Evaluation::updateOrCreate(
                [
                    'corto_id' => $corto->id,
                    'subcategory_id' => $evaluationData['subcategory_id'],
                    'curator_id' => Auth::id()
                ],
                [
                    'score' => $evaluationData['score'],
                    'comments' => $evaluationData['comments'] ?? null
                ]
            );
        }

        // Actualizar estado del corto
        $totalSubcategories = Subcategory::where('active', true)->count();
        $completedEvaluations = $corto->evaluations()->where('curator_id', Auth::id())->count();

        if ($completedEvaluations >= $totalSubcategories) {
            // Calcular puntaje final
            $finalScore = $corto->evaluations()
                ->where('curator_id', Auth::id())
                ->avg('score');

            $corto->update([
                'evaluation_status' => 'completed',
                'completed_at' => now(),
                'final_score' => $finalScore
            ]);
        } else {
            $corto->update(['evaluation_status' => 'in_progress']);
        }

        return redirect()->route('curator.dashboard')
            ->with('success', 'Evaluación guardada exitosamente');
    }
}