<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends BaseController
{
    public function roles(Request $request){
        
        $permission = Permission::create([
            'name' => $request-> input('name'),
            'guard_name' => $request-> input('guard_name')
        ]);
            return $this->successResponse(['data' => $permission], 201); 
    }

    public function asig_rol(Request $request){
        $permission_id = $request -> input('permission_id');
        $role_id = $request -> input('role_id');
        $role = Role::find($role_id);
        $permission = Permission::find($permission_id);
        
        $role -> givePermissionTo ($permission);
        return $this->successResponse(['data' => $permission], 201); 
    }
}
