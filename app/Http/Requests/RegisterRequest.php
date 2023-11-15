<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:50',
            'email' => 'required|unique:users|string|email|max:255',
            'password' => 'required|confirmed|string|min:8',
            'type_user' => 'nullable|integer|required',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'El  :attribute es requerido.',
            'unique' => 'El :attribute ya está en uso.',
            'confirmed' => 'Las contraseñas no coinciden.',

        ];
    }

    public function attributes()
    {
        return [
            'email' => 'correo electronico',
            'password' => 'contraseña',
            'phone_number' => 'Telefono',
            'name' => 'Nombre',
            'last_name' => 'Apellido',
            'type_user' => 'Tipo de persona'
        ];
    }
}
