<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contactos';

    protected $fillable = ['nombre', 'email', 'telefono', 'mensaje', 'enviado_correo'];

    protected function casts(): array
    {
        return ['enviado_correo' => 'boolean'];
    }
}
