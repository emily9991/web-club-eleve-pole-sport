<?php

namespace App\Http\Controllers;

use App\Models\GaleriaFoto;
use Illuminate\Http\Request;

class GaleriaController extends Controller
{
    private const POR_PAGINA = 12;

    private const ALBUMES = [
        "pole-urbano-2026"  => "2026 · Pole Urbano",
        "nacional-aps-2025" => "2025 · Nacional APS",
        "distrito-a-2025"   => "2025 · Festival Distrito A",
        "canal13-2024"      => "2024 · Canal 13",
    ];

    public function __invoke(Request $request)
    {
        $todos = \App\Models\Evento::where('publicado', true)->orderByDesc('fecha_inicio')->get()
            ->mapWithKeys(fn ($e) => ["evento-{$e->id}" => $e->fecha_inicio->year.' · '.$e->nombre])->all() + self::ALBUMES;
        uasort($todos, fn ($a, $b) => substr($b, 0, 4) <=> substr($a, 0, 4));

        $albumes = array_intersect_key($todos, GaleriaFoto::visibles()->pluck('album', 'album')->all());

        $categoria = $request->query('categoria');
        if (! is_string($categoria) || ! array_key_exists($categoria, $albumes)) {
            $categoria = null;
        }

        $mostrar = max((int) $request->query('mostrar', self::POR_PAGINA), self::POR_PAGINA);
        $mostrar = min($mostrar, 120);

        $grupos = GaleriaFoto::visibles()
            ->when($categoria, fn ($q) => $q->where('album', $categoria))
            ->orderByDesc('destacada')
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($f) => $f->grupo ? $f->album . '|' . $f->grupo : 'foto-' . $f->id)
            ->map(fn ($g) => $g->sortBy('grupo_orden')->values())
            ->sortBy(function ($g) use ($todos) { return array_flip(
                array_keys($todos)
            )[$g->first()->album] ?? 99; })
            ->values();

        return view('galeria', [
            'grupos'     => $grupos->take($mostrar),
            'total'      => $grupos->count(),
            'categoria'  => $categoria,
            'categorias' => $albumes,
            'siguiente'  => $mostrar + self::POR_PAGINA,
        ]);
    }
}
