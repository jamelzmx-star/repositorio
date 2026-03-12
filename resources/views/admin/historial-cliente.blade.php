@extends('layouts.app')

@section('title', 'Historial del Cliente')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.clientes') }}">Clientes</a></li>
            <li class="breadcrumb-item active">Historial de {{ $cliente->nombre_completo }}</li>
        </ol>
    </nav>

    <!-- Información del Cliente -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-1">
                                <i class="bi bi-person-circle"></i> {{ $cliente->nombre_completo }}
                            </h3>
                            <p class="mb-0">
                                <i class="bi bi-envelope"></i> {{ $cliente->email }} | 
                                <i class="bi bi-telephone"></i> {{ $cliente->telefono }} | 
                                <i class="bi bi-calendar"></i> Cliente desde: {{ $cliente->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge {{ $cliente->tipo_cliente == 'permanente' ? 'bg-success' : 'bg-warning' }} fs-6">
                                {{ $cliente->tipo_cliente == 'permanente' ? 'Cliente Permanente' : 'Cliente Temporal' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas del Cliente -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-primary">{{ $stats['total_citas'] }}</h2>
                    <p class="mb-0">Total de Citas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-success">{{ $stats['citas_completadas'] }}</h2>
                    <p class="mb-0">Citas Completadas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-info">${{ number_format($stats['total_gastado'], 2) }}</h2>
                    <p class="mb-0">Total Gastado</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-warning">
                        @if($stats['promedio_calificacion'] > 0)
                            {{ $stats['promedio_calificacion'] }}/5 
                            <i class="bi bi-star-fill"></i>
                        @else
                            N/A
                        @endif
                    </h2>
                    <p class="mb-0">Calificación Promedio</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Más Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Estado de Citas</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-clock text-warning"></i> Pendientes</span>
                            <span class="badge bg-warning">{{ $stats['citas_pendientes'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-check-circle text-success"></i> Aceptadas</span>
                            <span class="badge bg-success">{{ $stats['citas_aceptadas'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-x-circle text-danger"></i> Rechazadas</span>
                            <span class="badge bg-danger">{{ $stats['citas_rechazadas'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-dash-circle text-secondary"></i> Canceladas</span>
                            <span class="badge bg-secondary">{{ $stats['citas_canceladas'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-scissors"></i> Servicios Favoritos</h5>
                </div>
                <div class="card-body">
                    @if($stats['servicios_favoritos']->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($stats['servicios_favoritos'] as $servicio)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $servicio->nombre }}</span>
                                <span class="badge bg-primary">{{ $servicio->total }} veces</span>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">Sin servicios registrados</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-star-fill"></i> Reseñas Dejadas</h5>
                </div>
                <div class="card-body">
                    @if($stats['total_resenas'] > 0)
                        <div class="text-center mb-3">
                            <h2 class="mb-0">{{ $stats['total_resenas'] }}</h2>
                            <p class="mb-0">Reseñas</p>
                            <div class="mt-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $stats['promedio_calificacion'])
                                        <i class="bi bi-star-fill text-warning fs-4"></i>
                                    @else
                                        <i class="bi bi-star text-muted fs-4"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0 text-center">No ha dejado reseñas</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline de Citas -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Historial de Citas</h5>
                </div>
                <div class="card-body">
                    @if($citas->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Servicio</th>
                                        <th>Estado</th>
                                        <th>Precio</th>
                                        <th>Reseña</th>
                                        <th>Notas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($citas as $cita)
                                    <tr>
                                        <td>{{ $cita->id }}</td>
                                        <td>{{ $cita->fecha->format('d/m/Y') }}</td>
                                        <td>{{ $cita->hora_inicio }} - {{ $cita->hora_fin }}</td>
                                        <td>{{ $cita->servicio->nombre }}</td>
                                        <td>
                                            @if($cita->estado === 'pendiente')
                                                <span class="badge bg-warning">Pendiente</span>
                                            @elseif($cita->estado === 'aceptada')
                                                <span class="badge bg-success">Aceptada</span>
                                            @elseif($cita->estado === 'rechazada')
                                                <span class="badge bg-danger">Rechazada</span>
                                            @elseif($cita->estado === 'cancelada')
                                                <span class="badge bg-secondary">Cancelada</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($cita->precio_final)
                                                ${{ number_format($cita->precio_final, 2) }}
                                            @else
                                                <span class="text-muted">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($cita->resena)
                                                <div>
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $cita->resena->calificacion)
                                                            <i class="bi bi-star-fill text-warning"></i>
                                                        @else
                                                            <i class="bi bi-star text-muted"></i>
                                                        @endif
                                                    @endfor
                                                    @if($cita->resena->comentario)
                                                        <button 
                                                            type="button" 
                                                            class="btn btn-sm btn-link p-0" 
                                                            data-bs-toggle="tooltip" 
                                                            title="{{ $cita->resena->comentario }}">
                                                            <i class="bi bi-chat-left-text"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($cita->nota_admin)
                                                <button 
                                                    type="button" 
                                                    class="btn btn-sm btn-info" 
                                                    data-bs-toggle="tooltip" 
                                                    title="{{ $cita->nota_admin }}">
                                                    <i class="bi bi-info-circle"></i>
                                                </button>
                                            @endif
                                            @if($cita->nota_cliente)
                                                <button 
                                                    type="button" 
                                                    class="btn btn-sm btn-secondary" 
                                                    data-bs-toggle="tooltip" 
                                                    title="{{ $cita->nota_cliente }}">
                                                    <i class="bi bi-chat-square-text"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <div class="mt-3">
                            {{ $citas->links() }}
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> Este cliente no tiene citas registradas.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Botón de regreso -->
    <div class="row mt-3">
        <div class="col-md-12">
            <a href="{{ route('admin.clientes') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Clientes
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Inicializar tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
});
</script>
@endsection