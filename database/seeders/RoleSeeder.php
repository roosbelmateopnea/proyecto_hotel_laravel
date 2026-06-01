<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        // Permisos del home admin
        Permission::firstOrCreate(['name' => 'admin.home'])->syncRoles([$admin, $user]);

        // Permisos de reservas
        Permission::firstOrCreate(['name' => 'admin.reservas.index'])->syncRoles([$admin, $user]);
        Permission::firstOrCreate(['name' => 'admin.reservas.create'])->syncRoles([$admin, $user]);
        Permission::firstOrCreate(['name' => 'admin.reservas.edit'])->syncRoles([$admin, $user]);
        Permission::firstOrCreate(['name' => 'admin.reservas.destroy'])->syncRoles([$admin]);

        // Permisos de habitaciones (solo admin)
        Permission::firstOrCreate(['name' => 'admin.habitaciones.index'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'admin.habitaciones.create'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'admin.habitaciones.edit'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'admin.habitaciones.destroy'])->syncRoles([$admin]);

        // Permisos de usuarios (solo admin)
        Permission::firstOrCreate(['name' => 'admin.usuarios.index'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'admin.usuarios.edit'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'admin.usuarios.update'])->syncRoles([$admin]);

        // Permisos de reportes
        Permission::firstOrCreate(['name' => 'admin.reportes.index'])->syncRoles([$admin, $user]);
    }
}