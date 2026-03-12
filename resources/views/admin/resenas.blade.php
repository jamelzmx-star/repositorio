@extends('layouts.app')

@section('title', 'Gestión de Reseñas')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-star-fill text-warning"></i> Gestión de Reseñas</h2>
        </div>
    </div>

    <!-- Estadísticas de Reseñas -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $stats['total'] }}</h3>
                    <p class="mb-0">Total Reseñas</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $stats['promedio'] }}</h3>
                    <div class="mb-1">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $stats['promedio'])
                                <i class="bi bi-star-fill text-warning"></i>
                            @else
                                <i class="bi bi-star text-muted"></i>
                            @endif
                        @endfor
                    </div>
                    <p class="mb-0">Promedio</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $stats['visibles'] }}</h3>
                    <p class="mb-0">Visibles</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-danger">{{ $stats['ocultas'] }}</h3>
                    <p class="mb-0">Ocultas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribución de Calificaciones -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Distribución de Calificaciones</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="d-flex align-items-center">
                                <span class="me-2">5 <i class="bi bi-star-fill text-warning"></i></span>
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-success" style="width: {{ $stats['total'] > 0 ? ($stats['cinco_estrellas'] / $stats['total']) * 100 : 0 }}%"></div>
                                </div>
                                <span class="ms-2">{{ $stats['cinco_estrellas'] }}</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex align-items-center">
                                <span class="me-2">4 <i class="bi bi-star-fill text-warning"></i></span>
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-info" style="width: {{ $stats['total'] > 0 ? ($stats['cuatro_estrellas'] / $stats['total']) * 100 : 0 }}%"></div>
                                </div>
                                <span class="ms-2">{{ $stats['cuatro_estrellas'] }}</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex align-items-center">
                                <span class="me-2">3 <i class="bi bi-star-fill text-warning"></i></span>
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-warning" style="width: {{ $stats['total'] > 0 ? ($stats['tres_estrellas'] / $stats['total']) * 100 : 0 }}%"></div>
                                </div>
                                <span class="ms-2">{{ $stats['tres_estrellas'] }}</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex align-items-center">
                                <span class="me-2">2 <i class="bi bi-star-fill text-warning"></i></span>
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-orange" style="width: {{ $stats['total'] > 0 ? ($stats['dos_estrellas'] / $stats['total']) * 100 : 0 }}%"></div>
                                </div>
                                <span class="ms-2">{{ $stats['dos_estrellas'] }}</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex align-items-center">
                                <span class="me-2">1 <i class="bi bi-star-fill text-warning"></i></span>
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-danger" style="width: {{ $stats['total'] > 0 ? ($stats['una_estrella'] / $stats['total']) * 100 : 0 }}%"></div>
                                </div>
                                <span class="ms-2">{{ $stats['una_estrella'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.resenas') }}">
                <div class="row">
                    <div class="col-md-3">
                        <select name="calificacion" class="form-select">
                            <option value="">Todas las calificaciones</option>
                            <option value="5" {{ request('calificacion') == 5 ? 'selected' : '' }}>5 estrellas</option>
                            <option value="4" {{ request('calificacion') == 4 ? 'selected' : '' }}>4 estrellas</option>
                            <option value="3" {{ request('calificacion') == 3 ? 'selected' : '' }}>3 estrellas</option>
                            <option value="2" {{ request('calificacion') == 2 ? 'selected' : '' }}>2 estrellas</option>
                            <option value="1" {{ request('calificacion') == 1 ? 'selected' : '' }}>1 estrella</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="visible" class="form-select">
                            <option value="">Todas (visibles/ocultas)</option>
                            <option value="1" {{ request('visible') === '1' ? 'selected' : '' }}>Solo visibles</option>
                            <option value="0" {{ request('visible') === '0' ? 'selected' : '' }}>Solo ocultas</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                        <a href="{{ route('admin.resenas') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Reseñas -->
    <div class="row">
        @forelse($resenas as $resena)
        <div class="col-md-6 mb-3">
            <div class="card {{ !$resena->visible ? 'border-danger' : '' }}">
                <div class="card-body">
                    <!-- Header de la reseña -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">{{ $resena->user->nombre_completo }}</h5>
                            <small class="text-muted">{{ $resena->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <div>
                            @if(!$resena->visible)
                                <span class="badge bg-danger">Oculta</span>
                            @endif
                        </div>
                    </div>

                    <!-- Calificación -->
                    <div class="mb-2">
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                {!! $resena->estrellas_html !!}
                            </div>
                            <span class="badge bg-primary">{{ $resena->texto_calificacion }}</span>
                        </div>
                    </div>

                    <!-- Comentario -->
                    @if($resena->comentario)
                    <p class="mb-3">{{ $resena->comentario }}</p>
                    @else
                    <p class="mb-3 text-muted"><em>Sin comentario</em></p>
                    @endif

                    <!-- Información de la cita -->
                    <div class="border-top pt-2">
                        <small class="text-muted">
                            <i class="bi bi-scissors"></i> {{ $resena->cita->servicio->nombre }} | 
                            <i class="bi bi-calendar"></i> {{ $resena->cita->fecha->format('d/m/Y') }} |
                            <i class="bi bi-cash"></i> ${{ number_format($resena->cita->precio_final, 2) }}
                        </small>
                    </div>

                    <!-- Acciones -->
                    <div class="mt-3 d-flex gap-2">
                        <!-- Toggle visibilidad -->
                        <form method="POST" action="{{ route('admin.resenas.toggle', $resena) }}" class="d-inline">
                            @csrf
                            <button 
                                type="submit" 
                                class="btn btn-sm {{ $resena->visible ? 'btn-warning' : 'btn-success' }}">
                                <i class="bi bi-{{ $resena->visible ? 'eye-slash' : 'eye' }}"></i>
                                {{ $resena->visible ? 'Ocultar' : 'Mostrar' }}
                            </button>
                        </form>

                        <!-- Eliminar -->
                        <form method="POST" action="{{ route('admin.resenas.eliminar', $resena) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('¿Estás seguro de eliminar esta reseña?')">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-md-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> No hay reseñas disponibles
            </div>
        </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-3">
        {{ $resenas->links() }}
    </div>
</div>
@endsection