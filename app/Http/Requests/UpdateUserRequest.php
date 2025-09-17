<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array {
        $id = $this->route('usuario')?->id ?? $this->route('user')?->id ?? null;
        return [
            'rut'      => 'required|string|max:12',
            'nombre'   => 'required|string|max:120',
            'apellido' => 'required|string|max:120',
            'email'    => ['required','string','lowercase','email','max:255',"unique:users,email,{$id}",'regex:/@ventasfix\.cl$/i'],
            'password' => 'nullable|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'rut.required'      => 'El RUT es obligatorio.',
            'rut.unique'        => 'El RUT ya está registrado.',
            'nombre.required'   => 'El nombre es obligatorio.',
            'apellido.required' => 'El apellido es obligatorio.',
            'name.required'     => 'El nombre de usuario (name) es obligatorio.',
            'name.unique'       => 'Ese nombre de usuario ya existe.',
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'El correo no tiene un formato válido.',
            'email.unique'      => 'El correo ya está registrado.',
            'password.confirmed'=> 'La confirmación de contraseña no coincide.',
            'password.min'      => 'La contraseña debe tener al menos :min caracteres.',
        ];
    }
}
