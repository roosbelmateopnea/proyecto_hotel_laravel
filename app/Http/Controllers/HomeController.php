<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Categoria;

class HomeController extends Controller
{
    public function index()
    {
        $habitaciones = Habitacion::with('categoria')->get();

        $categorias = Categoria::all();

        return view(
            'home',
            compact(
                'habitaciones',
                'categorias'
            )
        );
    }
}