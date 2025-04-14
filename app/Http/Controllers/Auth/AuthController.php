<?php

namespace App\Http\Controllers\Auth;

/*Las sentencias *use* se utilizan para importar clases que se utilizarán en el código,
ya sea para definir nuevas clases, validar solicitudes o utilizar controladores existentes.*/

use App\Http\Controllers\BaseController;
use App\Http\Requests\RegisterRequest;
use App\Mail\account;
use App\Mail\ClientVisit;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\Contraseña;
use App\Mail\Visita;
use App\Models\Booking;
use App\Models\Property;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class   AuthController extends BaseController
{

    public array $registerRules;
    public array $loginRules;
    public array $ruleMessages;

    /**
    * Verifica que el usuario esté autenticado en la aplicación utilizando el sistema de autenticación de Sanctum.
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['registerMovil', 'store', 'login', 'register', 'forgotPassword']);
    }

    /**
    * Crea un nuevo usuario, genera un token de acceso y devuelve los datos del registro.
    * Si type_user está definido, marca el email como verificado automáticamente.
    */
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'last_name' => $request->input('last_name'),
            'phone_number' => $request->input('phone_number'),
            'type_user' => $request->input('type_user'),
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

    /**
    * Registra una reserva de propiedad. Si el usuario no existe, lo crea con contraseña aleatoria
    * y envía correos de confirmación al cliente y propietario. Devuelve un token de acceso.
    */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'phone' => 'required|string|min:10|max:15',
                'email' => 'required|email|max:255',
                'last_name' => 'required|string|max:255',
                'message' => 'required|string',
                'property_id' => 'required|integer|exists:properties,id',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            // Verificar si el usuario ya existe
            $user = User::where('email', $request->input('email'))->first();

            if (!$user) {
                // Si el usuario no existe, generamos una contraseña aleatoria y lo creamos
                $randomPassword = \Illuminate\Support\Str::random(8);

                $user = User::create([
                    'name' => $request->input('name'),
                    'phone_number' => $request->input('phone'),
                    'email' => $request->input('email'),
                    'last_name' => $request->input('last_name'),
                    'password' => Hash::make($randomPassword),
                    'type_user' => 4,
                ]);

                // Crear un token de autenticación para el nuevo usuario
                $token = $user->createToken('auth_token')->plainTextToken;

                // Verificar el email del usuario si 'type_user' está presente en la solicitud
                if ($request->has('type_user')) {
                    $user->email_verified_at = now();
                    $user->save();
                }

                // Inicializar la verificación de correo electrónico en falso
                $user->hasVerifiedEmail = false;

                $url = 'http://admin.yocomparto.com.mx/';

                // Enviar un correo electrónico al cliente de su cuenta generada
                Mail::to($request->input('email'))->send(new account($user, $randomPassword, $url));
            } else {
                // Crear un token de autenticación para el usuario existente
                $token = $user->createToken('auth_token')->plainTextToken;
            }

            // Buscar la propiedad con sus reservas
            $property = Property::with('address', 'address.state', 'address.municipality', 'bookings')->findOrFail($request->input('property_id'));

            // Crear una nueva reserva
            $book = Booking::create([
                'name' => $request->input('name'),
                'last_name' => $request->input('last_name'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'message' => $request->input('message'),
                'property_id' => $property->id,
                'user_id' => $user->id,
                'status' => Booking::PENDING,
            ]);

            $url = 'http://admin.yocomparto.com.mx/';

            $urlVisit = 'https://admin.yocomparto.com.mx/VisitAccept';

            $urlPropietario = 'https://admin.yocomparto.com.mx/VisitPending';

            $booking = $book;

            //return view('mail.ClientVisit', compact('book', 'property'));

            // Enviar un correo electrónico al cliente de la visita
            Mail::to($request->input('email'))->send(new ClientVisit($book, $property, $urlVisit));

            // Enviar un correo electrónico al propietario de la propiedad
            Mail::to($property->user->email)->send(new Visita($booking, $property, $urlPropietario));

            // Responder con éxito y el token de autenticación
            return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user], 201);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
    * Registra un usuario móvil o autentica uno existente.
    * Si es nuevo, genera contraseña aleatoria, envía email de bienvenida
    * y devuelve token de acceso con datos del usuario.
    */
    public function registerMovil(Request $request)
    {
        try {
            // Verificar si el usuario ya existe
            $user = User::where('email', $request->input('email'))->first();

            if ($user) {
                // Crear un token de autenticación para el usuario existente
                $token = $user->createToken('auth_token')->plainTextToken;

                // Obtener la URL de la imagen de perfil
                $image = $user->imageProfile && $user->imageProfile->url
                    ? 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url
                    : 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';

                // Responder con éxito y el token de autenticación
                return $this->successResponse([
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                    'data' => [
                        'user' => $user,
                        'image' => $image
                    ]
                ], 200);
            }

            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'name'  => 'required',
                'phone_number'  => 'required',
                'email'  => 'required|email|unique:users,email',
                'last_name' => 'required',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            // Si el usuario no existe, generamos una contraseña aleatoria y lo creamos
            $randomPassword = \Illuminate\Support\Str::random(8);

            $user = User::create([
                'name' => $request->input('name'),
                'phone_number' => $request->input('phone_number'),
                'email' => $request->input('email'),
                'last_name' => $request->input('last_name'),
                'password' => Hash::make($randomPassword),
                'type_user' => 4,
            ]);

            // Crear un token de autenticación para el nuevo usuario
            $token = $user->createToken('auth_token')->plainTextToken;

            // Verificar el email del usuario si 'type_user' está presente en la solicitud
            if ($request->has('type_user')) {
                $user->save();
            }

            // Obtener la URL de la imagen de perfil
            $image = $user->imageProfile && $user->imageProfile->url
                ? 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url
                : 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';


            $url = 'http://admin.yocomparto.com.mx/';

            // Enviar un correo electrónico al cliente de su cuenta generada
            Mail::to($request->input('email'))->send(new account($user, $randomPassword, $url));

            // Responder con éxito y el token de autenticación
            return $this->successResponse([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'data' => $user,
                $image,

            ], 201);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
    * Autentica un usuario (normal o usersInm), genera token de acceso
    * y devuelve datos básicos del usuario con su imagen de perfil.
    */
    public function login(Request $request)
    {
        $request->validate(
            ['email' => 'required|string|email|max:255', 'password' => 'required|string',]
        );

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
        } else {
            // Si falla, intenta autenticar usando el modelo UsersInm con el guard personalizado
            if (Auth::guard('usersInm')->attempt($request->only('email', 'password'))) {
                $user = Auth::guard('usersInm')->user();
            } else {
                // Si ambas autenticaciones fallan, retorna error
                return $this->errorResponse('Credenciales incorrectas. Intenta nuevamente.', 401);
            }
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        if ($user->email_verified_at === NULL)
            $user->hasVerifiedEmail = false;
        else
            $user->hasVerifiedEmail = true;

        if ($user->imageProfile && $user->imageProfile->url) {
            $user->image  = 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url;
        } else {

            $user->image  = 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';
        }

        $user = [
            'id' => $user->id,
            'name' => $user->name,
            'last_name' => $user->last_name,
            'type_user' => $user->type_user,
            'phone_number' => $user->phone_number,
            'email' => $user->email,
            'image' => $user->image,
        ];

        return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user,]);
    }

    /**
    * Cierra la sesión del usuario eliminando todos sus tokens de acceso.
    */
    public function logout()
    {
        auth()->user()->tokens()->delete();
        return $this->successResponse(['message' => 'Su sesión ha sido cerrada']);
    }

    /**
    * Obtiene y formatea los datos del usuario autenticado, incluyendo
    * estado de verificación de email y URL de imagen de perfil.
    */
    public function me()
    {
        $user = auth()->user();

        if ($user->email_verified_at === NULL)
            $user->hasVerifiedEmail = false;
        else
            $user->hasVerifiedEmail = true;

        if ($user->imageProfile && $user->imageProfile->url) {
            $user->image  = 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url;
        } else {
            $user->image = 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';
        }

        $user = [
            'id' => $user->id,
            'name' => $user->name,
            'last_name' => $user->last_name,
            'type_user' => $user->type_user,
            'phone_number' => $user->phone_number,
            'email' => $user->email,
            'image' => $user->image,
        ];
        return $this->successResponse(['data' => $user]);
    }

    /**
    * Actualiza la imagen de perfil del usuario autenticado.
    * Acepta imágenes en formatos JPEG, PNG, JPG o GIF (hasta 2MB).
    * Guarda la imagen en S3 y devuelve la URL actualizada.
    */
    public function updateProfileImage(Request $request)
    {
        try {
            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            // Obtener el usuario autenticado
            $user = auth()->user();

            // Verificar si se ha subido un archivo de imagen
            if ($request->hasFile('image')) {
                // Obtener el contenido de la imagen y codificarlo en base64
                $image = file_get_contents($request->file('image')->path());
                $base64Image = base64_encode($image);

                // Guardar la imagen y obtener la URL
                $url = $this->saveImages($base64Image, 'profile', "{$user->id}");

                // Actualizar o crear la relación de imagen de perfil del usuario
                $user->imageProfile()->updateOrCreate([], [
                    'url' => $url,
                ]);

                // Incluir la URL completa de la imagen en la respuesta
                $user->image = $this->getS3URL($url, 'profile');

                // Devolver la respuesta de éxito con la URL de la imagen
                return $this->successResponse(['data' => $user], 200);
            }

            // Devolver una respuesta de éxito si no se subió ninguna imagen
            return $this->successResponse(['message' => 'Su perfil se ha actualizado correctamente'], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
    * Genera la URL completa de un archivo almacenado en S3.
    * $path Ruta relativa del archivo en el bucket
    * $type Tipo de recurso (no utilizado actualmente)
    * URL completa del archivo en S3
    */
    public function getS3URL($path, $type)
    {
        // Construir la URL completa en base al path y el tipo, evitando duplicación
        return "https://mibien.s3.us-east-2.amazonaws.com/{$path}";
    }

    /**
    * Actualiza la contraseña del usuario autenticado.
    * Valida que las contraseñas coincidan y cumplan con los requisitos mínimos (8 caracteres).
    * Devuelve mensaje de éxito o errores de validación.
    */
    public function resetPassword(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->only(['password', 'password_confirmation']), [
            'password' => 'required|string|min:8|',
            'password_confirmation' => 'required|string|min:8|'
        ], [
            'password' => 'se requiere nueva contrseña',
            'password_confirmation' => 'se requiere confirmar la contraseña'
        ]);

        if ($validator->fails())
            return $this->errorResponse($validator->errors()->all(), 400);
        if ($request->password != $request->password_confirmation)
            return $this->errorResponse('Las contraseñas no coinciden', 400);

        $user->update([
            'password' => Hash::make($request->password),
            'password_confirmation' => Hash::make($request->password_confirmation),
        ]);
        return response(['message' => 'La contraseña ha sido cambiada correctamente'], 200);
    }

    /**
    * Actualiza los datos básicos del perfil del usuario autenticado.
    * Valida y actualiza: nombre, apellido, teléfono y email (verificando unicidad).
    * Devuelve los datos actualizados del usuario.
    */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255,',
            'phone_number' => 'required|string|max:255,',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->input('name');
        $user->last_name = $request->input('last_name');
        $user->phone_number = $request->input('phone_number');
        $user->email = $request->input('email');
        $user->save();


        return $this->successResponse(['data' => $user]);
    }

    /**
    * Proceso de recuperación de contraseña: genera una contraseña temporal aleatoria,
    * la envía por email al usuario y actualiza su contraseña en el sistema.
    * Valida que el email exista en la base de datos antes de proceder.
    */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->only(['email']), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->all(), 400);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return $this->errorResponse('El correo electrónico no está registrado en el sistema.', 404);
        }

        $url = 'http://admin.yocomparto.com.mx/';

        $randomPassword = Str::random(8);
        $user->password = Hash::make($randomPassword);
        $user->save();

        // Enviar correo electrónico al usuario con la contraseña generada
        Mail::to($user->email)->send(new Contraseña($randomPassword, $user, $url));

        return $this->successResponse('Se ha enviado un correo electrónico con la contraseña generada.', 200);
    }
}
