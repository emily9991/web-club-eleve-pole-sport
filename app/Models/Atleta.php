<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Atleta extends Model
{
    protected $table = 'atletas';

    protected $fillable = [
        'nombre', 'slug', 'categoria', 'estado', 'descripcion', 'logro',
        'biografia', 'foto_portada', 'destacado', 'puntaje', 'posicion',
        'cita', 'medalla', 'especialidades', 'anio_inicio',
        'competencias', 'videos', 'redes', 'roles', 'foto_juez',
    ];

    protected function casts(): array
    {
        return [
            'destacado'      => 'boolean',
            'especialidades' => 'array',
            'roles'          => 'array',
            'competencias'   => 'array',
            'videos'         => 'array',
            'redes'          => 'array',
        ];
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(AtletaFoto::class)->orderBy('orden');
    }

    // Años de experiencia calculados desde el año de inicio (null si no hay dato).
    public function getAniosExperienciaAttribute(): ?int
    {
        return $this->anio_inicio ? max(0, now()->year - $this->anio_inicio) : null;
    }
}
