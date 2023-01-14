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
//        $advier = Role::create(['name' => 'adviser']);
        $owner = Role::create(['name' => 'client']);

//        Permission::create(['name' => 'approve properties ']);
//        Permission::create(['name' => '']);
    }
}
