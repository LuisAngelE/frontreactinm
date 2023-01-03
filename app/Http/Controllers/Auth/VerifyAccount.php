<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Models\Codes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VerifyAccount extends BaseController
{
    public function sendCodeByEmail()
    {
        $user = \auth()->user();
        $code = $this->generateCode();
        Codes::where('email', $user->email)->delete();
        Codes::create([
            'email' => $user->email,
            'code' => $code,
        ]);
        Mail::to($user->email)->send(new \App\Mail\VerifyAccount($code));

        return $this->successResponse(['message' => 'Se ha enviado un código a su correo para verificar su cuenta']);
    }


    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|string',]);
        $user = \auth()->user();

        $passwordReset = Codes::firstWhere('code', $request->input('code'));
        if (!$passwordReset) {
            return response()->json(['message' => 'Código incorrecto. Intenta de nuevo'], 422);
        } else if ($passwordReset->created_at > now()->addMinutes(5)) {
            $passwordReset->delete();
            return response()->json(['message' => 'El codigo ha expirado. Intente enviar uno nuevo'], 422);
        }

        $user->email_verified_at = now();
        $user->save();
        return response()->json(['message' => 'Código Valido'], 200);


    }
    public function generateCode()
    {
        return rand(1231,7879);

    }
}
