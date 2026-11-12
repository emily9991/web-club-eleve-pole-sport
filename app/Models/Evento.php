<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    public function scopeProximos(Builder $query): Builder
    {
        return $query->whereDate('fecha_inicio', '>=', today())->orderBy('fecha_inicio');
    }

    /** "15 - 17 mayo, 2027", "28 jun - 2 jul, 2027" o "12 agosto, 2027" */
    protected function fechaTexto(): Attribute
    {
        return Attribute::get(function () {
            $inicio = $this->fecha_inicio->copy()->locale('es');
            $fin = $this->fecha_fin?->copy()->locale('es');

            if (! $fin || $fin->isSameDay($inicio)) {
                return $inicio->translatedFormat('j F, Y');
            }
            if ($inicio->isSameMonth($fin)) {
                return $inicio->day . ' - ' . $fin->translatedFormat('j F, Y');
            }
            return $inicio->translatedFormat('j M') . ' - ' . $fin->translatedFormat('j M, Y');
        });
    }
}
