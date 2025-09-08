@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Panel de Curador</h3>
                </div>

                <div class="card-body">
                    <!-- Estadísticas -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h4>{{ $stats['total_assigned'] }}</h4>
                                    <p>Total Asignados</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h4>{{ $stats['pending'] }}</h4>
                                    <p>Pendientes</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h4>{{ $stats['in_progress'] }}</h4>
                                    <p>En Progreso</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h4>{{ $stats['completed'] }}</h4>
                                    <p>Completados</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Cortos Asignados -->
                    <div class="card">
                        <div class="card-header">
                            <h5>Cortos Asignados</h5>
                        </div>
                        <div class="card-body">
                            @if($assignedCortos->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Título</th>
                                                <th>Director</th>
                                                <th>Categoría</th>
                                                <th>Duración</th>
                                                <th>Estado</th>
                                                <th>Progreso</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assignedCortos as $corto)
                                            <tr>
                                                <td>{{ $corto->title }}</td>
                                                <td>{{ $corto->director }}</td>
                                                <td>{{ $corto->category->name }}</td>
                                                <td>{{ gmdate('i:s', $corto->duration) }}</td>
                                                <td>
                                                    @if($corto->evaluation_status == 'pending')
                                                        <span class="badge bg-warning">Pendiente</span>
                                                    @elseif($corto->evaluation_status == 'in_progress')
                                                        <span class="badge bg-info">En Progreso</span>
                                                    @else
                                                        <span class="badge bg-success">Completado</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $progress = $corto->getProgressPercentage();
                                                    @endphp
                                                    <div class="progress" style="width: 100px;">
                                                        <div class="progress-bar" role="progressbar" 
                                                             style="width: {{ $progress }}%"
                                                             aria-valuenow="{{ $progress }}" 
                                                             aria-valuemin="0" aria-valuemax="100">
                                                            {{ round($progress) }}%
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="{{ route('curator.cortos.evaluate', $corto) }}" 
                                                       class="btn btn-sm btn-primary">
                                                        {{ $corto->evaluation_status == 'completed' ? 'Ver Evaluación' : 'Evaluar' }}
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No tienes cortos asignados por el momento.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection