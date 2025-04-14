<?php

namespace App\Http\Controllers;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código,
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends BaseController
{
    // Este método devuelve una lista de usuarios con sus roles asociados.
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

    // Obtiene los usuarios por tipo y les asigna una imagen de perfil (por defecto si no tienen una)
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

    // Se crea un nuevo usuario en la base de datos utilizando el método create del modelo User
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

    // Elimina un usuario y todas sus relaciones asociadas si no tiene propiedades
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'El usuario no existe'], 404);
        }

        if ($user->properties()->exists()) {
            return $this->errorResponse('No se puede eliminar el usuario porque tiene propiedades asociadas.', 400);
        }

        // Eliminar todos los reportes relacionados a las visitas del usuario
        foreach ($user->bookings as $booking) {
            $booking->reportBooking()->delete();
        }

        // Eliminar todas las visitas relacionadas
        $user->bookings()->delete();

        // Eliminar todas las consultas de asesor relacionadas
        $user->consultations()->delete();

        // Eliminar todos los asesores relacionados si es inm
        $user->userInm()->delete();

        // Eliminar el usuario
        $user->delete();

        return $this->successResponse(['message' => 'El usuario y sus relaciones se han eliminado exitosamente'], 200);
    }

    // Este código actualiza la información de un usuario y su contraseña
    public function updateTypeUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'type_user' => 'required',
            'phone_number' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Se requiere el nombre',
            'last_name.required' => 'Se requiere el apellido',
            'type_user.required' => 'Se requiere el tipo de usuario',
            'phone_number.required' => 'Se requiere el número de teléfono',
            'email.required' => 'Se requiere el correo electrónico',
            'email.email' => 'El correo electrónico debe ser válido',
            'email.unique' => 'El correo electrónico ya está en uso',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->all(), 400);
        }

        $user->name = $request->input('name');
        $user->last_name = $request->input('last_name');
        $user->phone_number = $request->input('phone_number');
        $user->email = $request->input('email');
        $user->type_user = $request->input('type_user');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return $this->successResponse(['data' => $user, 'message' => 'El usuario se ha modificado exitosamente'], 200);
    }

    // Este código muestra la información de un usuario
    public function show($id)
    {
        $users = User::select(['id', 'name', 'email'])->findOrFail($id);
        return $this->successResponse(['data' => $users]);
    }

    // Este código devuelve el recuento del número total de usuarios.
    public function countUser()
    {
        $count = User::count();
        return $this->successResponse(['count' => $count]);
    }

    // Este código devuelve un array asociativo que contiene los nombres y los IDs de todos los roles en la base de datos
    public function roles()
    {
        $roles = Role::all('id', 'name');
        return $this->successResponse(['data' => $roles], 200);
    }
}
