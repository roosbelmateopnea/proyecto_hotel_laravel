<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\ReservaController;
use App\Http\Controllers\Admin\HabitacionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReporteController;

// Dashboard
Route::get('', [HomeController::class, 'index'])
    ->middleware('can:admin.home')
    ->name('admin.home');

// Reservas
Route::get('reservas', [ReservaController::class, 'index'])
    ->middleware('can:admin.reservas.index')
    ->name('admin.reservas.index');

Route::get('reservas/create', [ReservaController::class, 'create'])
    ->middleware('can:admin.reservas.create')
    ->name('admin.reservas.create');

Route::post('reservas', [ReservaController::class, 'store'])
    ->middleware('can:admin.reservas.create')
    ->name('admin.reservas.store');

Route::get('reservas/{reserva}/edit', [ReservaController::class, 'edit'])
    ->middleware('can:admin.reservas.edit')
    ->name('admin.reservas.edit');

Route::put('reservas/{reserva}', [ReservaController::class, 'update'])
    ->middleware('can:admin.reservas.edit')
    ->name('admin.reservas.update');

Route::delete('reservas/{reserva}', [ReservaController::class, 'destroy'])
    ->middleware('can:admin.reservas.destroy')
    ->name('admin.reservas.destroy');

Route::get('reservas/rooms-by-type', [ReservaController::class, 'getRoomsByType'])
    ->name('admin.reservas.rooms');

// Habitaciones
Route::get('habitaciones', [HabitacionController::class, 'index'])
    ->middleware('can:admin.habitaciones.index')
    ->name('admin.habitaciones.index');

Route::get('habitaciones/create', [HabitacionController::class, 'create'])
    ->middleware('can:admin.habitaciones.create')
    ->name('admin.habitaciones.create');

Route::post('habitaciones', [HabitacionController::class, 'store'])
    ->middleware('can:admin.habitaciones.create')
    ->name('admin.habitaciones.store');

Route::get('habitaciones/{habitacion}/edit', [HabitacionController::class, 'edit'])
    ->middleware('can:admin.habitaciones.edit')
    ->name('admin.habitaciones.edit');

Route::put('habitaciones/{habitacion}', [HabitacionController::class, 'update'])
    ->middleware('can:admin.habitaciones.edit')
    ->name('admin.habitaciones.update');

Route::delete('habitaciones/{habitacion}', [HabitacionController::class, 'destroy'])
    ->middleware('can:admin.habitaciones.destroy')
    ->name('admin.habitaciones.destroy');

// Usuarios
Route::get('users', [UserController::class, 'index'])
    ->middleware('can:admin.usuarios.index')
    ->name('admin.usuarios.index');

Route::get('users/{user}/edit', [UserController::class, 'edit'])
    ->middleware('can:admin.usuarios.edit')
    ->name('admin.usuarios.edit');

Route::put('users/{user}', [UserController::class, 'update'])
    ->middleware('can:admin.usuarios.update')
    ->name('admin.usuarios.update');

// Reportes
Route::get('reportes', [ReporteController::class, 'index'])
    ->middleware('can:admin.reportes.index')
    ->name('admin.reportes.index');

Route::get('reportes/excel', [ReporteController::class, 'exportExcel'])
    ->middleware('can:admin.reportes.index')
    ->name('admin.reportes.excel');

Route::get('reportes/pdf/{reserva}', [ReporteController::class, 'exportPdf'])
    ->middleware('can:admin.reportes.index')
    ->name('admin.reportes.pdf');