<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends BaseController
{
    public function index()
    {
        $users = User::with('roles')->get();
        return $this->successResponse(['data' => $users],201);

    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'password' => 'required|unique:users'
        ]);
        $users = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
        return $this->successResponse(['data' => $users], 201);
    }

    public function destroy($id){
        $users = User::findOrFail($id);

        $users->delete();
        return $this->successResponse(['message' => 'El usuario se ha eliminado exitosamente' ], 200);
    }

    public function update(Request $request, $id){
        // $users->validate([
        //     'name' => 'required|unique:users',
        //     'email' => 'required|unique:users',
        //     'password' => 'required|unique:users',
        // ]);
        $users = User::findOrFail($id);
        $users->name = $request->input('name');
        $users->email = $request->input('email');
        $users->password = Hash::make($request->input('password'));

        $users->save();
        return $this->successResponse(['data' => $users], 200);
    }

    public function show($id){
        $users = User::select(['id', 'name', 'email'])->findOrFail($id);
        return $this->successResponse(['data' => $users]);
    }

    public function countUser(){
        $count = User::count();
        return $this->successResponse(['count' => $count]);
    }

    public function roles(){
        $roles = Role::pluck('name','id');
        return $this->successResponse(['roles' => $roles],200);
    }
}
