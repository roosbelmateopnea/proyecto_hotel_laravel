<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'id_usuario',
        'id_habitacion',
        'fecha_inicio',
        'fecha_final',
        'num_personas',
        'precio',
        'estado',
        'id_metodo_pago'
    ];

    // Si tu tabla NO tiene created_at y updated_at
    public $timestamps = false;

    // RELACIÓN USUARIO
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // RELACIÓN HABITACIÓN
    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'id_habitacion');
    }

    // RELACIÓN MÉTODO DE PAGO
    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'id_metodo_pago');
    }
}