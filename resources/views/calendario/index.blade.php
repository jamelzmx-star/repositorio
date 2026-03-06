@extends('layouts.app')

@section('title', 'Calendario de Disponibilidad')

@section('styles')
<style>
    /* ── Fondo de página ── */
    body {
        background: #f0f4f8 !important;
    }

    /* ── Encabezado de página ── */
    .page-header {
        background: linear-gradient(135deg, var(--jamelz-azul-profundo) 0%, var(--jamelz-verde-circuito) 100%);
        border-radius: 20px;
        padding: 2rem 2.5rem;
        margin-bottom: 1.8rem;
        display: flex;
        align-items: center;
        gap: 1.2rem;
        box-shadow: 0 8px 32px rgba(26,35,50,0.18);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(45,155,155,0.12);
        pointer-events: none;
    }

    .page-header::after {
        content: '';
        position: absolute;
        right: 60px;
        bottom: -60px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255,107,74,0.08);
        pointer-events: none;
    }

    .page-header-icon {
        width: 56px;
        height: 56px;
        background: rgba(255,255,255,0.12);
        border: 2px solid rgba(255,255,255,0.2);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: var(--jamelz-beige);
        flex-shrink: 0;
    }

    .page-header h1 {
        color: #fff;
        font-size: 1.7rem;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .page-header p {
        color: rgba(255,255,255,0.65);
        margin: 0;
        font-size: 0.88rem;
    }

    /* ── Tarjeta del calendario ── */
    .calendar-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.07);
        overflow: hidden;
    }

    .calendar-card-header {
        background: linear-gradient(135deg, var(--jamelz-azul-profundo) 0%, var(--jamelz-verde-circuito) 100%);
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        color: #fff;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.4px;
    }

    .calendar-card-body {
        padding: 1.5rem;
    }

    /* ── FullCalendar overrides ── */
    .fc .fc-toolbar-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: 1.15rem;
        color: var(--jamelz-azul-profundo);
        text-transform: capitalize;
    }

    .fc .fc-button-primary {
        background: var(--jamelz-turquesa) !important;
        border-color: var(--jamelz-turquesa) !important;
        color: #fff !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        padding: 0.4rem 0.85rem !important;
        transition: background 0.2s, box-shadow 0.2s;
        box-shadow: none !important;
        text-shadow: none !important;
    }

    .fc .fc-button-primary:hover {
        background: var(--jamelz-verde-circuito) !important;
        border-color: var(--jamelz-verde-circuito) !important;
        box-shadow: 0 4px 12px rgba(45,155,155,0.3) !important;
    }

    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active {
        background: var(--jamelz-azul-profundo) !important;
        border-color: var(--jamelz-azul-profundo) !important;
    }

    .fc .fc-col-header-cell {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }

    .fc .fc-col-header-cell-cushion {
        color: var(--jamelz-gris-tech);
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0.6rem 0;
        text-decoration: none !important;
    }

    .fc .fc-timegrid-slot-label-cushion {
        font-size: 0.75rem;
        font-weight: 600;
        color: #94a3b8;
    }

    .fc .fc-event {
        border-radius: 7px !important;
        border: none !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 2px 6px !important;
        cursor: pointer;
    }

    .fc .fc-today-button {
        font-size: 0.82rem !important;
    }

    .fc .fc-daygrid-day.fc-day-today,
    .fc .fc-timegrid-col.fc-day-today {
        background: rgba(45,155,155,0.04) !important;
    }

    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #edf2f7;
    }

    /* ── Sidebar ── */
    .sidebar-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.07);
        overflow: hidden;
        margin-bottom: 1.2rem;
    }

    .sidebar-card-header {
        background: linear-gradient(135deg, var(--jamelz-azul-profundo) 0%, var(--jamelz-verde-circuito) 100%);
        padding: 1rem 1.3rem;
        color: #fff;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.92rem;
        letter-spacing: 0.4px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sidebar-card-body {
        padding: 1.3rem;
    }

    /* ── Leyenda ── */
    .legend-item {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        padding: 0.65rem 0.85rem;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: 0.6rem;
    }

    .legend-dot {
        width: 13px;
        height: 13px;
        border-radius: 4px;
        flex-shrink: 0;
        margin-top: 3px;
    }

    .legend-dot.confirmado { background: #e53e3e; }
    .legend-dot.pendiente  { background: #d69e2e; }

    .legend-label {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--jamelz-azul-profundo);
        line-height: 1.2;
    }

    .legend-desc {
        font-size: 0.75rem;
        color: #718096;
        line-height: 1.3;
    }

    .legend-divider {
        border: none;
        border-top: 1px solid #edf2f7;
        margin: 0.9rem 0;
    }

    /* ── Servicios ── */
    .services-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #94a3b8;
        margin-bottom: 0.8rem;
    }

    .service-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 0.75rem 0.9rem;
        margin-bottom: 0.55rem;
        border-left: 3px solid var(--jamelz-turquesa);
    }

    .service-name {
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--jamelz-azul-profundo);
        margin-bottom: 0.15rem;
    }

    .service-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.75rem;
    }

    .service-duration {
        color: #718096;
        display: flex;
        align-items: center;
        gap: 0.2rem;
    }

    .service-price {
        font-weight: 700;
        color: var(--jamelz-turquesa);
    }

    /* ── Card guest CTA ── */
    .guest-card {
        background: linear-gradient(135deg, var(--jamelz-azul-profundo) 0%, var(--jamelz-verde-circuito) 100%);
        border-radius: 20px;
        padding: 1.5rem 1.3rem;
        text-align: center;
        box-shadow: 0 8px 32px rgba(26,35,50,0.18);
    }

    .guest-card-icon {
        font-size: 2rem;
        color: var(--jamelz-beige);
        margin-bottom: 0.6rem;
    }

    .guest-card p {
        color: rgba(255,255,255,0.8);
        font-size: 0.85rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }

    .guest-card .btn-register {
        display: block;
        width: 100%;
        padding: 0.65rem;
        border-radius: 10px;
        background: var(--jamelz-coral);
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        margin-bottom: 0.5rem;
        border: none;
        transition: background 0.2s, box-shadow 0.2s;
    }

    .guest-card .btn-register:hover {
        background: var(--jamelz-naranja-fuego);
        box-shadow: 0 4px 14px rgba(255,107,74,0.4);
        color: #fff;
    }

    .guest-card .btn-login {
        display: block;
        width: 100%;
        padding: 0.65rem;
        border-radius: 10px;
        background: transparent;
        color: rgba(255,255,255,0.85);
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        border: 1.5px solid rgba(255,255,255,0.3);
        transition: background 0.2s, border-color 0.2s;
    }

    .guest-card .btn-login:hover {
        background: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,0.6);
        color: #fff;
    }

    /* ── Modal de evento ── */
    #eventModal .modal-content {
        border-radius: 18px;
        border: none;
        overflow: hidden;
    }

    #eventModal .modal-header {
        background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
        padding: 1.2rem 1.5rem;
        border: none;
    }

    #eventModal .modal-header.pendiente {
        background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%);
    }

    #eventModal .modal-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: 1rem;
        color: #fff;
        letter-spacing: 0.3px;
    }

    #eventModal .btn-close {
        filter: invert(1) opacity(0.8);
    }

    #eventModal .modal-body {
        padding: 1.5rem;
    }

    .event-info-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.6rem 0.75rem;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: 0.5rem;
        font-size: 0.88rem;
        color: var(--jamelz-azul-profundo);
    }

    .event-info-row i {
        color: var(--jamelz-turquesa);
        font-size: 1rem;
        width: 18px;
        text-align: center;
    }

    .event-info-label {
        font-weight: 600;
        margin-right: 0.2rem;
    }

    #eventModal .modal-footer {
        border: none;
        padding: 0.8rem 1.5rem 1.2rem;
    }

    #eventModal .btn-close-modal {
        background: var(--jamelz-turquesa);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.55rem 1.5rem;
        font-weight: 600;
        font-size: 0.88rem;
        transition: background 0.2s;
    }

    #eventModal .btn-close-modal:hover {
        background: var(--jamelz-verde-circuito);
    }
