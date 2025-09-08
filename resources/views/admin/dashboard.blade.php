@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">
                <i class="fas fa-tachometer-alt me-2"></i>
                Panel de Administración
            </h1>
        </div>
    </div>

    <!-- Estadísticas generales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-film fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ $stats['total_cortos'] }}</h4>
                            <small>Total Cortos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-clock fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ $stats['pending_cortos'] }}</h4>
                            <small>Pendientes</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ $stats['completed_cortos'] }}</h4>
                            <small>Completados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ $stats['total_curators'] }}</h4>
                            <small>Curadores</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones rápidas -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-primary w-100 mb-2" onclick="distributeCortos()">
                                <i class="fas fa-random me-2"></i>
                                Distribuir Cortos Automáticamente
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-warning w-100 mb-2" onclick="redistributeCortos()">
                                <i class="fas fa-sync me-2"></i>
                                Redistribuir Todos los Cortos
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progreso por curador -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Progreso por Curador
                    </h5>
                </div>
                <div class="card-body">
                    @if($curatorProgress->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Curador</th>
                                        <th>Asignados</th>
                                        <th>Completados</th>
                                        <th>Progreso</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($curatorProgress as $progress)
                                        <tr>
                                            <td>
                                                <i class="fas fa-user me-2"></i>
                                                {{ $progress['name'] }}
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $progress['assigned'] }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">{{ $progress['completed'] }}</span>
                                            </td>
                                            <td>
                                                <div class="progress" style="width: 100px;">
                                                    <div class="progress-bar" 
                                                         role="progressbar" 
                                                         style="width: {{ $progress['percentage'] }}%"
                                                         aria-valuenow="{{ $progress['percentage'] }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        {{ $progress['percentage'] }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        onclick="viewCuratorDetails({{ $progress['curator_id'] ?? 'null' }})">
                                                    <i class="fas fa-eye"></i> Ver Detalles
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <p>No hay curadores registrados en el sistema</p>
                            <button class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Agregar Curador
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function distributeCortos() {
    if (confirm('¿Está seguro de distribuir los cortos automáticamente?')) {
        fetch('{{ route('admin.distribute.cortos') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error al distribuir cortos');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error en la comunicación con el servidor');
        });
    }
}

function redistributeCortos() {
    if (confirm('¿Está seguro de redistribuir TODOS los cortos? Esto eliminará las evaluaciones existentes.')) {
        // Implementar redistribución completa
        alert('Funcionalidad de redistribución completa por implementar');
    }
}

function viewCuratorDetails(curatorId) {
    // Implementar modal o página de detalles del curador
    alert('Vista de detalles del curador por implementar');
}
</script>
@endsection