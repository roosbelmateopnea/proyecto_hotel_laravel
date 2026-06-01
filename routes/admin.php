<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\ReservaController;
use App\Http\Controllers\Admin\HabitacionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\Reports\ExcelController;

// DASHBOARD
Route::get('/', [HomeController::class, 'index'])
    ->middleware('can:admin.home')
    ->name('admin.home');

// RESERVAS
Route::get('/reservas', [ReservaController::class, 'index'])
    ->middleware('can:admin.reservas.index')
    ->name('admin.reservas.index');

Route::get('/reservas/create', [ReservaController::class, 'create'])
    ->middleware('can:admin.reservas.create')
    ->name('admin.reservas.create');

Route::post('/reservas', [ReservaController::class, 'store'])
    ->middleware('can:admin.reservas.create')
    ->name('admin.reservas.store');

Route::get('/reservas/{reserva}/edit', [ReservaController::class, 'edit'])
    ->middleware('can:admin.reservas.edit')
    ->name('admin.reservas.edit');

Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])
    ->middleware('can:admin.reservas.edit')
    ->name('admin.reservas.update');

Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])
    ->middleware('can:admin.reservas.destroy')
    ->name('admin.reservas.destroy');

Route::get('/reservas/rooms-by-type', [ReservaController::class, 'getRoomsByType'])
    ->name('admin.reservas.rooms');

// HABITACIONES
Route::resource('habitaciones', HabitacionController::class)
    ->middleware('can:admin.habitaciones.index')
    ->parameters(['habitaciones' => 'habitacion'])
    ->names('admin.habitaciones');

// USUARIOS
Route::resource('usuarios', UserController::class)
    ->middleware('can:admin.usuarios.index')
    ->parameters(['usuarios' => 'usuario'])
    ->names('admin.usuarios');

// REPORTES
Route::get('/reportes', [ReporteController::class, 'index'])
    ->middleware('can:admin.reportes.index')
    ->name('admin.reportes.index');

Route::get('/reportes/excel', [ReporteController::class, 'exportExcel'])
    ->middleware('can:admin.reportes.index')
    ->name('admin.reportes.excel');

Route::get('/reportes/pdf/{reserva}', [ReporteController::class, 'exportPdf'])
    ->middleware('can:admin.reportes.index')
    ->name('admin.reportes.pdf');




Route::get('/reservas/excel', [ExcelController::class, 'reservas'])->name('admin.reservas.excel');


Route::get('/logs/stream', [\App\Http\Controllers\LogController::class, 'stream'])
    ->name('admin.logs.stream');


Route::get('/logs/stream', [\App\Http\Controllers\LogController::class, 'stream'])
    ->name('admin.logs.stream');