</style>
@endsection

@section('content')

{{-- Encabezado --}}
<div class="page-header">
    <div class="page-header-icon">
        <i class="bi bi-calendar3"></i>
    </div>
    <div>
        <h1>Calendario de Disponibilidad</h1>
        <p>Consulta los horarios disponibles y ocupados — la información privada permanece oculta</p>
    </div>
</div>

<div class="row g-4">

    {{-- Columna calendario --}}
    <div class="col-md-9">
        <div class="calendar-card">
            <div class="calendar-card-header">
                <i class="bi bi-calendar-week"></i> Disponibilidad semanal
            </div>
            <div class="calendar-card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    {{-- Columna sidebar --}}
    <div class="col-md-3">

        {{-- Leyenda --}}
        <div class="sidebar-card">
            <div class="sidebar-card-header">
                <i class="bi bi-info-circle"></i> Leyenda
            </div>
            <div class="sidebar-card-body">
                <div class="legend-item">
                    <div class="legend-dot confirmado"></div>
                    <div>
                        <div class="legend-label">OCUPADO</div>
                        <div class="legend-desc">Horario confirmado</div>
                    </div>
                </div>
                <div class="legend-item">
                    <div class="legend-dot pendiente"></div>
                    <div>
                        <div class="legend-label">PENDIENTE</div>
                        <div class="legend-desc">Horario por confirmar</div>
                    </div>
                </div>

                <hr class="legend-divider">

                <div class="services-title">
                    <i class="bi bi-scissors me-1"></i>Servicios disponibles
                </div>

                @foreach($servicios as $servicio)
                <div class="service-item">
                    <div class="service-name">{{ $servicio->nombre }}</div>
                    <div class="service-meta">
                        <span class="service-duration">
                            <i class="bi bi-clock"></i> {{ $servicio->duracion_formateada }}
                        </span>
                        <span class="service-price">${{ number_format($servicio->precio_base, 2) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CTA para visitantes --}}
        @guest
        <div class="guest-card">
            <div class="guest-card-icon"><i class="bi bi-scissors"></i></div>
            <p>¿Listo para tu próxima visita? Crea tu cuenta y agenda tu cita en minutos.</p>
            <a href="{{ route('register') }}" class="btn-register">
                <i class="bi bi-person-plus me-1"></i> Registrarse
            </a>
            <a href="{{ route('login') }}" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
            </a>
        </div>
        @endguest

    </div>
