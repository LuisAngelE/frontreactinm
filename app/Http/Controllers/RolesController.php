<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RolesController extends BaseController
{
    //Estos endpoints no estan en uso
    public function index()
    {
        $roles = Role::all();
        return $this->successResponse(['data' => $roles], 201);
    }

    public function getUsers(){
        $users = User::with('roles')->paginate(10);
        return $this->successResponse(['data' => $users], 201);


    }

    public function searchUserByName($name){
        $users = User::with('roles')->where('name', 'like', '%'.$name.'%')->paginate(10);
        return $this->successResponse(['data' => $users], 201);

    }
}
