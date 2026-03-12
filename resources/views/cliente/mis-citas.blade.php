@extends('layouts.app')
@section('title', 'Mis Citas')
@section('content')
<h1><i class="bi bi-list-check"></i> Mis Citas</h1>
<div class="card mt-4">
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Servicio</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Precio</th><th>reseña</th></tr></thead>
            <tbody>
                @forelse($citas as $cita)
                <tr>
                    <td>{{ $cita->servicio->nombre }}</td>
                    <td>{{ $cita->fecha_formateada }}</td>
                    <td>{{ $cita->hora_inicio_formateada }}</td>
                    <td><span class="badge bg-{{ $cita->estado_badge }}">{{ ucfirst($cita->estado) }}</span></td>
                    <td>{{ $cita->precio_mostrar }}</td>
                    
                    <td>
                    
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Estado de la cita -->
                            <div>
                                @if($cita->estado === 'pendiente')
                                    <span class="badge bg-warning">Pendiente</span>
                                @elseif($cita->estado === 'aceptada')
                                    <span class="badge bg-success">Aceptada</span>
                                @elseif($cita->estado === 'rechazada')
                                    <span class="badge bg-danger">Rechazada</span>
                                @elseif($cita->estado === 'cancelada')
                                    <span class="badge bg-secondary">Cancelada</span>
                                @endif
                            </div>
                    
                            <!-- Acciones -->
                            <div class="btn-group" role="group">
                                {{-- ✅ AGREGAR: Botón de reseña (solo para citas aceptadas y pasadas) --}}
                                @if($cita->puedeSerResenada())
                                    <a href="{{ route('cliente.resenas.crear', $cita) }}" 
                                    class="btn btn-sm btn-warning"
                                    title="Dejar reseña">
                                        <i class="bi bi-star"></i> Reseñar
                                    </a>
                                @elseif($cita->tieneResena())
                                    <button class="btn btn-sm btn-success" disabled title="Ya reseñaste esta cita">
                                        <i class="bi bi-check-circle"></i> Reseñada
                                    </button>
                                @endif
                    
                                {{-- Botón de cancelar (existente) --}}
                                @if(in_array($cita->estado, ['pendiente', 'aceptada']) && $cita->sePuedeCancelar())
                                    <form method="POST" action="{{ route('cliente.citas.cancelar', $cita) }}" class="d-inline">
                                        @csrf
                                        <button 
                                            type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Estás seguro de cancelar esta cita?')">
                                            <i class="bi bi-x-circle"></i> Cancelar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    
                        {{-- ✅ AGREGAR: Mostrar reseña si existe --}}
                        @if($cita->tieneResena())
                        <div class="mt-3 p-2 bg-light rounded">
                            <small class="text-muted"><i class="bi bi-star-fill text-warning"></i> Tu reseña:</small>
                            <div class="mt-1">
                                {!! $cita->resena->estrellas_html !!}
                                @if($cita->resena->comentario)
                                    <p class="mb-0 mt-2 small">{{ $cita->resena->comentario }}</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No tienes citas</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $citas->links() }}
    </div>
</div>
@endsection
