<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('reservas')->insert([
            [
                'id_usuario'     => 1,
                'id_habitacion'  => 9,
                'fecha_inicio'   => '2026-05-08',
                'fecha_final'    => '2026-05-31',
                'num_personas'   => 1,
                'precio'         => 6900000.00,
                'estado'         => 'activa',
                'id_metodo_pago' => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}