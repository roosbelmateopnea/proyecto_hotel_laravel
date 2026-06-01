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
        $totalReservas = Reserva::count();

        $totalHabitaciones = Habitacion::count();

        $totalUsuarios = User::count();

        $ingresosMes = Reserva::sum('precio');

        $reservasRecientes = Reserva::with('habitacion')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.admin', compact(
            'totalReservas',
            'totalHabitaciones',
            'totalUsuarios',
            'ingresosMes',
            'reservasRecientes'
        ));
    }
}