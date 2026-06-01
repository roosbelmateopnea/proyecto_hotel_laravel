<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    // INDEX
    public function index()
    {
        $usuarios = User::with('roles')->get();

        return view(
            'admin.usuarios.index',
            compact('usuarios')
        );
    }


    // CREATE
    public function create()
    {
        $roles = Role::all();

        return view(
            'admin.usuarios.create',
            compact('roles')
        );
    }


    // STORE
    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'

        ]);

        $usuario = User::create([

            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)

        ]);

        $usuario->assignRole($request->role);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente');

    }


    // EDIT
    public function edit(User $usuario)
    {

        $roles = Role::all();

        return view(
            'admin.usuarios.edit',
            compact('usuario', 'roles')
        );

    }


    // UPDATE
    public function update(Request $request, User $usuario)
    {

        $request->validate([

            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required'

        ]);

        $usuario->update([

            'name' => $request->name,
            'email' => $request->email

        ]);

        $usuario->syncRoles([$request->role]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado');

    }


    // DESTROY
    public function destroy(User $usuario)
    {

        $usuario->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado');

    }

}