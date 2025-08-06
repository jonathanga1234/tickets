<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\SeguimientoController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketsSoportistaController;

use App\Http\Controllers\SoporteTicketController;
use App\Http\Controllers\ReporteTicketsController;
Route::middleware(['auth', 'verified'])->group(function () {

    // Ruta /dashboard solo para usuarios con rol admin
    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/seguimiento', [SeguimientoController::class, 'store'])->name('seguimiento.store');

    // Solo soportistas
    Route::get('/soporte/tickets', [SoporteTicketController::class, 'index'])->name('soporte.tickets');


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');

    Route::patch('/usuarios/{usuario}/toggle-estado', [UserController::class, 'toggleEstado'])->name('usuarios.toggleEstado');
    Route::get('/tickets/{id}/asignar', [TicketController::class, 'mostrarAsignacion'])->name('tickets.asignar.form');
    Route::post('/tickets/{id}/asignar', [TicketController::class, 'asignarSoportista'])->name('tickets.asignar');
    Route::get('/ticketsS/soportista', [TicketsSoportistaController::class, 'index'])->name('tickets.soportista.index');
    Route::get('/ticketsS/soportista/{id}', [TicketsSoportistaController::class, 'show'])->name('tickets.soportista.show');
    Route::put('/tickets/soportista/{id}/categoria', [TicketsSoportistaController::class, 'updateCategoria'])
    ->name('tickets.soportista.updateCategoria')
    ->middleware('auth');
      Route::get('/reportes/tickets/estado', [ReporteTicketsController::class, 'porEstado'])->name('reportes.tickets.estado');
    Route::get('/reportes/tickets/usuario', [ReporteTicketsController::class, 'porUsuario'])->name('reportes.tickets.usuario');
    Route::get('/reportes/tickets/soportista', [ReporteTicketsController::class, 'porSoportista'])->name('reportes.tickets.soportista');
    Route::get('/reportes/tickets/tipo', [ReporteTicketsController::class, 'porTipo'])->name('reportes.tickets.tipo');
    Route::get('/reportes/tickets/categoria', [ReporteTicketsController::class, 'porCategoria'])->name('reportes.tickets.categoria');
    Route::get('/reportes/tickets/todos', [ReporteTicketsController::class, 'todos'])->name('reportes.tickets.todos');
Route::get('/tickets/soportista/bitacora', [TicketsSoportistaController::class, 'bitacora'])
    ->name('tickets.soportista.bitacora');
    Route::get('/reportes', function () {
    return view('reportes.menu');
})->name('reportes.menu');
}
);

require __DIR__.'/auth.php';
