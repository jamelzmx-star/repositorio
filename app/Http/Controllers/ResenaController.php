<?php

namespace App\Http\Controllers;

use App\Models\Resena;
use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResenaController extends Controller
{
    /**
     * Mostrar formulario para crear reseña
     */
    public function crear(Cita $cita)
    {
        // Verificar que la cita pertenece al usuario
        if ($cita->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para reseñar esta cita.');
        }

        // Verificar que la cita puede ser reseñada
        if (!$cita->puedeSerResenada()) {
            return back()->with('error', 'Esta cita no puede ser reseñada.');
        }

        return view('cliente.crear-resena', compact('cita'));
    }

    /**
     * Guardar reseña
     */
    public function guardar(Request $request, Cita $cita)
    {
        // Verificar que la cita pertenece al usuario
        if ($cita->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para reseñar esta cita.');
        }

        // Verificar que la cita puede ser reseñada
        if (!$cita->puedeSerResenada()) {
            return back()->with('error', 'Esta cita no puede ser reseñada.');
        }

        // Validar datos
        $validated = $request->validate([
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:500',
        ]);

        // Crear reseña
        Resena::create([
            'user_id' => auth()->id(),
            'cita_id' => $cita->id,
            'calificacion' => $validated['calificacion'],
            'comentario' => $validated['comentario'],
            'visible' => true,
        ]);

        return redirect()
            ->route('cliente.mis-citas')
            ->with('success', '¡Gracias por tu reseña! Tu opinión es muy importante para nosotros.');
    }

    /**
     * Ver todas las reseñas (Admin)
     */
    public function index(Request $request)
    {
        $query = Resena::with(['user', 'cita.servicio'])
            ->orderBy('created_at', 'desc');

        // Filtro por calificación
        if ($request->filled('calificacion')) {
            $query->where('calificacion', $request->calificacion);
        }

        // Filtro por visibilidad
        if ($request->filled('visible')) {
            $query->where('visible', $request->visible === '1');
        }

        $resenas = $query->paginate(20);

        // Estadísticas
        $stats = [
            'total' => Resena::count(),
            'visibles' => Resena::where('visible', true)->count(),
            'ocultas' => Resena::where('visible', false)->count(),
            'promedio' => round(Resena::avg('calificacion'), 1),
            'cinco_estrellas' => Resena::where('calificacion', 5)->count(),
            'cuatro_estrellas' => Resena::where('calificacion', 4)->count(),
            'tres_estrellas' => Resena::where('calificacion', 3)->count(),
            'dos_estrellas' => Resena::where('calificacion', 2)->count(),
            'una_estrella' => Resena::where('calificacion', 1)->count(),
        ];

        return view('admin.resenas', compact('resenas', 'stats'));
    }

    /**
     * Toggle visibilidad de reseña (Admin)
     */
    public function toggleVisibilidad(Resena $resena)
    {
        $resena->update(['visible' => !$resena->visible]);
        
        $estado = $resena->visible ? 'visible' : 'oculta';
        return back()->with('success', "Reseña marcada como {$estado}.");
    }

    /**
     * Eliminar reseña (Admin)
     */
    public function eliminar(Resena $resena)
    {
        $resena->delete();
        
        return back()->with('success', 'Reseña eliminada correctamente.');
    }
}