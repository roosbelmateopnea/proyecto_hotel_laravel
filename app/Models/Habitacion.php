<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    public $timestamps = false;
    protected $table = 'habitaciones';
    protected $fillable = ['num_habitacion', 'id_categoria', 'precio', 'estado'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }
}