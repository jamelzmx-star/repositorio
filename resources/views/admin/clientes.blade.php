@extends('layouts.app')

@section('title', 'Gestión de Clientes')

@section('content')
<h1><i class="bi bi-people"></i> Gestión de Clientes</h1>

<div class="card mt-4">
    <div class="card-body">
        {{-- Filtros --}}
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre, email o teléfono..." value="{{ request('buscar') }}">
            </div>
            <div class="col-md-3">
                <select name="tipo" class="form-select">
                    <option value="">Todos los tipos</option>
                    <option value="temporal" {{ request('tipo') == 'temporal' ? 'selected' : '' }}>Temporal</option>
                    <option value="permanente" {{ request('tipo') == 'permanente' ? 'selected' : '' }}>Permanente</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">Todos los roles</option>
                    <option value="cliente" {{ request('role') == 'cliente' ? 'selected' : '' }}>Cliente</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Buscar</button>
            </div>
        </form>

        {{-- Tabla de clientes --}}
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Tipo</th>
                        <th>Rol</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>
                            <strong>{{ $cliente->nombre_completo }}</strong>
                            <br>
                            <small class="text-muted">{{ $cliente->edad }} años</small>
                        </td>
                        <td>{{ $cliente->email }}</td>
                        <!-- Teléfono con botón copiar -->
                        <!-- Teléfono con múltiples acciones -->
                        <td>
                            <div class="btn-group" role="group">
                                <!-- Copiar -->
                                <button 
                                    type="button" 
                                    class="btn btn-sm btn-outline-secondary"
                                    onclick="copiarTelefono('{{ $cliente->telefono }}')"
                                    title="Copiar">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                                
                                <!-- WhatsApp -->
                                <a 
                                    href="https://wa.me/52{{ preg_replace('/[^0-9]/', '', $cliente->telefono) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-success"
                                    title="WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                
                                <!-- Llamar -->
                                <a 
                                    href="tel:{{ $cliente->telefono }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Llamar">
                                    <i class="bi bi-telephone"></i>
                                </a>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $cliente->tipo_cliente == 'permanente' ? 'success' : 'warning' }}">
                                {{ ucfirst($cliente->tipo_cliente) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $cliente->role == 'admin' ? 'danger' : 'primary' }}">
                                {{ ucfirst($cliente->role) }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $cliente->created_at->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <!-- Ver historial detallado -->
                                {{-- <a href="{{ route('admin.clientes.historial', $cliente) }}" 
                                class="btn btn-sm btn-primary"
                                title="Ver historial completo">
                                    <i class="bi bi-clock-history"></i>
                                </a> --}}
                                
                                <!-- Ver citas -->
                                <a href="{{ route('admin.citas', ['user_id' => $cliente->id]) }}" 
                                class="btn btn-sm btn-info"
                                title="Ver citas">
                                    <i class="bi bi-calendar-check"></i>
                                </a>
                                
                                <!-- Aprobar cliente (si es temporal) -->
                                @if($cliente->tipo_cliente == 'temporal')
                                <form method="POST" action="{{ route('admin.clientes.aprobar', $cliente) }}" class="d-inline">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="btn btn-sm btn-success"
                                        title="Hacer permanente"
                                        onclick="return confirm('¿Hacer permanente a este cliente?')">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Detalles del Cliente --}}
                    <div class="modal fade" id="detalles{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title">
                                        <i class="bi bi-person-badge"></i> Detalles del Cliente
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6><i class="bi bi-person"></i> Información Personal</h6>
                                            <hr>
                                            <p><strong>Nombre Completo:</strong> {{ $cliente->nombre_completo }}</p>
                                            <p><strong>Edad:</strong> {{ $cliente->edad }} años</p>
                                            <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
                                            <p><strong>Email:</strong> {{ $cliente->email }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6><i class="bi bi-info-circle"></i> Información del Sistema</h6>
                                            <hr>
                                            <p><strong>Tipo:</strong> 
                                                <span class="badge bg-{{ $cliente->tipo_cliente == 'permanente' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($cliente->tipo_cliente) }}
                                                </span>
                                            </p>
                                            <p><strong>Rol:</strong> 
                                                <span class="badge bg-{{ $cliente->role == 'admin' ? 'danger' : 'primary' }}">
                                                    {{ ucfirst($cliente->role) }}
                                                </span>
                                            </p>
                                            <p><strong>Registrado:</strong> {{ $cliente->created_at->format('d/m/Y H:i') }}</p>
                                            <p><strong>Última Actualización:</strong> {{ $cliente->updated_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <h6><i class="bi bi-calendar-check"></i> Estadísticas de Citas</h6>
                                            <hr>
                                            <div class="row text-center">
                                                <div class="col-md-3">
                                                    <div class="card bg-primary text-white">
                                                        <div class="card-body">
                                                            <h3>{{ $cliente->citas()->count() }}</h3>
                                                            <p class="mb-0 small">Total Citas</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card bg-warning text-white">
                                                        <div class="card-body">
                                                            <h3>{{ $cliente->citas()->where('estado', 'pendiente')->count() }}</h3>
                                                            <p class="mb-0 small">Pendientes</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card bg-success text-white">
                                                        <div class="card-body">
                                                            <h3>{{ $cliente->citas()->where('estado', 'aceptada')->count() }}</h3>
                                                            <p class="mb-0 small">Aceptadas</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card bg-danger text-white">
                                                        <div class="card-body">
                                                            <h3>{{ $cliente->citas()->whereIn('estado', ['rechazada', 'cancelada'])->count() }}</h3>
                                                            <p class="mb-0 small">Rechazadas</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    {{-- Acciones Rápidas --}}
                                    <div class="d-grid gap-2">
                                        <a 
                                            href="https://wa.me/52{{ preg_replace('/[^0-9]/', '', $cliente->telefono) }}?text={{ urlencode('Hola ' . $cliente->nombre . ', soy de JAMELZ Barbería. ') }}" 
                                            target="_blank" 
                                            class="btn btn-success btn-lg">
                                            <i class="bi bi-whatsapp"></i> Enviar WhatsApp
                                        </a>
                                        <a href="mailto:{{ $cliente->email }}" class="btn btn-primary btn-lg">
                                            <i class="bi bi-envelope"></i> Enviar Email
                                        </a>
                                        <a href="tel:{{ $cliente->telefono }}" class="btn btn-info btn-lg">
                                            <i class="bi bi-telephone"></i> Llamar
                                        </a>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        <i class="bi bi-x"></i> Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> No se encontraron clientes.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="mt-3">
            {{ $clientes->links() }}
        </div>
    </div>
</div>

{{-- Resumen de clientes --}}
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary">{{ $totalClientes ?? 0 }}</h3>
                <p class="mb-0">Total Clientes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning">{{ $temporales ?? 0 }}</h3>
                <p class="mb-0">Temporales</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success">{{ $permanentes ?? 0 }}</h3>
                <p class="mb-0">Permanentes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info">{{ $nuevosEsteMes ?? 0 }}</h3>
                <p class="mb-0">Nuevos este Mes</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Función para copiar al clipboard
    function copiarTelefono(telefono) {
        navigator.clipboard.writeText(telefono).then(() => {
            // Mostrar feedback visual
            Swal.fire({
                icon: 'success',
                title: '¡Copiado!',
                text: `Teléfono ${telefono} copiado al portapapeles`,
                timer: 1500,
                showConfirmButton: false
            });
        }).catch(err => {
            console.error('Error al copiar:', err);
        });
    }
    // Inicializar tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
</script>
@endsection