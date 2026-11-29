<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Atleta extends Model
{
    protected $table = 'atletas';

    protected $fillable = [
        'nombre', 'slug', 'categoria', 'estado', 'descripcion', 'logro',
        'biografia', 'foto_portada', 'destacado', 'puntaje', 'posicion', 'cita', 'medalla',
        'competencias', 'videos', 'redes',
    ];

    protected function casts(): array
    {
        return [
            'destacado'    => 'boolean',
            'competencias' => 'array',
            'videos'       => 'array',
            'redes'        => 'array',
        ];
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(AtletaFoto::class)->orderBy('orden');
    }
}
