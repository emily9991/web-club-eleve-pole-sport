<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtletaFoto extends Model
{
    protected $table = 'atleta_fotos';

    protected $fillable = ['atleta_id', 'archivo', 'descripcion', 'orden'];

    public function atleta(): BelongsTo
    {
        return $this->belongsTo(Atleta::class);
    }
}
