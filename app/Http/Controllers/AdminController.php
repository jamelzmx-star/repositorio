<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cita;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard del administrador
     * FUSIONADO: Toma lo mejor de ambas versiones
     */
    public function dashboard()
    {
        // Estadísticas generales (versión mejorada)
        $stats = [
            'total_usuarios' => User::where('role', 'cliente')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_clientes' => User::where('role', 'cliente')->count(),
            'permanentes' => User::where('tipo_cliente', 'permanente')->count(),
            'temporales' => User::where('tipo_cliente', 'temporal')->count(),
            
            'total_citas' => Cita::count(),
            'citas_pendientes' => Cita::where('estado', 'pendiente')->count(),
            'citas_hoy' => Cita::whereDate('fecha', today())->count(),
            'citas_esta_semana' => Cita::whereBetween('fecha', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            
            'ingresos_mes' => Cita::where('estado', 'aceptada')
                ->whereMonth('fecha', now()->month)
                ->whereYear('fecha', now()->year)
                ->sum('precio_final') ?? 0,
        ];

        // Citas pendientes de aprobación
        $citasPendientes = Cita::with(['user', 'servicio'])
            ->where('estado', 'pendiente')
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->take(10)
            ->get();

        // Próximas citas aceptadas
        $proximasCitas = Cita::with(['user', 'servicio'])
            ->where('estado', 'aceptada')
            ->where('fecha', '>=', today())
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'citasPendientes', 'proximasCitas'));
    }

    /**
     * Gestión de clientes
     * FUSIONADO: Mantiene filtros y estadísticas de la versión original
     */
    public function clientes(Request $request)
    {
        $query = User::query();

        // Filtro de búsqueda
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('apellidos', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%")
                  ->orWhere('telefono', 'like', "%{$buscar}%");
            });
        }

        // Filtro por tipo de cliente
        if ($request->filled('tipo')) {
            $query->where('tipo_cliente', $request->tipo);
        }

        // Filtro por rol
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $clientes = $query->withCount('citas')
                         ->orderBy('created_at', 'desc')
                         ->paginate(20);

        // Estadísticas
        $totalClientes = User::where('role', 'cliente')->count();
        $temporales = User::where('tipo_cliente', 'temporal')->count();
        $permanentes = User::where('tipo_cliente', 'permanente')->count();
        $nuevosEsteMes = User::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();

        return view('admin.clientes', compact(
            'clientes',
            'totalClientes',
            'temporales',
            'permanentes',
            'nuevosEsteMes'
        ));
    }

    /**
     * Aprobar cliente (temporal -> permanente)
     * NUEVO: Del segundo controlador
     */
    public function aprobarCliente(User $user)
    {
        if ($user->role !== 'cliente') {
            return back()->with('error', 'Solo se pueden aprobar clientes.');
        }

        $user->update(['tipo_cliente' => 'permanente']);

        return back()->with('success', 'Cliente aprobado como permanente.');
    }

    /**
     * Gestión de citas
     * FUSIONADO: Mantiene filtros de ambas versiones
     */
    public function citas(Request $request)
    {
        $query = Cita::with(['user', 'servicio']);

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $citas = $query->orderBy('fecha', 'desc')
                      ->orderBy('hora_inicio', 'desc')
                      ->paginate(15);

        return view('admin.citas', compact('citas'));
    }

    /**
     * Aprobar cita
     * FUSIONADO: Combina validación de ambas versiones
     */
    public function aprobar(Request $request, Cita $cita)
    {
        $validated = $request->validate([
            'precio_final' => 'required|numeric|min:0',
            'nota_admin' => 'nullable|string|max:500',
        ]);

        $cita->update([
            'estado' => 'aceptada',
            'precio_final' => $validated['precio_final'],
            'nota_admin' => $validated['nota_admin'] ?? null,
        ]);

        // Aquí puedes enviar notificación al cliente
        // $cita->user->notify(new CitaAprobada($cita));
        // Mail::to($cita->user->email)->send(new CitaAprobada($cita));

        return redirect()->back()->with('success', 'Cita aprobada correctamente.');
    }

    /**
     * Rechazar cita
     * FUSIONADO: Combina de ambas versiones
     */
    public function rechazar(Request $request, Cita $cita)
    {
        $validated = $request->validate([
            'nota_admin' => 'required|string|max:500',
        ]);

        $cita->update([
            'estado' => 'rechazada',
            'nota_admin' => $validated['nota_admin'],
        ]);

        // Aquí puedes enviar notificación al cliente
        // $cita->user->notify(new CitaRechazada($cita));

        return redirect()->back()->with('success', 'Cita rechazada correctamente.');
    }

    /**
     * Gestión de servicios
     * MEJORADO: Con count de citas
     */
    public function servicios(Request $request)
    {
        $servicios = Servicio::withCount('citas')
                            ->orderBy('activo', 'desc')
                            ->orderBy('nombre', 'asc')
                            ->get();

        return view('admin.servicios', compact('servicios'));
    }

    /**
     * Crear servicio
     * NUEVO: Del segundo controlador
     */
    public function crearServicio(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio_base' => 'required|numeric|min:0',
            'duracion_minutos' => 'required|integer|min:1',
        ]);

        Servicio::create($validated);

        return back()->with('success', 'Servicio creado exitosamente.');
    }

    /**
     * Actualizar servicio
     * NUEVO: Del segundo controlador
     */
    public function actualizarServicio(Request $request, Servicio $servicio)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio_base' => 'required|numeric|min:0',
            'duracion_minutos' => 'required|integer|min:1',
            'activo' => 'boolean',
        ]);

        $servicio->update($validated);

        return back()->with('success', 'Servicio actualizado exitosamente.');
    }

    /**
     * Toggle estado del servicio (activar/desactivar)
     * NUEVO: Del segundo controlador
     */
    public function toggleServicio(Servicio $servicio)
    {
        $servicio->update(['activo' => !$servicio->activo]);
        
        $estado = $servicio->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Servicio {$estado} exitosamente.");
    }
}