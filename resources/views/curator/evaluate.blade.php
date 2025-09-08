@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3>Evaluar Corto: {{ $corto->title }}</h3>
                    <a href="{{ route('curator.dashboard') }}" class="btn btn-secondary btn-sm float-end">Volver</a>
                </div>

                <div class="card-body">
                    <!-- Información del Corto -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h5>Información del Corto</h5>
                            <p><strong>Director:</strong> {{ $corto->director }}</p>
                            <p><strong>Categoría:</strong> {{ $corto->category->name }}</p>
                            <p><strong>Duración:</strong> {{ gmdate('i:s', $corto->duration) }}</p>
                            <p><strong>Descripción:</strong> {{ $corto->description }}</p>
                        </div>
                        <div class="col-md-4">
                            <div class="embed-responsive embed-responsive-16by9">
                                <iframe class="embed-responsive-item" src="{{ $corto->video_url }}" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario de Evaluación -->
                    <form action="{{ route('curator.cortos.save_evaluation', $corto) }}" method="POST">
                        @csrf
                        
                        <div class="card">
                            <div class="card-header">
                                <h5>Criterios de Evaluación</h5>
                            </div>
                            <div class="card-body">
                                @foreach($subcategories as $subcategory)
                                    @php
                                        $existingEvaluation = $existingEvaluations->get($subcategory->id);
                                    @endphp
                                    <div class="mb-4 border-bottom pb-3">
                                        <h6>{{ $subcategory->name }}</h6>
                                        <p class="text-muted">{{ $subcategory->description }}</p>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Puntuación (1-{{ $subcategory->max_score }})</label>
                                                <select name="evaluations[{{ $loop->index }}][score]" class="form-select" required>
                                                    <option value="">Seleccionar puntuación</option>
                                                    @for($i = 1; $i <= $subcategory->max_score; $i++)
                                                        <option value="{{ $i }}" 
                                                            {{ $existingEvaluation && $existingEvaluation->score == $i ? 'selected' : '' }}>
                                                            {{ $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                <input type="hidden" name="evaluations[{{ $loop->index }}][subcategory_id]" value="{{ $subcategory->id }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Comentarios (opcional)</label>
                                                <textarea name="evaluations[{{ $loop->index }}][comments]" 
                                                          class="form-control" 
                                                          rows="3" 
                                                          placeholder="Comentarios sobre esta evaluación...">{{ $existingEvaluation ? $existingEvaluation->comments : '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success">Guardar Evaluación</button>
                            <a href="{{ route('curator.dashboard') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection