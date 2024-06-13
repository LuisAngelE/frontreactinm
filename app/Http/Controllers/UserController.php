<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código, 
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends BaseController
{
    /*Este método devuelve una lista de usuarios con sus roles asociados.*/
    public function index()
    {
        $users = User::with('imageProfile', 'userInm')->get();

        foreach ($users as $user) {
            if ($user->imageProfile && $user->imageProfile->url) {
                $user->image = 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url;
            } else {
                $user->image = 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';
            }
            // Opcional: Para evitar que la relación cargada (imageProfile) esté en la respuesta, puedes hacer:
            $user->unsetRelation('imageProfile');
        }

        return $this->successResponse(['data' => $users], 201);
    }

    public function getUsersByType($type)
    {
        $users = User::with('imageProfile', 'userInm')->where('type_user', $type)->get();

        foreach ($users as $user) {
            if ($user->imageProfile && $user->imageProfile->url) {
                $user->image = 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url;
            } else {
                $user->image = 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';
            }
            // Opcional: Para evitar que la relación cargada (imageProfile) esté en la respuesta, puedes hacer:
            $user->unsetRelation('imageProfile');
        }

        return $this->successResponse(['data' => $users], 201);
    }


    /*Se crea un nuevo usuario en la base de datos utilizando el método create del modelo User */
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

    /*Este código corresponde a una función para eliminar un usuario de la base de datos.*/
    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $users->delete();
        return $this->successResponse(['message' => 'El usuario se ha eliminado exitosamente'], 200);
    }

    /*Este código actualiza la información de un usuario*/
    public function updateTypeUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'last_name' => 'required',
            'type_user' => 'required',
            'phone_number' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->input('name');
        $user->last_name = $request->input('last_name');
        $user->phone_number = $request->input('phone_number');
        $user->email = $request->input('email');
        $user->type_user = $request->input('type_user');
        $user->save();

        return $this->successResponse(['data' => $user, "message" => 'El usuario se ha modificado exitosamente'], 200);
    }

    /*Este código muestra la información de un usuario*/
    public function show($id)
    {
        $users = User::select(['id', 'name', 'email'])->findOrFail($id);
        return $this->successResponse(['data' => $users]);
    }

    /*Este código devuelve el recuento del número total de usuarios.*/
    public function countUser()
    {
        $count = User::count();
        return $this->successResponse(['count' => $count]);
    }

    /*Este código devuelve un array asociativo que contiene los nombres y los IDs de todos los roles en la base de datos*/
    public function roles()
    {
        $roles = Role::all('id', 'name');
        return $this->successResponse(['data' => $roles], 200);
    }
}
