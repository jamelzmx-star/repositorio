@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body p-5">
                <h3 class="text-center mb-4">
                    <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                </h3>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Correo Electrónico
                        </label>
                        <input 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                            placeholder="tu@email.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Contraseña
                        </label>
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password" 
                            required
                            placeholder="Tu contraseña">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember me checkbox -->
                    <div class="mb-3 form-check">
                        <input 
                            type="checkbox" 
                            class="form-check-input" 
                            id="remember" 
                            name="remember">
                        <label class="form-check-label" for="remember">
                            <i class="bi bi-shield-check"></i> Recordarme en este dispositivo
                        </label>
                        <div class="form-text">
                            <small>
                                <i class="bi bi-info-circle"></i> 
                                Si marcas esta opción, tu sesión permanecerá activa incluso después de cerrar el navegador.
                                <strong>No uses esta opción en computadoras compartidas.</strong>
                            </small>
                        </div>
                    </div>

                    <!-- Botón Login -->
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                    </button>

                    <!-- Link a registro -->
                    <p class="text-center mb-0">
                        ¿No tienes cuenta? 
                        <a href="{{ route('register') }}" class="text-decoration-none">
                            Regístrate aquí
                        </a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Advertencia de seguridad -->
        <div class="alert alert-info mt-3">
            <h6 class="alert-heading">
                <i class="bi bi-shield-exclamation"></i> Consejos de Seguridad
            </h6>
            <ul class="mb-0 small">
                <li>Por defecto, tu sesión se cerrará al cerrar el navegador</li>
                <li>Solo marca "Recordarme" en tus dispositivos personales</li>
                <li>Nunca compartas tu contraseña con nadie</li>
                <li>Cierra sesión si usas una computadora compartida</li>
            </ul>
        </div>
    </div>
</div>
@endsection