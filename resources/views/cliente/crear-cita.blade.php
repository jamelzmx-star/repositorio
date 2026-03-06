@extends('layouts.app')

@section('title', 'Agendar Nueva Cita')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-calendar-plus"></i> Agendar Nueva Cita</h4>
            </div>
            <div class="card-body">
                {{-- <form method="POST" action="{{ route('cliente.citas.store') }}" id="formCrearCita"> --}}
                    @csrf

                    {{-- Servicio --}}
                    <div class="mb-3">
                        <label for="servicio_id" class="form-label">
                            <i class="bi bi-scissors"></i> Servicio *
                        </label>
                        <select name="servicio_id" id="servicio_id" class="form-select @error('servicio_id') is-invalid @enderror" required>
                            <option value="">Selecciona un servicio</option>
                            @foreach($servicios as $servicio)
                                @if($servicio->activo)
                                    <option value="{{ $servicio->id }}" 
                                            data-precio="{{ $servicio->precio_base }}"
                                            data-duracion="{{ $servicio->duracion_minutos }}"
                                            {{ old('servicio_id') == $servicio->id ? 'selected' : '' }}>
                                        {{ $servicio->nombre }} - ${{ number_format($servicio->precio_base, 2) }} ({{ $servicio->duracion_minutos }} min)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('servicio_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Fecha --}}
                    <div class="mb-3">
                        <label for="fecha" class="form-label">
                            <i class="bi bi-calendar3"></i> Fecha *
                        </label>
                        <input 
                            type="date" 
                            name="fecha" 
                            id="fecha" 
                            class="form-control @error('fecha') is-invalid @enderror" 
                            value="{{ old('fecha') }}"
                            min="{{ date('Y-m-d') }}"
                            required>
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> No se agendan citas los domingos
                        </small>
                    </div>

                    {{-- Hora de Inicio --}}
                    <div class="mb-3">
                        <label for="hora_inicio" class="form-label">
                            <i class="bi bi-clock"></i> Hora de Inicio *
                        </label>
                        <select name="hora_inicio" id="hora_inicio" class="form-select @error('hora_inicio') is-invalid @enderror" required>
                            <option value="">Selecciona una hora</option>
                            @for($hora = 9; $hora < 19; $hora++)
                                <option value="{{ sprintf('%02d:00', $hora) }}" {{ old('hora_inicio') == sprintf('%02d:00', $hora) ? 'selected' : '' }}>
                                    {{ sprintf('%02d:00', $hora) }}
                                </option>
                                <option value="{{ sprintf('%02d:30', $hora) }}" {{ old('hora_inicio') == sprintf('%02d:30', $hora) ? 'selected' : '' }}>
                                    {{ sprintf('%02d:30', $hora) }}
                                </option>
                            @endfor
                        </select>
                        @error('hora_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Horario de atención: 9:00 AM - 7:00 PM
                        </small>
                    </div>

                    {{-- Hora de Fin (calculada automáticamente) --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-clock-history"></i> Hora de Fin (calculada automáticamente)
                        </label>
                        <input 
                            type="text" 
                            id="hora_fin_display" 
                            class="form-control" 
                            readonly 
                            placeholder="Selecciona servicio y hora de inicio">
                    </div>

                    {{-- Nota del Cliente (Opcional) --}}
                    <div class="mb-3">
                        <label for="nota_cliente" class="form-label">
                            <i class="bi bi-chat-left-text"></i> Nota Adicional (Opcional)
                        </label>
                        <textarea 
                            name="nota_cliente" 
                            id="nota_cliente" 
                            class="form-control @error('nota_cliente') is-invalid @enderror" 
                            rows="3" 
                            maxlength="500"
                            placeholder="Ejemplo: Prefiero corte con máquina número 2, tengo una reunión importante...">{{ old('nota_cliente') }}</textarea>
                        @error('nota_cliente')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Máximo 500 caracteres</small>
                    </div>

                    {{-- Verificación de Disponibilidad --}}
                    <div id="disponibilidad-alert" class="mb-3" style="display: none;">
                        <!-- Aquí se mostrará el mensaje de disponibilidad via AJAX -->
                    </div>

                    {{-- Botones --}}
                    <div class="d-grid gap-2">
                        <button type="button" id="btnVerificar" class="btn btn-info btn-lg">
                            <i class="bi bi-search"></i> Verificar Disponibilidad
                        </button>
                        <button type="submit" id="btnAgendar" class="btn btn-primary btn-lg" disabled>
                            <i class="bi bi-calendar-check"></i> Agendar Cita
                        </button>
                        <a href="{{ route('cliente.mis-citas') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Panel lateral de información --}}
    <div class="col-md-4">
        {{-- Información de Contacto --}}
        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> ¿Tienes Dudas?</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    <i class="bi bi-question-circle"></i> Si tienes alguna pregunta o necesitas ayuda para agendar tu cita, contáctanos por WhatsApp.
                </p>

                {{-- Botón de WhatsApp a la Barbería --}}
                <a 
                    href="https://wa.me/52?text={{ urlencode('Hola, necesito ayuda para agendar una cita en su Barbería. Mi nombre es ' . auth()->user()->nombre_completo) }}" 
                    target="_blank" 
                    class="btn btn-success btn-lg w-100 mb-2">
                    <i class="bi bi-whatsapp"></i> Contactar por WhatsApp
                </a>

                <div class="alert alert-info mb-0">
                    <small>
                        <i class="bi bi-info-circle"></i> 
                        <strong>Horario de atención:</strong><br>
                        Lunes a Sábado: 9:00 AM - 7:00 PM<br>
                        Domingos: Cerrado
                    </small>
                </div>
            </div>
        </div>

        {{-- Recordatorios --}}
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Recordatorios</h5>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Máximo <strong>3 citas pendientes</strong> por cliente</li>
                    <li>Puedes cancelar con <strong>2 horas de anticipación</strong></li>
                    <li>Las citas requieren <strong>aprobación del admin</strong></li>
                    <li>Recibirás confirmación por <strong>email</strong></li>
                    <li>No se agendan citas los <strong>domingos</strong></li>
                </ul>
            </div>
        </div>

        {{-- Servicios Disponibles --}}
        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-scissors"></i> Nuestros Servicios</h5>
            </div>
            <div class="card-body">
                @foreach($servicios as $servicio)
                    @if($servicio->activo)
                        <div class="mb-2 pb-2 border-bottom">
                            <strong>{{ $servicio->nombre }}</strong><br>
                            <small class="text-muted">
                                <i class="bi bi-cash"></i> ${{ number_format($servicio->precio_base, 2) }} 
                                | <i class="bi bi-clock"></i> {{ $servicio->duracion_minutos }} min
                            </small>
                            @if($servicio->descripcion)
                                <br><small>{{ $servicio->descripcion }}</small>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const servicioSelect = document.getElementById('servicio_id');
    const horaInicioSelect = document.getElementById('hora_inicio');
    const horaFinDisplay = document.getElementById('hora_fin_display');
    const fechaInput = document.getElementById('fecha');
    const btnVerificar = document.getElementById('btnVerificar');
    const btnAgendar = document.getElementById('btnAgendar');
    const disponibilidadAlert = document.getElementById('disponibilidad-alert');

    // Calcular hora de fin automáticamente
    function calcularHoraFin() {
        const servicio = servicioSelect.options[servicioSelect.selectedIndex];
        const horaInicio = horaInicioSelect.value;

        if (servicio.value && horaInicio) {
            const duracion = parseInt(servicio.dataset.duracion) || 30;
            const [horas, minutos] = horaInicio.split(':').map(Number);
            
            const fecha = new Date(2000, 0, 1, horas, minutos);
            fecha.setMinutes(fecha.getMinutes() + duracion);
            
            const horaFin = fecha.getHours().toString().padStart(2, '0') + ':' + 
                           fecha.getMinutes().toString().padStart(2, '0');
            
            horaFinDisplay.value = horaFin;
        } else {
            horaFinDisplay.value = '';
        }
    }

    servicioSelect.addEventListener('change', calcularHoraFin);
    horaInicioSelect.addEventListener('change', calcularHoraFin);

    // Verificar disponibilidad con AJAX
    btnVerificar.addEventListener('click', function() {
        const servicio = servicioSelect.value;
        const fecha = fechaInput.value;
        const horaInicio = horaInicioSelect.value;

        if (!servicio || !fecha || !horaInicio) {
            disponibilidadAlert.innerHTML = `
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> Por favor, completa todos los campos antes de verificar.
                </div>
            `;
            disponibilidadAlert.style.display = 'block';
            return;
        }

        // Mostrar loading
        btnVerificar.disabled = true;
        btnVerificar.innerHTML = '<i class="bi bi-hourglass-split"></i> Verificando...';

        // Petición AJAX
        fetch('/api/verificar-disponibilidad', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                servicio_id: servicio,
                fecha: fecha,
                hora_inicio: horaInicio
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.disponible) {
                disponibilidadAlert.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> ¡Horario disponible! Puedes agendar tu cita.
                    </div>
                `;
                btnAgendar.disabled = false;
            } else {
                disponibilidadAlert.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i> ${data.mensaje || 'Horario no disponible. Por favor, selecciona otro.'}
                    </div>
                `;
                btnAgendar.disabled = true;
            }
            disponibilidadAlert.style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            disponibilidadAlert.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> Error al verificar disponibilidad. Intenta nuevamente.
                </div>
            `;
            disponibilidadAlert.style.display = 'block';
        })
        .finally(() => {
            btnVerificar.disabled = false;
            btnVerificar.innerHTML = '<i class="bi bi-search"></i> Verificar Disponibilidad';
        });
    });

    // Validar que no sea domingo
    fechaInput.addEventListener('change', function() {
        const fecha = new Date(this.value + 'T00:00:00');
        const diaSemana = fecha.getDay();
        
        if (diaSemana === 0) { // 0 = Domingo
            disponibilidadAlert.innerHTML = `
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> No se agendan citas los domingos. Por favor, selecciona otro día.
                </div>
            `;
            disponibilidadAlert.style.display = 'block';
            this.value = '';
        } else {
            // Si ya había un mensaje de domingo, limpiarlo
            if (disponibilidadAlert.textContent.includes('domingos')) {
                disponibilidadAlert.style.display = 'none';
            }
        }
    });
});
</script>
@endsection