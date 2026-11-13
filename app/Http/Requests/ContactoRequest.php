<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'   => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150'],
            'telefono' => ['nullable', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'mensaje'  => ['required', 'string', 'min:10', 'max:2000'],
            'sitio_web' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'   => 'Escribe tu nombre.',
            'nombre.max'        => 'El nombre no puede superar los 100 caracteres.',
            'email.required'    => 'Escribe tu correo electrónico.',
            'email.email'       => 'El correo electrónico no es válido.',
            'email.max'         => 'El correo electrónico no es válido.',
            'telefono.regex'    => 'El teléfono no es válido. Usa solo números, espacios y el signo +.',
            'mensaje.required'  => 'Escribe tu mensaje.',
            'mensaje.min'       => 'El mensaje es muy corto (mínimo 10 caracteres).',
            'mensaje.max'       => 'El mensaje no puede superar los 2000 caracteres.',
        ];
    }
}
