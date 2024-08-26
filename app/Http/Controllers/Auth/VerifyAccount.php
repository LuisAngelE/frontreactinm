<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Models\Codes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VerifyAccount extends BaseController
{
    /*envía un código de verificación a través de correo electrónico para verificar la cuenta de usuario.*/
    public function sendCodeByEmail()
    {
        $user = \auth()->user();
        $code = $this->generateCode();
        $url = 'https://admin.yocomparto.com.mx/verificar-cuenta';
        Codes::where('email', $user->email)->delete();
        Codes::create([
            'email' => $user->email,
            'code' => $code,
        ]);

        Mail::to($user->email)->send(new \App\Mail\VerifyAccount($code, $url));
        return $this->successResponse(['message' => 'Se ha enviado un código a su correo para verificar su cuenta']);
    }

    /*contiene un código de verificación y comprueba si el código es válido.*/
    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|string',]);
        $user = \auth()->user();

        $passwordReset = Codes::firstWhere('code', $request->input('code'));
        if (!$passwordReset) {
            return response()->json(['message' => 'Código incorrecto. Intenta de nuevo'], 422);
        } else if ($passwordReset->created_at > now()->addMinutes(30)) {
            $passwordReset->delete();
            return response()->json(['message' => 'El codigo ha expirado. Intente enviar uno nuevo'], 422);
        }

        $user->email_verified_at = now();
        $user->save();
        return response()->json(['message' => 'Código Valido'], 200);
    }

    /*Este código define una función `generateCode` que devuelve un número entero aleatorio entre 1231 y 7879.*/
    public function generateCode()
    {
        return rand(1231, 7879);
    }
}
