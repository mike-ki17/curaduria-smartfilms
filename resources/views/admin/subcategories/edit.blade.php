@extends('layouts.admin')

@section('title', 'Editar Subcategoría - Sistema de Evaluación')
@section('page-title', 'Editar Subcategoría')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil"></i>
                    Editar Subcategoría: {{ $subcategory->name }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.subcategories.update', $subcategory) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre de la Subcategoría *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $subcategory->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Describe qué aspectos se evaluarán en esta subcategoría...">{{ old('description', $subcategory->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="max_score" class="form-label">Puntuación Máxima *</label>
                        <select class="form-select @error('max_score') is-invalid @enderror" 
                                id="max_score" name="max_score" required>
                            <option value="">Seleccionar puntuación máxima</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('max_score', $subcategory->max_score) == $i ? 'selected' : '' }}>
                                    {{ $i }} punto{{ $i > 1 ? 's' : '' }}
                                </option>
                            @endfor
                        </select>
                        @error('max_score')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            La puntuación máxima que se puede asignar en esta subcategoría.
                        </small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="active" name="active" 
                                   {{ old('active', $subcategory->active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">
                                Subcategoría activa
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            Las subcategorías inactivas no aparecerán en los formularios de evaluación.
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check"></i> Actualizar Subcategoría
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

