<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Constructor - Aplicar middleware para prevenir caché
     */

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

        // Verificar si marcó "Recordarme"
        $remember = $request->filled('remember');

        // Intentar autenticación
        if (Auth::attempt($credentials, $remember)) {
            // Regenerar sesión para prevenir session fixation
            $request->session()->regenerate();

            // Log de actividad (opcional)
            \Log::info('Usuario inició sesión', [
                'user_id' => Auth::id(),
                'email' => Auth::user()->email,
                'remember' => $remember,
                'ip' => $request->ip(),
            ]);

            // Mensaje de bienvenida
            $mensaje = $remember 
                ? '¡Bienvenido! Tu sesión permanecerá activa.'
                : '¡Bienvenido! Recuerda cerrar sesión al terminar.';

            // Redirigir según el rol
            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/admin/dashboard')->with('success', $mensaje);
            }

            return redirect()->intended('/cliente/dashboard')->with('success', $mensaje);
        }

        // Login fallido
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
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