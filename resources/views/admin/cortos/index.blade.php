@extends('layouts.admin')

@section('title', 'Gestión de Cortos - Sistema de Evaluación')
@section('page-title', 'Gestión de Cortos')

@section('content')
<!-- Filtros Avanzados -->
<div class="filter-card">
    <h5 class="mb-3">
        <i class="bi bi-funnel"></i>
        Filtros Avanzados
    </h5>
    <form method="GET" action="{{ route('admin.cortos.index') }}" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Categoría</label>
            <select name="category_id" class="form-select">
                <option value="">Todas las categorías</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Estado</label>
            <select name="status" class="form-select">
                <option value="">Todos</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendientes</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En Progreso</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completados</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Curador</label>
            <select name="curator_id" class="form-select">
                <option value="">Todos</option>
                @foreach($curators as $curator)
                    <option value="{{ $curator->id }}" {{ request('curator_id') == $curator->id ? 'selected' : '' }}>
                        {{ $curator->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Buscar</label>
            <input type="text" name="search" class="form-control" placeholder="Título, director..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">
                <i class="bi bi-search"></i> Filtrar
            </button>
            <a href="{{ route('admin.cortos.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i>
            </a>
        </div>
    </form>
</div>

<!-- Acciones en Lote -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-gear"></i>
                    Acciones en Lote
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <select id="bulkCurator" class="form-select">
                                <option value="">Seleccionar curador</option>
                                @foreach($curators as $curator)
                                    <option value="{{ $curator->id }}">{{ $curator->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-success" id="bulkAssign">
                                <i class="bi bi-person-plus"></i> Asignar
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-warning" id="bulkReassign">
                            <i class="bi bi-arrow-repeat"></i> Reasignar Seleccionados
                        </button>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-info" id="exportSelected">
                            <i class="bi bi-download"></i> Exportar Seleccionados
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Cortos -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-collection-play"></i>
            Cortos ({{ $cortos->total() }})
        </h5>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" id="selectAll">
                <i class="bi bi-check-all"></i> Seleccionar Todo
            </button>
            <a href="{{ route('admin.cortos.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus"></i> Nuevo Corto
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($cortos->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                            <th>Título</th>
                            <th>Director</th>
                            <th>Categoría</th>
                            <th>Curador</th>
                            <th>Estado</th>
                            <th>Progreso</th>
                            <th>Puntuación</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cortos as $corto)
                        <tr>
                            <td>
                                <input type="checkbox" class="corto-checkbox" value="{{ $corto->id }}">
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-2">
                                        <i class="bi bi-play-circle text-primary"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $corto->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ gmdate('i:s', $corto->duration) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $corto->director }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $corto->category->name }}</span>
                            </td>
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
                                <div class="progress" style="width: 80px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $progress }}%"
                                         aria-valuenow="{{ $progress }}" 
                                         aria-valuemin="0" aria-valuemax="100">
                                        {{ round($progress) }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($corto->final_score)
                                    <span class="badge bg-primary">{{ number_format($corto->final_score, 1) }}/10</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $corto->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewCorto({{ $corto->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if(!$corto->curator)
                                        <button class="btn btn-sm btn-outline-success" onclick="assignCorto({{ $corto->id }})">
                                            <i class="bi bi-person-plus"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-outline-warning" onclick="reassignCorto({{ $corto->id }})">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    @endif
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteCorto({{ $corto->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    Mostrando {{ $cortos->firstItem() }} a {{ $cortos->lastItem() }} de {{ $cortos->total() }} resultados
                </div>
                <div>
                    {{ $cortos->appends(request()->query())->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-collection-play text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">No se encontraron cortos</h5>
                <p class="text-muted">Intenta ajustar los filtros o crear un nuevo corto.</p>
                <a href="{{ route('admin.cortos.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Crear Nuevo Corto
                </a>
            </div>
        @endif
    </div>
</div>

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
                            @foreach($curators as $curator)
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
// Seleccionar todos los cortos
document.getElementById('selectAllCheckbox').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.corto-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Asignación en lote
document.getElementById('bulkAssign').addEventListener('click', function() {
    const selectedIds = getSelectedCortos();
    const curatorId = document.getElementById('bulkCurator').value;
    
    if (selectedIds.length === 0) {
        showNotification('Selecciona al menos un corto', 'warning');
        return;
    }
    
    if (!curatorId) {
        showNotification('Selecciona un curador', 'warning');
        return;
    }
    
    if (confirm(`¿Asignar ${selectedIds.length} cortos al curador seleccionado?`)) {
        makeRequest('{{ route("admin.cortos.bulk_assign") }}', 'POST', {
            corto_ids: selectedIds,
            curator_id: curatorId
        })
        .then(response => {
            if (response.success) {
                showNotification(response.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification(response.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Error al asignar cortos', 'error');
        });
    }
});

// Funciones individuales
function assignCorto(cortoId) {
    document.getElementById('cortoId').value = cortoId;
    const modal = new bootstrap.Modal(document.getElementById('assignModal'));
    modal.show();
}

function viewCorto(cortoId) {
    window.open(`{{ url('admin/cortos') }}/${cortoId}`, '_blank');
}

function reassignCorto(cortoId) {
    // Implementar reasignación
    showNotification('Función en desarrollo', 'info');
}

function deleteCorto(cortoId) {
    if (confirm('¿Estás seguro de eliminar este corto?')) {
        // Implementar eliminación
        showNotification('Función en desarrollo', 'info');
    }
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

function getSelectedCortos() {
    const checkboxes = document.querySelectorAll('.corto-checkbox:checked');
    return Array.from(checkboxes).map(checkbox => checkbox.value);
}
</script>
@endpush
