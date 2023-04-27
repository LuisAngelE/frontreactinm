<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Requests\RegisterRequest;
use App\Http\Controllers\Auth\VerifyAccount;
use Illuminate\Support\Facades\Validator;

use App\Models\Codes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class   AuthController extends BaseController
{

    public array $registerRules;
    public array $loginRules;
    public array $ruleMessages;

    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['login', 'register']);
    }

    public function register(RegisterRequest $request)
    {


        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),

        ]);
        //$user
        $token = $user->createToken('auth_token')->plainTextToken;
//        $this->sendCodeByEmail();
        if($request->role_id){
            $user->email_verified_at = now();
            $user->save();
        }
        $user->hasVerifiedEmail = false;
        $user->roles()->attach($request->role_id ?? 3);

        return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user,]);

    }

    public function login(Request $request)
    {

        $request->validate(
            ['email' => 'required|string|email|max:255', 'password' => 'required|string',]);
        if (!Auth::attempt($request->only('email', 'password')))
            return $this->errorResponse('Credenciales incorrectas. Intenta nuevamente.', 401);


        $user = User::with('imageProfile')->with('roles.permissions:id,name')->where('email', $request->input('email'))->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        if ($user->email_verified_at === NULL)
            $user->hasVerifiedEmail = false;
        else
            $user->hasVerifiedEmail = true;


        if ($user->imageProfile)
           $user->image  = $this->getS3URL($user->imageProfile->url, 'images');
        else
            $user->image  = 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2c/Default_pfp.svg/1200px-Default_pfp.svg.png';

        return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user,]);

    }

    public function logout()
    {
        auth()->user()->tokens()->delete();
        return $this->successResponse(['message' => 'Su sesión ha sido cerrada']);
    }

    public function me()

    {
        $user = auth()->user();

        if ($user->email_verified_at === NULL)
            $user->hasVerifiedEmail = false;
        else
            $user->hasVerifiedEmail = true;

        if ($user->imageProfile)
            $user->image = $this->getS3URL($user->imageProfile->url, 'images');
        else
            $user->image = 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2c/Default_pfp.svg/1200px-Default_pfp.svg.png';


        return $this->successResponse(['data' => $user]);
    }

    public function updateProfileImage(Request $request)
    {

        $this->validate($request, [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        $user = \auth()->user();
        if ($request->hasFile('image')) {
            $image = file_get_contents($request->file('image')->path());
            $base64Image = base64_encode($image);
            $url = $this->saveImages($base64Image, "profile", $user->id);
            $user->imageProfile()->updateOrCreate([
                "url" => $url,
            ]);
//            $this->inValidateCloudFront($url);
            $user->save();
//            $user->image->url = $this->getS3URL('profiles', $user->id);
            return $this->successResponse(['data' => $user]);
        }


        return $this->successResponse(['message' => 'Su Perfil se ha actualizado Correctamente',  200]);
    }


//    public function verifyPassword(Request $request)
//    {
//        $user = Auth::user();
//
//
//        $validator = Validator::make($request->all(), ['old_password' => 'required|min:8', 'password_confirmation' => 'required|min:8|same:password', 'password' => 'required|string|min:8']);
//        if ($validator->fails()) return $this->errorResponse($validator->errors()->all(), 400); else if (!Hash::check($request->old_password, $user->password)) return $this->errorResponse('Contraseña incorrecta', 401); else if ($request->password != $request->password_confirmation) return $this->errorResponse('Contraseña no igual', 401); else if ($request->password == $request->old_password) return $this->errorResponse('Contraseña no puede ser igual a la anterior', 401); else {
//
//            $user->password = Hash::make($request['password']);
//            $user->save();
//            return $this->successResponse(['message' => 'Se ha asignado la contraseña correctamente']);
//        }
//
//
//    }

    public function resetPassword(Request $request){
        $user = Auth::user();
        $validator = Validator::make($request->only(['old_password', 'password', 'password_confirmation']),[
            'old_password' => 'required|string',
            'password' => 'required|string|min:8|',
            'password_confirmation' => 'required|string|min:8|'
        ],[
            'old_password' => 'se requiere contraseña actual',
            'password' => 'se requiere nueva contrseña',
            'password_confirmation' => 'se requiere confirmar la contraseña'
        ]);

        if ($validator->fails())
            return $this->errorResponse($validator->errors()->all(), 400);
        if ($request->password != $request->password_confirmation)
            return $this->errorResponse('Las contraseñas no coinciden', 400);

        $user->update([
            'old_password' => Hash::make($request->old_password),
            'password' => Hash::make($request->password),
            'password_confirmation' => Hash::make($request->password_confirmation),
        ]);
        return response(['message' => 'La contraseña ha sido cambiada correctamente'], 200);
    }

    public function updateProfile(Request $request){
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id
    ]);

    $user->name = $request->input('name');
    $user->email = $request->input('email');
    // $user->password = bcrypt($request->input('password'));
    $user->save();

    return $this->successResponse(['data' => $user]);
    }

}
