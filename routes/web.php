<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\CalendarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResenaController;

/*
|--------------------------------------------------------------------------
| Web Routes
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
| Autenticación (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest', 'prevent.back.history'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Rutas de ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin', 'prevent.back.history'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestión de clientes
    Route::get('/clientes', [AdminController::class, 'clientes'])->name('clientes');
    Route::post('/clientes/{user}/aprobar', [AdminController::class, 'aprobarCliente'])->name('clientes.aprobar');

    // Gestión de citas
    Route::get('/citas', [AdminController::class, 'citas'])->name('citas');
    Route::post('/citas/{cita}/aprobar', [AdminController::class, 'aprobar'])->name('citas.aprobar');
    Route::post('/citas/{cita}/rechazar', [AdminController::class, 'rechazar'])->name('citas.rechazar');

    // Gestión de servicios
    Route::get('/servicios', [AdminController::class, 'servicios'])->name('servicios');
    Route::post('/servicios/crear', [AdminController::class, 'crearServicio'])->name('servicios.crear');
    Route::put('/servicios/{servicio}/actualizar', [AdminController::class, 'actualizarServicio'])->name('servicios.actualizar');
    Route::post('/servicios/{servicio}/toggle', [AdminController::class, 'toggleServicio'])->name('servicios.toggle');

    // Gestión de reseñas
    Route::get('/resenas', [ResenaController::class, 'index'])->name('resenas');
    Route::post('/resenas/{resena}/toggle', [ResenaController::class, 'toggleVisibilidad'])->name('resenas.toggle');
    Route::delete('/resenas/{resena}', [ResenaController::class, 'eliminar'])->name('resenas.eliminar');

});

/*
|--------------------------------------------------------------------------
| Rutas de CLIENTE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'prevent.back.history'])->prefix('cliente')->name('cliente.')->group(function () {

    // ✅ FIX Bug 2: Delegar al controlador para que pase las variables correctas a la vista
    Route::get('/dashboard', [CitaController::class, 'dashboard'])->name('dashboard');

    // Mis citas
    Route::get('/mis-citas', [CitaController::class, 'misCitas'])->name('mis-citas');

    // ✅ FIX Bug 1: Nombres de métodos corregidos (crear/guardar/cancelar)
    Route::get('/citas/crear', [CitaController::class, 'crear'])->name('citas.crear');
    Route::post('/citas', [CitaController::class, 'guardar'])
        ->middleware('throttle:10,1')
        ->name('citas.guardar');
    Route::post('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');

    // Historial (solo clientes permanentes)
    Route::get('/historial', [CitaController::class, 'historial'])
        ->middleware('cliente.permanente')
        ->name('historial');
    
    // Rutas de reseñas
    Route::get('/citas/{cita}/resena', [ResenaController::class, 'crear'])->name('resenas.crear');
    Route::post('/citas/{cita}/resena', [ResenaController::class, 'guardar'])->name('resenas.guardar');

    // Historial detallado de clientes (Admin)
    Route::get('/clientes/{user}/historial', [AdminController::class, 'historialCliente'])->name('clientes.historial');

});

/*
|--------------------------------------------------------------------------
| Calendario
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
    // ✅ FIX Bug 3: Nombre de método corregido (verificarDisponibilidadApi)
    Route::post('/verificar-disponibilidad', [CitaController::class, 'verificarDisponibilidadApi'])
        ->middleware('throttle:60,1')
        ->name('verificar-disponibilidad');
});