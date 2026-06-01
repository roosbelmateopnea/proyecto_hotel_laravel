<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\Reports\PdfController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\ReservaController as UserReservaController;

/*
|--------------------------------------------------------------------------
| HOME & PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| AUTH PROTECTED (Usuarios Logueados)
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/reservas/{reserva}/pdf', [
        PdfController::class,
        'reserva'
    ])->name('reservas.pdf');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.home');
        }
        return redirect()->route('home');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | RESERVAS USER
    |--------------------------------------------------------------------------
    */

    // LISTAR
    Route::get('/reservas', [
        UserReservaController::class,
        'index'
    ])->name('reservas.index');

    // CREAR
    Route::get('/reservas/create', [
        UserReservaController::class,
        'create'
    ])->name('reservas.create');

    // GUARDAR
    Route::post('/reservas', [
        UserReservaController::class,
        'store'
    ])->name('reservas.store');

    // EDITAR
    Route::get('/reservas/{reserva}/edit', [
        UserReservaController::class,
        'edit'
    ])->name('reservas.edit');

    // ACTUALIZAR
    Route::put('/reservas/{reserva}', [
        UserReservaController::class,
        'update'
    ])->name('reservas.update');

    // ELIMINAR
    Route::delete('/reservas/{reserva}', [
        UserReservaController::class,
        'destroy'
    ])->name('reservas.destroy');


    /*
    |--------------------------------------------------------------------------
    | ADMIN PROTEGIDO
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified',
        'role:admin'
    ])
    ->prefix('admin')
    ->group(base_path('routes/admin.php'));

});


// LOGS - público para widget
Route::get('/logs/stream', [\App\Http\Controllers\LogController::class, 'stream'])
    ->name('admin.logs.stream');