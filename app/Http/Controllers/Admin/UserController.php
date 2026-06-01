<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // INDEX - Listar todos los usuarios con sus roles
    public function index()
    {
        $usuarios = User::with('roles')->get();

        return view('admin.usuarios.index', compact('usuarios'));
    }


    public function create()
    {
        $roles = Role::all();

        return view('admin.usuarios.create', compact('roles'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        // 1. Creamos el usuario en la base de datos
        $usuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);


        $usuario->assignRole($request->role);

        \Illuminate\Support\Facades\Mail::to($usuario->email)
            ->send(new \App\Mail\BienvenidaMail($usuario->name));

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente y correo de bienvenida enviado.');
    }

  
    public function edit(User $usuario)
    {
        $roles = Role::all();

        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

  
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'role' => 'required'
        ]);

        $usuario->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        $usuario->syncRoles([$request->role]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente');
    }

   
    public function destroy(User $usuario)
    {

        if ($usuario->id === auth()->id()) {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }


        \App\Models\Reserva::where('id_usuario', $usuario->id)->delete();

        $usuario->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario y todas sus reservas asociadas eliminados correctamente');
    }
}