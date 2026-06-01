<?php

namespace App\Http\Controllers\User;

use Barryvdh\DomPDF\Facade\Pdf;


use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Habitacion;
use App\Models\MetodoPago;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    // INDEX
    public function index()
    {
        $reservas = Reserva::with([
            'habitacion',
            'metodoPago'
        ])
        ->where('id_usuario', auth()->id())
        ->get();

        return view(
            'user.reservas.index',
            compact('reservas')
        );
    }


    // CREATE
    public function create()
    {
        $habitaciones = Habitacion::where(
            'estado',
            'disponible'
        )->get();

        $metodosPago = MetodoPago::all();

        return view(
            'user.reservas.create',
            compact(
                'habitaciones',
                'metodosPago'
            )
        );
    }


    // STORE
    public function store(Request $request)
    {
        Reserva::create([

            'id_usuario'      => auth()->id(),
            'id_habitacion'   => $request->id_habitacion,
            'fecha_inicio'    => $request->fecha_inicio,
            'fecha_final'     => $request->fecha_final,
            'num_personas'    => $request->num_personas,
            'precio'          => $request->precio,
            'id_metodo_pago'  => $request->id_metodo_pago,
            'estado'          => 'activa',

        ]);

        return redirect()
            ->route('reservas.index')
            ->with(
                'success',
                'Reserva creada correctamente'
            );
    }


    // EDIT
    public function edit(Reserva $reserva)
    {
        $habitaciones = Habitacion::all();

        $metodosPago = MetodoPago::all();

        return view(
            'user.reservas.edit',
            compact(
                'reserva',
                'habitaciones',
                'metodosPago'
            )
        );
    }


    // UPDATE
    public function update(
        Request $request,
        Reserva $reserva
    )
    {
        $reserva->update([

            'id_habitacion'   => $request->id_habitacion,
            'fecha_inicio'    => $request->fecha_inicio,
            'fecha_final'     => $request->fecha_final,
            'num_personas'    => $request->num_personas,
            'precio'          => $request->precio,
            'id_metodo_pago'  => $request->id_metodo_pago,

        ]);

        return redirect()
            ->route('reservas.index')
            ->with(
                'success',
                'Reserva actualizada'
            );
    }


    // DELETE
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return redirect()
            ->route('reservas.index')
            ->with(
                'success',
                'Reserva eliminada'
            );
    }
}