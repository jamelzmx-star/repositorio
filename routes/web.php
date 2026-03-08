<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\CalendarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - VERSIÓN CORREGIDA
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Ruta raíz (Home)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('cliente.dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest', 'prevent.back.history'])->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1'); // 5 intentos por minuto
    
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1'); // 10 registros por minuto
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Rutas de ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin', 'prevent.back.history'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // ========== GESTIÓN DE CLIENTES ==========
    Route::get('/clientes', [AdminController::class, 'clientes'])->name('clientes');
    Route::post('/clientes/{user}/aprobar', [AdminController::class, 'aprobarCliente'])->name('clientes.aprobar');
    
    // ========== GESTIÓN DE CITAS ==========
    Route::get('/citas', [AdminController::class, 'citas'])->name('citas');
    Route::post('/citas/{cita}/aprobar', [AdminController::class, 'aprobar'])->name('citas.aprobar');
    Route::post('/citas/{cita}/rechazar', [AdminController::class, 'rechazar'])->name('citas.rechazar');
    
    // ========== GESTIÓN DE SERVICIOS ==========
    Route::get('/servicios', [AdminController::class, 'servicios'])->name('servicios');
    Route::post('/servicios/crear', [AdminController::class, 'crearServicio'])->name('servicios.crear');
    Route::put('/servicios/{servicio}/actualizar', [AdminController::class, 'actualizarServicio'])->name('servicios.actualizar');
    Route::post('/servicios/{servicio}/toggle', [AdminController::class, 'toggleServicio'])->name('servicios.toggle');
});

/*
|--------------------------------------------------------------------------
| Rutas de CLIENTE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'prevent.back.history'])->prefix('cliente')->name('cliente.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('cliente.dashboard');
    })->name('dashboard');
    
    // ========== MIS CITAS ==========
    Route::get('/mis-citas', [CitaController::class, 'misCitas'])->name('mis-citas');
    
    // ========== CREAR CITA ==========
    Route::get('/citas/crear', [CitaController::class, 'create'])->name('citas.crear');
    Route::post('/citas', [CitaController::class, 'store'])
        ->middleware('throttle:10,1') // 10 citas por minuto
        ->name('citas.store');
    
    // ========== CANCELAR CITA ==========
    Route::delete('/citas/{cita}', [CitaController::class, 'destroy'])->name('citas.destroy');
    
    // ========== HISTORIAL (solo clientes permanentes) ==========
    Route::get('/historial', [CitaController::class, 'historial'])
        ->middleware('cliente.permanente')
        ->name('historial');
});

/*
|--------------------------------------------------------------------------
| Calendario (accesible para todos los autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendario.index');
    Route::get('/calendario/eventos', [CalendarioController::class, 'eventos'])->name('calendario.eventos');
});

/*
|--------------------------------------------------------------------------
| API Routes (AJAX)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('api')->name('api.')->group(function () {
    Route::post('/verificar-disponibilidad', [CitaController::class, 'verificarDisponibilidad'])
        ->middleware('throttle:60,1') // 60 peticiones por minuto
        ->name('verificar-disponibilidad');
});