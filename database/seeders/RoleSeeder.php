<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = Role::create(['name' => 'admin']);
        $asesor = Role::create(['name' => 'asesor']);
        $client = Role::create(['name' => 'client']);


        Permission::create(['name' => 'ver propiedades', 'guard_name' => 'web']);
        Permission::create(['name' => 'crear propiedades', 'guard_name' => 'web']);
        Permission::create(['name' => 'eliminar propiedades', 'guard_name' => 'web']);
        Permission::create(['name' => 'aprobar propiedades', 'guard_name' => 'web']);

        Permission::create(['name' => 'ver usuarios', 'guard_name' => 'web']);
        Permission::create(['name' => 'eliminar usuarios', 'guard_name' => 'web']);

        Permission::create(['name' => 'ver categorias', 'guard_name' => 'web']);
        Permission::create(['name' => 'crear categorias', 'guard_name' => 'web']);
        Permission::create(['name' => 'editar categorias', 'guard_name' => 'web']);
        Permission::create(['name' => 'eliminar categorias', 'guard_name' => 'web']);

        Permission::create(['name' => 'ver servicios', 'guard_name' => 'web']);
        Permission::create(['name' => 'editar servicios', 'guard_name' => 'web']);
        Permission::create(['name' => 'crear servicios', 'guard_name' => 'web']);
        Permission::create(['name' => 'eliminar servicios', 'guard_name' => 'web']);


        $admin->syncPermissions([
            'ver propiedades',
            'crear propiedades',
            'eliminar propiedades',
            'aprobar propiedades',
            'ver usuarios',
            'eliminar usuarios',
            'ver categorias',
            'crear categorias',
            'editar categorias',
            'eliminar categorias',
            'ver servicios',
            'editar servicios',
            'crear servicios',
            'eliminar servicios',
        ]);

        $asesor->syncPermissions([
            'ver propiedades',
            'crear propiedades',
            'eliminar propiedades',
            'aprobar propiedades',
        ]);
        $client->syncPermissions([
            'ver propiedades',
            'crear propiedades',
            'eliminar propiedades',
        ]);
    }
}
