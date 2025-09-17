<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }
    
    public function rules(): array 
    {
        return [
        'rut_empresa'   => [
            'required','string','max:50',
            Rule::unique('clients','rut_empresa')->ignore($this->route('cliente'))
            ],
            'razon_social'  => 'required|string|max:255',
            'rubro'         => 'required|string|max:255',
            'telefono'      => 'nullable|string|max:50',
            'direccion'     => 'nullable|string|max:255',
            'contacto_nombre' => 'nullable|string|max:255',
            'contacto_email'  => 'nullable|email|max:255',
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
