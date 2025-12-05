<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|---------------------------------------------------------------------------
| Rutas de la Aplicación
|---------------------------------------------------------------------------
|
| Aquí se definen todas las rutas de la aplicación
| Se separan en rutas públicas, autenticadas y solo para administradores
|
*/

// ============================================================================
// RUTAS PÚBLICAS (Sin autenticación)
// ============================================================================

Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de Autenticación
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    // Registro
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ============================================================================
// RUTAS AUTENTICADAS (Solo usuarios logueados)
// ============================================================================

Route::middleware('auth')->group(function () {
    // Dashboard del Usuario
    Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');

    // Reservas del Usuario
    Route::prefix('reservas')->name('user.reservations.')->group(function () {
        Route::get('/', [ReservationController::class, 'userIndex'])->name('index');
        Route::get('/crear', [ReservationController::class, 'create'])->name('create');
        Route::post('/', [ReservationController::class, 'store'])->name('store');
        Route::get('/{reservation}', [ReservationController::class, 'show'])->name('show');
        Route::post('/{reservation}/cancelar', [ReservationController::class, 'cancel'])->name('cancel');
    });

    // AJAX: Obtener horarios disponibles
    Route::get('/api/slots', [ReservationController::class, 'getAvailableSlots'])->name('api.slots');
});

// ============================================================================
// RUTAS DE ADMINISTRADOR
// ============================================================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard del Administrador
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Gestión de Servicios
    Route::resource('servicios', ServiceController::class, [
        'names' => [
            'index' => 'services.index',
            'create' => 'services.create',
            'store' => 'services.store',
            'edit' => 'services.edit',
            'update' => 'services.update',
            'destroy' => 'services.destroy',
        ],
    ]);
    Route::post('/servicios/{service}/toggle', [ServiceController::class, 'toggleActive'])->name('services.toggle');

    // Gestión de Reservas
    Route::prefix('reservas')->name('reservations.')->group(function () {
        Route::get('/', [ReservationController::class, 'adminIndex'])->name('index');
        Route::get('/{reservation}', [ReservationController::class, 'show'])->name('show');
        Route::post('/{reservation}/estado', [ReservationController::class, 'updateStatus'])->name('update-status');
    });
});
