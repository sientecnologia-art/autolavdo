<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\LavadorController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\EmpresaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Aquí defines todas las rutas de tu aplicación.
|--------------------------------------------------------------------------
*/

// 🔹 Ruta principal (dashboard)
Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// ======================================================
// 🔹 AUTENTICACIÓN
// ======================================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 🔹 Perfil
Route::get('/profile/edit', function () {
    return view('profile.edit');
})->middleware(['auth'])->name('profile.edit');

// ======================================================
// 🔹 CLIENTES (administrador y cajero)
// ======================================================
Route::middleware(['auth','rol:administrador,cajero'])->group(function () {
    Route::resource('clientes', ClienteController::class);
});

// ======================================================
// 🔹 TICKETS (administrador y cajero)
// ======================================================
Route::middleware(['auth','rol:administrador,cajero'])->group(function () {
    Route::resource('tickets', TicketController::class);
    Route::get('tickets/{ticket}/pago', [TicketController::class,'pago'])->name('tickets.pago');
    Route::post('tickets/{ticket}/finalizar', [TicketController::class,'finalizar'])->name('tickets.finalizar');

    // ✅ Nueva ruta para buscar cliente por placas
    Route::post('tickets/buscar-cliente', [TicketController::class,'buscarCliente'])->name('tickets.buscarCliente');
});

// ======================================================
// 🔹 REPORTES (solo administradores)
// ======================================================
Route::middleware(['auth','rol:administrador'])->group(function () {
    Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
});

// ======================================================
// 🔹 BACKUPS (solo administradores)
// ======================================================
Route::middleware(['auth','rol:administrador'])->group(function () {
    Route::get('/admin/backups', [BackupController::class, 'index'])->name('backups.index');
    Route::post('/admin/backups/configure', [BackupController::class, 'configure'])->name('backups.configure');
});

// ======================================================
// 🔹 LAVADORES (solo administradores)
// ======================================================
Route::middleware(['auth','rol:administrador'])->group(function () {
    Route::resource('lavadores', LavadorController::class)->parameters([
        'lavadores' => 'lavador'
    ]);
});

// ======================================================
// 🔹 PAQUETES (solo administradores)
// ======================================================
Route::middleware(['auth','rol:administrador'])->group(function () {
    Route::resource('paquetes', PaqueteController::class);
});

// ======================================================
// 🔹 EMPRESA (solo administradores)
// ======================================================
Route::middleware(['auth','rol:administrador'])->group(function () {
    Route::resource('empresa', EmpresaController::class);
});
