<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Habitacion;
use App\Models\MetodoPago;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    // LISTAR RESERVAS
    public function index()
    {
        $reservas = Reserva::with([
            'usuario',
            'habitacion',
            'metodoPago'
        ])->get();

        return view(
            'admin.reservas.index',
            compact('reservas')
        );
    }

    // FORMULARIO CREAR
    public function create()
    {
        // CAMBIÉ ESTO PARA QUE NO DE ERROR
        $usuarios = User::all();

        $habitaciones = Habitacion::where(
            'estado',
            'disponible'
        )->get();

        $metodosPago = MetodoPago::all();

        return view(
            'admin.reservas.create',
            compact(
                'usuarios',
                'habitaciones',
                'metodosPago'
            )
        );
    }

    // GUARDAR RESERVA
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required',
            'id_habitacion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_final' => 'required|date|after:fecha_inicio',
            'num_personas' => 'required|integer|min:1',
            'id_metodo_pago' => 'required',
            'precio' => 'required'
        ]);

        Reserva::create([
            'id_usuario' => $request->id_usuario,
            'id_habitacion' => $request->id_habitacion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_final' => $request->fecha_final,
            'num_personas' => $request->num_personas,
            'precio' => $request->precio,
            'id_metodo_pago' => $request->id_metodo_pago,
            'estado' => 'activa'
        ]);

        return redirect()
            ->route('admin.reservas.index')
            ->with(
                'success',
                'Reserva creada correctamente'
            );
    }

    // FORM EDITAR
    public function edit($id)
    {
        $reserva = Reserva::findOrFail($id);

        $usuarios = User::all();

        $habitaciones = Habitacion::all();

        $metodosPago = MetodoPago::all();

        return view(
            'admin.reservas.edit',
            compact(
                'reserva',
                'usuarios',
                'habitaciones',
                'metodosPago'
            )
        );
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $reserva = Reserva::findOrFail($id);

        $reserva->update($request->all());

        return redirect()
            ->route('admin.reservas.index')
            ->with(
                'success',
                'Reserva actualizada correctamente'
            );
    }

    // ELIMINAR
    public function destroy($id)
    {
        $reserva = Reserva::findOrFail($id);

        $reserva->delete();

        return redirect()
            ->route('admin.reservas.index')
            ->with(
                'success',
                'Reserva eliminada correctamente'
            );
    }


    







}