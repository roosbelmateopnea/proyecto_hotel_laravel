<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Habitacion;
use App\Models\Categoria;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{

    // LISTAR
    public function index()
    {
        $habitaciones = Habitacion::with('categoria')->get();

        return view(
            'admin.habitaciones.index',
            compact('habitaciones')
        );
    }


    // FORM CREAR
    public function create()
    {
        $categorias = Categoria::all();

        return view(
            'admin.habitaciones.create',
            compact('categorias')
        );
    }


    // GUARDAR
    public function store(Request $request)
    {
        $request->validate([
            'num_habitacion' => 'required',
            'id_categoria' => 'required',
            'precio' => 'required',
            'estado' => 'required'
        ]);

        Habitacion::create($request->all());

        return redirect()
            ->route('admin.habitaciones.index')
            ->with('success', 'Habitación creada correctamente');
    }


    // EDITAR
    public function edit(Habitacion $habitacion)
    {
        $categorias = Categoria::all();

        return view(
            'admin.habitaciones.edit',
            compact('habitacion', 'categorias')
        );
    }


    // ACTUALIZAR
    public function update(Request $request, Habitacion $habitacion)
    {
        $request->validate([
            'num_habitacion' => 'required',
            'id_categoria' => 'required',
            'precio' => 'required',
            'estado' => 'required'
        ]);

        $habitacion->update($request->all());

        return redirect()
            ->route('admin.habitaciones.index')
            ->with('success', 'Habitación actualizada');
    }


    // ELIMINAR
    public function destroy(Habitacion $habitacion)
    {
        $habitacion->delete();

        return redirect()
            ->route('admin.habitaciones.index')
            ->with('success', 'Habitación eliminada');
    }
}