@extends('layouts.app')

@section('title', 'Dejar Reseña')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-star"></i> Dejar Reseña</h4>
                </div>
                <div class="card-body">
                    <!-- Información de la cita -->
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle"></i> Información de la Cita</h5>
                        <p class="mb-1"><strong>Servicio:</strong> {{ $cita->servicio->nombre }}</p>
                        <p class="mb-1"><strong>Fecha:</strong> {{ $cita->fecha->format('d/m/Y') }}</p>
                        <p class="mb-0"><strong>Precio:</strong> ${{ number_format($cita->precio_final, 2) }}</p>
                    </div>

                    <!-- Formulario de reseña -->
                    <form method="POST" action="{{ route('cliente.resenas.guardar', $cita) }}">
                        @csrf

                        <!-- Calificación -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-star-fill text-warning"></i> Calificación *
                            </label>
                            <div class="star-rating">
                                <input type="radio" name="calificacion" value="5" id="star5" {{ old('calificacion') == 5 ? 'checked' : '' }} required>
                                <label for="star5" title="5 estrellas">★</label>
                                
                                <input type="radio" name="calificacion" value="4" id="star4" {{ old('calificacion') == 4 ? 'checked' : '' }}>
                                <label for="star4" title="4 estrellas">★</label>
                                
                                <input type="radio" name="calificacion" value="3" id="star3" {{ old('calificacion') == 3 ? 'checked' : '' }}>
                                <label for="star3" title="3 estrellas">★</label>
                                
                                <input type="radio" name="calificacion" value="2" id="star2" {{ old('calificacion') == 2 ? 'checked' : '' }}>
                                <label for="star2" title="2 estrellas">★</label>
                                
                                <input type="radio" name="calificacion" value="1" id="star1" {{ old('calificacion') == 1 ? 'checked' : '' }}>
                                <label for="star1" title="1 estrella">★</label>
                            </div>
                            @error('calificacion')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Comentario -->
                        <div class="mb-4">
                            <label for="comentario" class="form-label">
                                <i class="bi bi-chat-left-text"></i> Comentario (Opcional)
                            </label>
                            <textarea 
                                name="comentario" 
                                id="comentario" 
                                class="form-control @error('comentario') is-invalid @enderror" 
                                rows="5"
                                maxlength="500"
                                placeholder="Cuéntanos sobre tu experiencia...">{{ old('comentario') }}</textarea>
                            <small class="text-muted">Máximo 500 caracteres</small>
                            @error('comentario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> Enviar Reseña
                            </button>
                            <a href="{{ route('cliente.mis-citas') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información adicional -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6><i class="bi bi-info-circle text-info"></i> Tu opinión es importante</h6>
                    <p class="mb-0 small text-muted">
                        Las reseñas nos ayudan a mejorar nuestro servicio. Tu comentario será visible 
                        públicamente para otros clientes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Estrellas interactivas */
.star-rating {
    direction: rtl;
    display: inline-flex;
    font-size: 3rem;
}

.star-rating input[type="radio"] {
    display: none;
}

.star-rating label {
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.star-rating input[type="radio"]:checked ~ label,
.star-rating:not(:checked) label:hover,
.star-rating:not(:checked) label:hover ~ label {
    color: #ffc107;
}

.star-rating input[type="radio"]:checked + label:hover,
.star-rating input[type="radio"]:checked ~ label:hover,
.star-rating label:hover ~ input[type="radio"]:checked ~ label,
.star-rating input[type="radio"]:checked ~ label:hover ~ label {
    color: #ff9800;
}
</style>
@endsection