<?php

namespace App\Providers;

use App\Models\Documento;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('auth.register', function ($view) {
            $view->with('documentos', Documento::all());
        });
    }
}