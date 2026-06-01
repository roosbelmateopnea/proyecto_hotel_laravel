<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Habitacion;
use App\Models\MetodoPago;
use App\Models\User; // 👈 IMPORTANTE: Importamos el modelo User para poder crearlo
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // 👈 IMPORTANTE: Para encriptar la contraseña
use Illuminate\Support\Facades\Auth; // 👈 IMPORTANTE: Para iniciar sesión automáticamente
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservaMail;
use App\Mail\BienvenidaMail; // 👈 IMPORTANTE: Importamos tu Mailable de bienvenida

class ReservaController extends Controller
{
    // INDEX - Listar reservas del usuario logueado
    public function index()
    {
        $reservas = Reserva::with([
            'habitacion',
            'metodoPago'
        ])
        ->where('id_usuario', auth()->id())
        ->get();

        return view('user.reservas.index', compact('reservas'));
    }

    // CREATE - Mostrar el formulario de creación
    public function create()
    {
        $habitaciones = Habitacion::where('estado', 'disponible')->get();
        $metodosPago = MetodoPago::all();

        return view('user.reservas.create', compact('habitaciones', 'metodosPago'));
    }

    // STORE - Guardar la reserva en la base de datos y enviar el correo
    public function store(Request $request)
    {
        // 1. Creamos y guardamos la reserva con los datos del formulario
        $reserva = Reserva::create([
            'id_usuario'      => auth()->id(),
            'id_habitacion'   => $request->id_habitacion,
            'fecha_inicio'    => $request->fecha_inicio,
            'fecha_final'     => $request->fecha_final,
            'num_personas'    => $request->num_personas,
            'precio'          => $request->precio,
            'id_metodo_pago'  => $request->id_metodo_pago,
            'estado'          => 'activa',
        ]);

        // 2. Enviamos el correo de confirmación al cliente de inmediato
        Mail::to(auth()->user()->email)->send(new ReservaMail(auth()->user()->name, $reserva));

        return redirect()
            ->route('reservas.index')
            ->with('success', 'Reserva creada correctamente y correo de confirmación enviado.');
    }

    // EDIT - Mostrar formulario de edición
    public function edit(Reserva $reserva)
    {
        $habitaciones = Habitacion::all();
        $metodosPago = MetodoPago::all();

        return view('user.reservas.edit', compact('reserva', 'habitaciones', 'metodosPago'));
    }

    // UPDATE - Procesar los cambios de la reserva
    public function update(Request $request, Reserva $reserva)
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
            ->with('success', 'Reserva actualizada correctamente.');
    }

    // DELETE - Eliminar una reserva
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return redirect()
            ->route('reservas.index')
            ->with('success', 'Reserva eliminada.');
    }

    // 🚀 NUEVO MÉTODO: Maneja el registro público, loguea al cliente y envía bienvenida
    public function registrarUsuario(Request $request)
    {
        // 1. Validamos los datos que vienen del formulario público de la web
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed', 
        ]);

        // 2. Creamos el usuario en la base de datos
        $usuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Opcional: Si usas roles de Spatie para el cliente
        // $usuario->assignRole('cliente');

        // 3. Enviamos el correo de bienvenida capturando excepciones por seguridad
        try {
            Mail::to($usuario->email)->send(new BienvenidaMail($usuario->name));
        } catch (\Exception $e) {
            \Log::error("Error enviando bienvenida desde ReservaController: " . $e->getMessage());
        }

        // 4. Autenticamos al usuario automáticamente para que no tenga que hacer login
        Auth::login($usuario);

        // 5. Lo mandamos directo al index de reservas con su alerta de éxito
        return redirect()
            ->route('reservas.index')
            ->with('success', '¡Registro exitoso! Bienvenido a Hotel Luxury.');
    }
}