</div>

{{-- Modal de evento --}}
<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header" id="eventModalHeader">
                <h5 class="modal-title" id="eventModalTitle">
                    <i class="bi bi-calendar-x me-2"></i>Horario ocupado
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="event-info-row">
                    <i class="bi bi-scissors"></i>
                    <span><span class="event-info-label">Servicio:</span> <span id="modalServicio">—</span></span>
                </div>
                <div class="event-info-row">
                    <i class="bi bi-lock"></i>
                    <span><span class="event-info-label">Detalle:</span> Información privada</span>
                </div>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día'
        },
        slotMinTime: '09:00:00',
        slotMaxTime: '20:00:00',
        allDaySlot: false,
        height: 'auto',
        events: {
            url: '{{ route("calendario.eventos") }}',
            failure: function () {
                alert('Error al cargar los eventos del calendario');
            }
        },
        eventClick: function (info) {
            var servicio = info.event.extendedProps.servicio || 'No especificado';
            var estado   = info.event.extendedProps.estado  || '';

            document.getElementById('modalServicio').textContent = servicio;

            var header = document.getElementById('eventModalHeader');
            var title  = document.getElementById('eventModalTitle');

            if (estado === 'pendiente') {
                header.className = 'modal-header pendiente';
                title.innerHTML = '<i class="bi bi-clock me-2"></i>Horario pendiente';
            } else {
                header.className = 'modal-header';
                title.innerHTML = '<i class="bi bi-calendar-x me-2"></i>Horario ocupado';
            }

            var modal = new bootstrap.Modal(document.getElementById('eventModal'));
            modal.show();
        },
        businessHours: {
            daysOfWeek: [1, 2, 3, 4, 5, 6],
            startTime: '09:00',
            endTime: '19:00'
        }
    });
    calendar.render();
});
</script>
@endsection