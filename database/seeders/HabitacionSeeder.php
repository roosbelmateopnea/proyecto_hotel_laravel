<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HabitacionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('habitaciones')->insert([
            ['num_habitacion' => '101', 'id_categoria' => 1, 'precio' => 100000, 'estado' => 'disponible'],
            ['num_habitacion' => '102', 'id_categoria' => 1, 'precio' => 100000, 'estado' => 'disponible'],
            ['num_habitacion' => '103', 'id_categoria' => 1, 'precio' => 100000, 'estado' => 'disponible'],
            ['num_habitacion' => '201', 'id_categoria' => 2, 'precio' => 200000, 'estado' => 'disponible'],
            ['num_habitacion' => '202', 'id_categoria' => 2, 'precio' => 200000, 'estado' => 'disponible'],
            ['num_habitacion' => '203', 'id_categoria' => 2, 'precio' => 200000, 'estado' => 'disponible'],
            ['num_habitacion' => '301', 'id_categoria' => 3, 'precio' => 300000, 'estado' => 'disponible'],
            ['num_habitacion' => '302', 'id_categoria' => 3, 'precio' => 300000, 'estado' => 'disponible'],
            ['num_habitacion' => '303', 'id_categoria' => 3, 'precio' => 300000, 'estado' => 'disponible'],
        ]);
    }
}