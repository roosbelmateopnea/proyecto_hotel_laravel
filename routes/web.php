<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Página de inicio pública
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rutas protegidas por autenticación
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Redirigir /dashboard según rol
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.home');
        }
        return redirect()->route('home');
    })->name('dashboard');

    // Rutas del panel admin (protegidas por permisos de Spatie)
    Route::prefix('admin')->group(base_path('routes/admin.php'));
});