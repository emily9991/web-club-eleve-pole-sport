<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sedes = array_keys(config('club.sedes', []));

        return [
            'nombre'         => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', 'max:150'],
            'telefono'       => ['nullable', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'tipo_consulta'  => ['required', Rule::in(array_keys(config('club.tipos_consulta')))],
            'sede'           => $sedes ? ['nullable', Rule::in($sedes)] : ['prohibited'],
            'asunto'         => ['nullable', 'string', 'max:150'],
            'mensaje'        => ['required', 'string', 'min:10', 'max:2000'],
            'consentimiento' => ['accepted'],
            'acepta_avisos'  => ['nullable', 'boolean'],
            'sitio_web'      => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'         => 'Escribe tu nombre.',
            'nombre.max'              => 'El nombre no puede superar los 100 caracteres.',
            'email.required'          => 'Escribe tu correo electrónico.',
            'email.email'             => 'El correo electrónico no es válido.',
            'email.max'               => 'El correo electrónico no es válido.',
            'telefono.regex'          => 'El teléfono no es válido. Usa solo números, espacios y el signo +.',
            'tipo_consulta.required'  => 'Elige el tipo de consulta.',
            'tipo_consulta.in'        => 'El tipo de consulta no es válido.',
            'sede.in'                 => 'La sede elegida no es válida.',
            'sede.prohibited'         => 'La sede elegida no es válida.',
            'asunto.max'              => 'El asunto no puede superar los 150 caracteres.',
            'mensaje.required'        => 'Escribe tu mensaje.',
            'mensaje.min'             => 'El mensaje es muy corto (mínimo 10 caracteres).',
            'mensaje.max'             => 'El mensaje no puede superar los 2000 caracteres.',
            'consentimiento.accepted' => 'Debes aceptar el tratamiento de tus datos personales para enviar el mensaje.',
        ];
    }
}
