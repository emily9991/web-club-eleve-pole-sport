<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GaleriaFoto extends Model
{
    protected $table = 'galeria_fotos';

    public const CATEGORIAS = [
        'competencias'  => 'Competencias',
        'entrenamientos' => 'Entrenamientos',
        'backstage'     => 'Backstage',
        'masterclasses' => 'Masterclasses',
        'comunidad'     => 'Comunidad',
    ];

    protected $fillable = ['archivo', 'descripcion', 'categoria', 'destacada', 'evento_id', 'album'];

    protected function casts(): array
    {
        return ['destacada' => 'boolean'];
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }
}
