@extends('layouts.admin')

@section('title', 'Detalles del Corto - Sistema de Evaluación')
@section('page-title', 'Detalles del Corto')

@section('content')
<div class="row">
    <!-- Información Principal -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-play-circle"></i>
                    {{ $corto->title }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Información General</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Director:</strong></td>
                                <td>{{ $corto->director }}</td>
                            </tr>
                            <tr>
                                <td><strong>Categoría:</strong></td>
                                <td>
                                    <span class="badge bg-secondary">{{ $corto->category->name }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Duración:</strong></td>
                                <td>{{ gmdate('i:s', $corto->duration) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Estado:</strong></td>
                                <td>
                                    @if($corto->evaluation_status == 'pending')
                                        <span class="badge bg-warning">Pendiente</span>
                                    @elseif($corto->evaluation_status == 'in_progress')
                                        <span class="badge bg-info">En Progreso</span>
                                    @else
                                        <span class="badge bg-success">Completado</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Curador:</strong></td>
                                <td>
                                    @if($corto->curator)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                {{ substr($corto->curator->name, 0, 1) }}
                                            </div>
                                            {{ $corto->curator->name }}
                                        </div>
                                    @else
                                        <span class="text-muted">Sin asignar</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Puntuación Final:</strong></td>
                                <td>
                                    @if($corto->final_score)
                                        <span class="badge bg-primary fs-6">{{ number_format($corto->final_score, 1) }}/10</span>
                                    @else
                                        <span class="text-muted">Sin evaluar</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Descripción</h6>
                        <p class="text-muted">{{ $corto->description ?: 'Sin descripción disponible' }}</p>
                        
                        @if($corto->curator_notes)
                            <h6>Notas del Curador</h6>
                            <div class="alert alert-info">
                                {{ $corto->curator_notes }}
                            </div>
                        @endif
                    </div>
                </div>

                @if($corto->video_url)
                    <div class="mt-4">
                        <h6>Video</h6>
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $corto->video_url }}" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Panel Lateral -->
    <div class="col-md-4">
        <!-- Progreso de Evaluación -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up"></i>
                    Progreso de Evaluación
                </h6>
            </div>
            <div class="card-body">
                @php
                    $progress = $corto->getProgressPercentage();
                @endphp
                <div class="text-center mb-3">
                    <div class="display-6 text-primary">{{ round($progress) }}%</div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" role="progressbar" 
                             style="width: {{ $progress }}%"
                             aria-valuenow="{{ $progress }}" 
                             aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="text-success fw-bold">{{ $corto->evaluations->count() }}</div>
                        <small class="text-muted">Evaluaciones</small>
                    </div>
                    <div class="col-6">
                        <div class="text-info fw-bold">{{ \App\Models\Subcategory::where('active', true)->count() }}</div>
                        <small class="text-muted">Total Criterios</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-gear"></i>
                    Acciones
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if(!$corto->curator)
                        <button class="btn btn-success" onclick="assignCorto({{ $corto->id }})">
                            <i class="bi bi-person-plus"></i> Asignar Curador
                        </button>
                    @else
                        <button class="btn btn-warning" onclick="reassignCorto({{ $corto->id }})">
                            <i class="bi bi-arrow-repeat"></i> Reasignar
                        </button>
                    @endif
                    
                    <a href="{{ route('admin.cortos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Lista
                    </a>
                </div>
            </div>
        </div>

        <!-- Información de Fechas -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-calendar"></i>
                    Fechas Importantes
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Creado:</strong></td>
                        <td>{{ $corto->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @if($corto->assigned_at)
                        <tr>
                            <td><strong>Asignado:</strong></td>
                            <td>{{ $corto->assigned_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endif
                    @if($corto->completed_at)
                        <tr>
                            <td><strong>Completado:</strong></td>
                            <td>{{ $corto->completed_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Evaluaciones por Subcategoría -->
@if($corto->evaluations->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i>
                    Evaluaciones por Criterio
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($evaluationsBySubcategory as $subcategoryName => $evaluations)
                        @php
                            $evaluation = $evaluations->first();
                        @endphp
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $subcategoryName }}</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-primary fs-6">{{ $evaluation->score }}/10</span>
                                        </div>
                                        <div>
                                            <small class="text-muted">
                                                Evaluado: {{ $evaluation->created_at->format('d/m/Y') }}
                                            </small>
                                        </div>
                                    </div>
                                    @if($evaluation->comments)
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <strong>Comentarios:</strong><br>
                                                {{ $evaluation->comments }}
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Modal para Asignar Corto -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar Corto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignForm">
                    <input type="hidden" id="cortoId" name="corto_id">
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Curador</label>
                        <select name="curator_id" class="form-select" required>
                            <option value="">Seleccionar curador</option>
                            @foreach(\App\Models\User::role('curator')->get() as $curator)
                                <option value="{{ $curator->id }}">{{ $curator->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmAssign">
                    <span class="loading">
                        <span class="spinner-border spinner-border-sm"></span>
                    </span>
                    Asignar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function assignCorto(cortoId) {
    document.getElementById('cortoId').value = cortoId;
    const modal = new bootstrap.Modal(document.getElementById('assignModal'));
    modal.show();
}

function reassignCorto(cortoId) {
    // Implementar reasignación
    showNotification('Función en desarrollo', 'info');
}

// Confirmar asignación
document.getElementById('confirmAssign').addEventListener('click', function() {
    const form = document.getElementById('assignForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    showLoading(this);
    
    makeRequest(`{{ url('admin/cortos') }}/${data.corto_id}/assign`, 'POST', data)
        .then(response => {
            hideLoading(this);
            if (response.success) {
                showNotification(response.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('assignModal')).hide();
                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification(response.message, 'error');
            }
        })
        .catch(error => {
            hideLoading(this);
            showNotification('Error al asignar corto', 'error');
        });
});
</script>
@endpush
