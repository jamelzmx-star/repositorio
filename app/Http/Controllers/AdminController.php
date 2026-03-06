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
     */
    public function dashboard()
    {
        // Estadísticas generales
        $totalUsuarios = User::where('role', 'cliente')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalClientes = User::where('role', 'cliente')->count();
        $permanentes = User::where('tipo_cliente', 'permanente')->count();

        $citasPendientes = Cita::where('estado', 'pendiente')->count();
        $citasHoy = Cita::whereDate('fecha', today())->count();
        $citasEstaSemana = Cita::whereBetween('fecha', [now()->startOfWeek(), now()->endOfWeek()])->count();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalAdmins',
            'totalClientes',
            'permanentes',
            'citasPendientes',
            'citasHoy',
            'citasEstaSemana'
        ));
    }

    /**
     * Gestión de citas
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
     */
    public function aprobar(Request $request, Cita $cita)
    {
        $request->validate([
            'precio_final' => 'required|numeric|min:0',
            'nota_admin' => 'nullable|string|max:500',
        ]);

        $cita->update([
            'estado' => 'aceptada',
            'precio_final' => $request->precio_final,
            'nota_admin' => $request->nota_admin,
        ]);

        // Aquí puedes enviar notificación al cliente
        // $cita->user->notify(new CitaAprobada($cita));

        return redirect()->back()->with('success', 'Cita aprobada correctamente.');
    }

    /**
     * Rechazar cita
     */
    public function rechazar(Request $request, Cita $cita)
    {
        $request->validate([
            'nota_admin' => 'required|string|max:500',
        ]);

        $cita->update([
            'estado' => 'rechazada',
            'nota_admin' => $request->nota_admin,
        ]);

        // Aquí puedes enviar notificación al cliente
        // $cita->user->notify(new CitaRechazada($cita));

        return redirect()->back()->with('success', 'Cita rechazada correctamente.');
    }

    /**
     * Gestión de clientes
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
     * Gestión de servicios
     */
    public function servicios(Request $request)
    {
        $servicios = Servicio::withCount('citas')
                            ->orderBy('activo', 'desc')
                            ->orderBy('nombre', 'asc')
                            ->get();

        return view('admin.servicios', compact('servicios'));
    }
}