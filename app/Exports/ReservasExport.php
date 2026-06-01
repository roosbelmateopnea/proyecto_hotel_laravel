<?php

namespace App\Exports;

use App\Models\Reserva;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReservasExport implements FromView, ShouldAutoSize
{
    /**
     * Acoplamos la vista de Blade para generar el reporte
     */
    public function view(): View
    {
        return view('admin.reports.excel', [
            // Como es para el admin, traemos todas las reservas de la base de datos
            'reservas' => Reserva::all() 
        ]);
    }
}