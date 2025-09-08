@extends('layouts.admin')

@section('title', 'Gestión de Subcategorías - Sistema de Evaluación')
@section('page-title', 'Gestión de Subcategorías')

@section('content')
<!-- Acciones -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i>
                    Gestión de Subcategorías
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Administra los criterios de evaluación para los cortos</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus"></i> Nueva Subcategoría
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Subcategorías -->
<div class="row">
    @foreach($subcategories as $subcategory)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $subcategory->name }}</h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.subcategories.edit', $subcategory) }}">
                            <i class="bi bi-pencil"></i> Editar
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="deleteSubcategory({{ $subcategory->id }})">
                            <i class="bi bi-trash"></i> Eliminar
                        </a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <p class="card-text">{{ $subcategory->description ?: 'Sin descripción' }}</p>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="text-primary fw-bold">{{ $subcategory->evaluations_count }}</div>
                        <small class="text-muted">Evaluaciones</small>
                    </div>
                    <div class="col-6">
                        <div class="text-success fw-bold">{{ $subcategory->max_score }}</div>
                        <small class="text-muted">Puntos Máx.</small>
                    </div>
                </div>
                <div class="mt-3">
                    @if($subcategory->active)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Activa
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle"></i> Inactiva
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                <small class="text-muted">
                    Creada: {{ $subcategory->created_at->format('d/m/Y') }}
                </small>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($subcategories->count() === 0)
<div class="text-center py-5">
    <i class="bi bi-list-ul text-muted" style="font-size: 3rem;"></i>
    <h5 class="text-muted mt-3">No hay subcategorías</h5>
    <p class="text-muted">Crea los criterios de evaluación para los cortos.</p>
    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Crear Primera Subcategoría
    </a>
</div>
@endif

<!-- Modal de Confirmación -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que quieres eliminar esta subcategoría?</p>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Advertencia:</strong> Esta acción no se puede deshacer y puede afectar las evaluaciones asociadas.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    <span class="loading">
                        <span class="spinner-border spinner-border-sm"></span>
                    </span>
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let subcategoryToDelete = null;

function deleteSubcategory(subcategoryId) {
    subcategoryToDelete = subcategoryId;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

document.getElementById('confirmDelete').addEventListener('click', function() {
    if (subcategoryToDelete) {
        showLoading(this);
        
        makeRequest(`/admin/subcategories/${subcategoryToDelete}`, 'DELETE')
            .then(response => {
                hideLoading(this);
                if (response.success) {
                    showNotification('Subcategoría eliminada exitosamente', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showNotification(response.message || 'Error al eliminar subcategoría', 'error');
                }
            })
            .catch(error => {
                hideLoading(this);
                showNotification('Error al eliminar subcategoría', 'error');
            });
    }
});
</script>
@endpush

