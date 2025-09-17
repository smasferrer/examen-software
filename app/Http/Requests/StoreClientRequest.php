<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }
    
    public function rules(): array 
    {
        return [
            'rut_empresa'    => 'required|string|max:15|unique:clients,rut_empresa',
            'rubro'          => 'required|string|max:120',
            'razon_social'   => 'required|string|max:160',
            'telefono'       => 'required|string|max:30',
            'direccion'      => 'required|string|max:200',
            'contacto_nombre'=> 'required|string|max:120',
            'contacto_email' => 'required|email|max:160',
        ];
    }

    public function messages(): array
    {
        return [
            'rut_empresa.unique' => 'El RUT ingresado ya está registrado en otro cliente.',
            'rut_empresa.required' => 'El RUT de la empresa es obligatorio.',
            'razon_social.required' => 'La razón social es obligatoria.',
            'contacto_email.email' => 'El correo del contacto no tiene un formato válido.',
        ];
    }
}
