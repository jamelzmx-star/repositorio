<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        // Si ya está autenticado, redirigir
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }

        return view('auth.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $remember = $request->boolean('remember');
    
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
    
            // ✅ AGREGAR: Notificaciones al iniciar sesión
            $this->mostrarNotificacionesLogin($user);
    
            // Redirigir según el rol
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', "¡Bienvenido de vuelta, {$user->nombre}!");
            }
    
            return redirect()->intended(route('cliente.dashboard'))
                ->with('success', "¡Hola {$user->nombre}! Bienvenido de vuelta.");
        }
    
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->withInput($request->only('email'));
    }
    
    // ✅ AGREGAR: Método nuevo para notificaciones
    protected function mostrarNotificacionesLogin($user)
    {
        if ($user->isAdmin()) {
            // Notificaciones para admin
            $citasPendientes = \App\Models\Cita::where('estado', 'pendiente')->count();
            
            if ($citasPendientes > 0) {
                session()->flash('info', "Tienes {$citasPendientes} citas pendientes de aprobación.");
            }
    
            // Nuevas reseñas
            $nuevasResenas = \App\Models\Resena::whereDate('created_at', '>=', now()->subDays(7))->count();
            if ($nuevasResenas > 0) {
                session()->flash('info', "Hay {$nuevasResenas} reseñas nuevas de la última semana.");
            }
    
        } else {
            // Notificaciones para cliente
            
            // 1. Citas pendientes de aprobar
            $citasPendientes = $user->citas()->where('estado', 'pendiente')->count();
            if ($citasPendientes > 0) {
                session()->flash('info', "Tienes {$citasPendientes} cita(s) esperando aprobación.");
            }
    
            // 2. Citas aprobadas próximas (próximas 7 días)
            $proximasCitas = $user->citas()
                ->where('estado', 'aceptada')
                ->whereBetween('fecha', [now(), now()->addDays(7)])
                ->count();
            
            if ($proximasCitas > 0) {
                session()->flash('success', "Tienes {$proximasCitas} cita(s) confirmada(s) para los próximos 7 días.");
            }
    
            // 3. Citas que pueden ser reseñadas
            $citasParaResenar = $user->citas()
                ->where('estado', 'aceptada')
                ->where('fecha', '<', today())
                ->whereDoesntHave('resena')
                ->count();
            
            if ($citasParaResenar > 0) {
                session()->flash('warning', "Tienes {$citasParaResenar} cita(s) completada(s) que puedes reseñar. ¡Tu opinión es importante!");
            }
    
            // 4. Recordatorio si tiene cita HOY
            $citaHoy = $user->citas()
                ->where('estado', 'aceptada')
                ->whereDate('fecha', today())
                ->first();
            
            if ($citaHoy) {
                session()->flash('warning', "¡Recordatorio! Tienes una cita HOY a las {$citaHoy->hora_inicio}. No olvides asistir.");
            }
    
            // 5. Citas rechazadas recientemente (últimos 7 días)
            $citasRechazadas = $user->citas()
                ->where('estado', 'rechazada')
                ->whereDate('updated_at', '>=', now()->subDays(7))
                ->count();
            
            if ($citasRechazadas > 0) {
                session()->flash('error', "Tienes {$citasRechazadas} cita(s) que fueron rechazadas. Revisa los detalles en 'Mis Citas'.");
            }
    
            // 6. Verificar si es cliente temporal
            if ($user->isTemporal()) {
                $citasCompletadas = $user->citas()->where('estado', 'aceptada')->count();
                
                if ($citasCompletadas >= 3) {
                    session()->flash('info', "¡Has completado {$citasCompletadas} citas! Contacta al administrador para convertirte en cliente permanente.");
                }
            }
        }
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Procesar registro
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'edad' => 'required|integer|min:18|max:120',
            'telefono' => 'required|string|max:15|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nombre' => $validated['nombre'],
            'apellidos' => $validated['apellidos'],
            'edad' => $validated['edad'],
            'telefono' => $validated['telefono'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'cliente',
            'tipo_cliente' => 'temporal',
        ]);

        // Auto-login después del registro (sin remember)
        Auth::login($user, false);

        return redirect('/cliente/dashboard')->with('success', '¡Registro exitoso! Bienvenido a JAMELZ.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        // Guardar info antes del logout
        $userId = Auth::id();
        $email = Auth::user()->email;

        // Logout
        Auth::logout();

        // Invalidar sesión
        $request->session()->invalidate();

        // Regenerar token CSRF
        $request->session()->regenerateToken();

        // Log de actividad
        \Log::info('Usuario cerró sesión', [
            'user_id' => $userId,
            'email' => $email,
            'ip' => $request->ip(),
        ]);

        // Redirigir con headers de no-caché
        return redirect('/login')
            ->with('success', 'Sesión cerrada correctamente.')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Redirigir basado en el rol del usuario
     */
    private function redirectBasedOnRole()
    {
        if (Auth::user()->isAdmin()) {
            return redirect('/admin/dashboard');
        }

        return redirect('/cliente/dashboard');
    }
}