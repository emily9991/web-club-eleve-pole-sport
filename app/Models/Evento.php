<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'nombre', 'descripcion', 'tipo', 'fecha_inicio', 'fecha_fin',
        'lugar', 'inscripciones_abiertas',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio'           => 'date',
            'fecha_fin'              => 'date',
            'inscripciones_abiertas' => 'boolean',
        ];
    }
}
