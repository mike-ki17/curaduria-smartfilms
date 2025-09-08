<?php
namespace App\Services;

use App\Models\Corto;
use App\Models\User;
use App\Models\Category;

class DistributionService
{
    public function distributeCortos($categoryId = null)
    {
        // Obtener curadores activos
        $curators = User::role('curator')->get();
        
        if ($curators->isEmpty()) {
            throw new \Exception('No hay curadores disponibles para asignación');
        }

        // Obtener cortos sin asignar
        $query = Corto::whereNull('curator_id');
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        $cortos = $query->get();
        
        if ($cortos->isEmpty()) {
            throw new \Exception('No hay cortos disponibles para distribución');
        }

        // Distribuir equitativamente
        $totalCortos = $cortos->count();
        $totalCurators = $curators->count();
        $cortosPerCurator = intval($totalCortos / $totalCurators);
        $remainingCortos = $totalCortos % $totalCurators;

        $distributed = 0;
        $curatorIndex = 0;

        foreach ($cortos as $index => $corto) {
            $curator = $curators[$curatorIndex];
            
            $corto->update([
                'curator_id' => $curator->id,
                'assigned_at' => now(),
                'evaluation_status' => 'pending'
            ]);

            $distributed++;

            // Rotar curadores
            if (($index + 1) % $cortosPerCurator === 0 && $curatorIndex < $totalCurators - 1) {
                $curatorIndex++;
            }
        }

        return [
            'distributed' => $distributed,
            'curators' => $totalCurators,
            'cortos_per_curator' => $cortosPerCurator,
            'remaining' => $remainingCortos
        ];
    }

    public function redistributeCortos()
    {
        // Resetear asignaciones actuales
        Corto::update([
            'curator_id' => null,
            'assigned_at' => null,
            'evaluation_status' => 'pending'
        ]);

        // Eliminar evaluaciones existentes
        \App\Models\Evaluation::truncate();

        // Redistribuir
        return $this->distributeCortos();
    }

    public function getCuratorWorkload()
    {
        return User::role('curator')
            ->withCount(['assignedCortos as total_assigned'])
            ->withCount(['assignedCortos as completed' => function ($query) {
                $query->where('evaluation_status', 'completed');
            }])
            ->withCount(['assignedCortos as pending' => function ($query) {
                $query->where('evaluation_status', 'pending');
            }])
            ->get()
            ->map(function ($curator) {
                return [
                    'id' => $curator->id,
                    'name' => $curator->name,
                    'total_assigned' => $curator->total_assigned,
                    'completed' => $curator->completed,
                    'pending' => $curator->pending,
                    'percentage' => $curator->total_assigned > 0 
                        ? round(($curator->completed / $curator->total_assigned) * 100, 2) 
                        : 0
                ];
            });
    }
}