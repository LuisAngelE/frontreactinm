<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Validator;
use App\Models\Property;
use App\Models\usersInm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserInmController extends BaseController
{
    /**
    * Obtiene los usuarios inmobiliarios asociados a un usuario propietario con sus imágenes de perfil.
    * - Filtra usuarios inmobiliarios por ID de usuario propietario
    * - Incluye relaciones de propietario (owner) e imagen de perfil (imageProfile)
    * - Formatea URLs completas para imágenes (S3 o placeholder)
    * - Ordena resultados por los más recientes
    * - Elimina la relación imageProfile de la respuesta final
    */
    public function index($id)
    {
        $user = Auth::user($id);
        $users = usersInm::with('owner', 'imageProfile')->where('user_id', $id)->latest();
        $users = $users->get();
        foreach ($users as $user) {
            if ($user->imageProfile && $user->imageProfile->url) {
                $user->image = 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url;
            } else {
                $user->image = 'https://www.pacifictrellisfruit.com/wp-content/uploads/2016/04/default-placeholder-300x300.png';
            }
            // Opcional: Para evitar que la relación cargada (imageProfile) esté en la respuesta, puedes hacer:
            $user->unsetRelation('imageProfile');
        }

        return $this->successResponse(['data' => $users], 200);
    }

    /**
    * Crea un nuevo usuario inmobiliario y genera un token de acceso.
    * Valida la unicidad del email, crea el usuario con los datos proporcionados,
    * genera token de autenticación y maneja la verificación de email según type_user.
    */
    public function create(RegisterRequest $request)
    {
        // Verifica si el usuario ya existe
        $existingUser = usersInm::where('email', $request->input('email'))->first();

        if ($existingUser) {
            return $this->errorResponse('El correo electrónico ya está en uso.', 409); // 409 Conflict
        }

        // Si no existe, crea el nuevo usuario
        $user = usersInm::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'last_name' => $request->input('last_name'),
            'phone_number' => $request->input('phone_number'),
            'type_user' => $request->input('type_user'),
            'user_id' => $request->input('user_id'),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        if ($request->type_user) {
            $user->email_verified_at = now();
            $user->save();
        }

        $user->hasVerifiedEmail = false;
        $copyUser = $user;
        $copyUser->image = null;

        return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user]);
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    /**
     * Actualiza los datos de un asesor inmobiliario existente.
     * Valida y actualiza la información básica (nombre, email, teléfono) y contraseña.
     * Incluye mensajes personalizados de validación en español.
     */
    public function update(Request $request, $id)
    {
        $user = usersInm::with('owner')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Se requiere el nombre',
            'last_name.required' => 'Se requiere el apellido',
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

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return $this->successResponse(['data' => $user, "message" => 'El Asesor se ha modificado exitosamente'], 200);
    }

    /**
    * Elimina un asesor inmobiliario si no tiene propiedades asociadas.
    * Verifica la existencia del asesor y que no tenga propiedades registradas
    * antes de proceder con la eliminación.
    */
    public function destroy($id)
    {
        $user = usersInm::find($id);
        if (!$user) {
            return $this->errorResponse('Asesor no encontrado', 404);
        }
        if ($user->properties()->exists()) {
            return $this->errorResponse('No se puede eliminar el asesor porque tiene propiedades asociadas.', 400);
        }
        $user->delete();
        return $this->successResponse(['message' => 'Asesor eliminado con éxito'], 200);
    }

    /**
    * Obtiene el conteo total de asesores inmobiliarios registrados.
    */
    public function countAsesores()
    {
        $count = usersInm::count();
        return $this->successResponse(['count' => $count]);
    }

    /**
    * Cuenta los asesores inmobiliarios asociados a un usuario específico.
    */
    public function countAse($user_id)
    {
        $count = usersInm::where('user_id', $user_id)->count();
        return $this->successResponse(['count' => $count]);
    }

    /**
    * Cuenta las propiedades asociadas a un usuario inmobiliario específico.
    */
    public function countPropertyInm($user_id)
    {
        $count = Property::where('user_id', $user_id)->count();

        return $this->successResponse(['count' => $count]);
    }

    /**
    * Cuenta las propiedades en renta asociadas a un usuario inmobiliario.
    * Filtra propiedades por:
    * - ID de usuario
    * - Regla de tipo "Renta"
    */
    public function countRentInm($user_id)
    {
        $propertiesForRent = Property::where('user_id', $user_id)
            ->whereHas('rules', function ($query) {
                $query->where('name', '=', 'Renta');
            })->count();

        return response()->json(['propertiesForRent' => $propertiesForRent]);
    }

    /**
    * Cuenta las propiedades en venta asociadas a un usuario inmobiliario.
    * Filtra propiedades por:
    * - ID de usuario asignado (user_id)
    * - Regla de tipo "Venta" en sus normas
    */
    public function countVentInm($user_id)
    {
        $propertiesForSale = Property::where('user_id', $user_id)
            ->whereHas('rules', function ($query) {
                $query->where('name', '=', 'Venta');
            })->count();

        return response()->json(['propertiesForSale' => $propertiesForSale]);
    }
}
