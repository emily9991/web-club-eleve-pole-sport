<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contactos';

    protected $fillable = [
        'nombre', 'email', 'telefono', 'tipo_consulta', 'sede',
        'asunto', 'mensaje', 'consentimiento', 'enviado_correo', 'acepta_avisos',
    ];

    protected function casts(): array
    {
        return [
            'consentimiento' => 'boolean',
            'acepta_avisos' => 'boolean',
            'enviado_correo' => 'boolean',
        ];
    }
}
