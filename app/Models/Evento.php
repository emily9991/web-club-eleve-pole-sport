<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'nombre', 'slug', 'descripcion', 'convocatoria', 'categorias',
        'requisitos', 'reglamento', 'tipo', 'fecha_inicio', 'fecha_fin',
        'lugar', 'inscripciones_abiertas', 'enlace_inscripcion', 'afiche', 'publicado', 'creado_panel', 'enlace_externo', 'enlace_texto',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio'           => 'date',
            'fecha_fin'              => 'date',
            'inscripciones_abiertas' => 'boolean',
            'categorias'             => 'array',
        ];
    }

    public function puedeGestionar($u): bool
    {
        return $u && $u->admin_role && ($u->admin_role === 'super_admin' || (int) $this->creado_por === (int) $u->id);
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(GaleriaFoto::class)->orderByDesc('destacada')->orderBy('id');
    }

    public function scopeProximos(Builder $query): Builder
    {
        return $query->where('publicado', true)->whereRaw('COALESCE(fecha_fin, fecha_inicio) >= ?', [today()->toDateString()])->orderBy('fecha_inicio')->orderByDesc('id');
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
