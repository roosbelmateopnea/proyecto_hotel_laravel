<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReservaController extends Controller
{
 

    public function index()
    {
        return view('admin.reservas.index');
    }

    public function create()
    {
        return view('admin.reservas.create');
    }

    public function store()
    {
        //
    }

    public function edit($id)
    {
        return view('admin.reservas.edit');
    }

    public function update($id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}