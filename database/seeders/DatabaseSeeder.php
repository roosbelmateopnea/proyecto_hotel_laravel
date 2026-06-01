<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DocumentoSeeder::class,
            CategoriaSeeder::class,
            HabitacionSeeder::class,
            MetodoPagoSeeder::class,
            RoleSeeder::class,
        ]);

        User::factory()->create([
            'name'      => 'Admin',
            'last_name' => 'Hotel',
            'email'     => 'admin@hotel.com',
            'password'  => bcrypt('Admin1234!'),
        ])->assignRole('admin');

        $this->call([
            ReservaSeeder::class, 
        ]);
    }
}