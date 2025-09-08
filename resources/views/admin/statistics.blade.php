@extends('layouts.admin')

@section('title', 'Estadísticas Avanzadas - Sistema de Evaluación')
@section('page-title', 'Estadísticas y Reportes')

@section('content')
<!-- Estadísticas Generales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-number">{{ $stats['total_cortos'] }}</div>
            <div class="stats-label">
                <i class="bi bi-collection-play"></i>
                Total Cortos
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card warning">
            <div class="stats-number">{{ $stats['pending_cortos'] }}</div>
            <div class="stats-label">
                <i class="bi bi-clock"></i>
                Pendientes
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card success">
            <div class="stats-number">{{ $stats['completed_cortos'] }}</div>
            <div class="stats-label">
                <i class="bi bi-check-circle"></i>
                Completados
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card info">
            <div class="stats-number">{{ $stats['unassigned_cortos'] }}</div>
            <div class="stats-label">
                <i class="bi bi-person-x"></i>
                Sin Asignar
            </div>
        </div>
    </div>
</div>

<!-- Gráficos -->
<div class="row mb-4">
    <!-- Gráfico de Estado de Cortos -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart"></i>
                    Distribución por Estado
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Categorías -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-bar-chart"></i>
                    Cortos por Categoría
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas por Categoría -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-tags"></i>
                    Estadísticas Detalladas por Categoría
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th>Total Cortos</th>
                                <th>Pendientes</th>
                                <th>En Progreso</th>
                                <th>Completados</th>
                                <th>% Completado</th>
                                <th>Puntuación Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categoryStats as $category)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">
                                            <i class="bi bi-tag text-primary"></i>
                                        </div>
                                        {{ $category->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $category->total }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $category->pending }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $category->total - $category->pending - $category->completed }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $category->completed }}</span>
                                </td>
                                <td>
                                    @php
                                        $percentage = $category->total > 0 ? round(($category->completed / $category->total) * 100, 1) : 0;
                                    @endphp
                                    <div class="progress" style="width: 100px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $percentage }}%"
                                             aria-valuenow="{{ $percentage }}" 
                                             aria-valuemin="0" aria-valuemax="100">
                                            {{ $percentage }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $avgScore = \App\Models\Corto::where('category_id', $category->id)
                                            ->whereNotNull('final_score')
                                            ->avg('final_score');
                                    @endphp
                                    @if($avgScore)
                                        <span class="badge bg-primary">{{ number_format($avgScore, 1) }}/10</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progreso de Curadores -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-people"></i>
                    Rendimiento de Curadores
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Curador</th>
                                <th>Total Asignados</th>
                                <th>Completados</th>
                                <th>En Progreso</th>
                                <th>Pendientes</th>
                                <th>% Completado</th>
                                <th>Puntuación Promedio</th>
                                <th>Eficiencia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($curatorStats as $curator)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            {{ substr($curator->name, 0, 1) }}
                                        </div>
                                        {{ $curator->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $curator->total }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $curator->completed }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $curator->total - $curator->completed - $curator->pending }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $curator->pending }}</span>
                                </td>
                                <td>
                                    <div class="progress" style="width: 100px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $curator->completion_rate }}%"
                                             aria-valuenow="{{ $curator->completion_rate }}" 
                                             aria-valuemin="0" aria-valuemax="100">
                                            {{ $curator->completion_rate }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $avgScore = \App\Models\Corto::where('curator_id', $curator->id)
                                            ->whereNotNull('final_score')
                                            ->avg('final_score');
                                    @endphp
                                    @if($avgScore)
                                        <span class="badge bg-primary">{{ number_format($avgScore, 1) }}/10</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($curator->completion_rate >= 80)
                                        <span class="badge bg-success">Excelente</span>
                                    @elseif($curator->completion_rate >= 60)
                                        <span class="badge bg-warning">Bueno</span>
                                    @else
                                        <span class="badge bg-danger">Necesita Mejora</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progreso por Subcategoría -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i>
                    Evaluación por Subcategoría
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Subcategoría</th>
                                <th>Total Evaluaciones</th>
                                <th>Puntuación Promedio</th>
                                <th>Puntuación Máxima</th>
                                <th>Puntuación Mínima</th>
                                <th>Distribución</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subcategoryProgress as $subcategory)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">
                                            <i class="bi bi-list-check text-primary"></i>
                                        </div>
                                        {{ $subcategory->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $subcategory->total_evaluations }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ number_format($subcategory->avg_score, 1) }}/10</span>
                                </td>
                                <td>
                                    @php
                                        $maxScore = \App\Models\Evaluation::where('subcategory_id', 
                                            \App\Models\Subcategory::where('name', $subcategory->name)->first()->id)
                                            ->max('score');
                                    @endphp
                                    <span class="badge bg-success">{{ $maxScore ?? '-' }}</span>
                                </td>
                                <td>
                                    @php
                                        $minScore = \App\Models\Evaluation::where('subcategory_id', 
                                            \App\Models\Subcategory::where('name', $subcategory->name)->first()->id)
                                            ->min('score');
                                    @endphp
                                    <span class="badge bg-warning">{{ $minScore ?? '-' }}</span>
                                </td>
                                <td>
                                    <div class="progress" style="width: 120px;">
                                        <div class="progress-bar bg-primary" role="progressbar" 
                                             style="width: {{ ($subcategory->avg_score / 10) * 100 }}%"
                                             aria-valuenow="{{ $subcategory->avg_score }}" 
                                             aria-valuemin="0" aria-valuemax="10">
                                            {{ number_format($subcategory->avg_score, 1) }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Gráfico de Estado de Cortos
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pendientes', 'En Progreso', 'Completados'],
        datasets: [{
            data: [
                {{ $stats['pending_cortos'] }},
                {{ $stats['total_cortos'] - $stats['pending_cortos'] - $stats['completed_cortos'] }},
                {{ $stats['completed_cortos'] }}
            ],
            backgroundColor: [
                '#f39c12',
                '#3498db',
                '#27ae60'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Gráfico de Categorías
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: [
            @foreach($categoryStats as $category)
                '{{ $category->name }}',
            @endforeach
        ],
        datasets: [{
            label: 'Total Cortos',
            data: [
                @foreach($categoryStats as $category)
                    {{ $category->total }},
                @endforeach
            ],
            backgroundColor: '#3498db',
            borderColor: '#2980b9',
            borderWidth: 1
        }, {
            label: 'Completados',
            data: [
                @foreach($categoryStats as $category)
                    {{ $category->completed }},
                @endforeach
            ],
            backgroundColor: '#27ae60',
            borderColor: '#229954',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});
</script>
@endpush

