<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Requests\RegisterRequest;
use App\Http\Controllers\Auth\VerifyAccount;    ;
use App\Models\Codes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class AuthController extends BaseController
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


        $user = User::create(['name' => $request->input('name'), 'email' => $request->input('email'), 'password' => Hash::make($request->input('password'))]);
        $token = $user->createToken('auth_token')->plainTextToken;
//        $this->sendCodeByEmail();
        $user->hasVerifiedEmail = false;

        return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user,]);

    }

    public function login(Request $request)
    {

        $request->validate(
            ['email' => 'required|string|email|max:255', 'password' => 'required|string',]);
        if (!Auth::attempt($request->only('email', 'password')))
            return $this->errorResponse('Credenciales incorrectas. Intenta nuevamente.', 401);


        $user = User::where('email', $request->input('email'))->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        if ($user->email_verified_at === NULL)
            $user->hasVerifiedEmail = false;
        else
            $user->hasVerifiedEmail = true;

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
        return $this->successResponse(['data' => $user]);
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


}
