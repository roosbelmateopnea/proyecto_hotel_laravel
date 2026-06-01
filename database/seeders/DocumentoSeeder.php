<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('documentos')->insert([
            ['nombre' => 'Cedula de ciudadania'],
            ['nombre' => 'Tarjeta de identidad'],
            ['nombre' => 'Cedula extranjera'],
            ['nombre' => 'Pasaporte'],
        ]);
    }
}