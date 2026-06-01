<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Exports\ReservasExport;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function reservas()
    {

        return Excel::download(new ReservasExport, 'Reporte_Reservas.xlsx');
    }
}