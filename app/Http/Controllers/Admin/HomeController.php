<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Reserva;
use App\Models\Habitacion;

class HomeController extends Controller
{
    public function index()
    {
        $totalReservas     = Reserva::where('estado', 'activa')->count();
        $totalHabitaciones = Habitacion::count();
        $totalUsuarios     = User::count();
        $ingresosMes       = Reserva::whereMonth('created_at', now()->month)->sum('precio');
        $reservasRecientes = Reserva::with(['usuario', 'habitacion.categoria'])
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();

        return view('admin.Admin', compact(
            'totalReservas',
            'totalHabitaciones',
            'totalUsuarios',
            'ingresosMes',
            'reservasRecientes'
        ));
    }
}