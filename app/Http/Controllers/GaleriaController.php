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
        $albumes = array_intersect_key(self::ALBUMES, GaleriaFoto::pluck('album', 'album')->all());

        $categoria = $request->query('categoria');
        if (! is_string($categoria) || ! array_key_exists($categoria, $albumes)) {
            $categoria = null;
        }

        $mostrar = max((int) $request->query('mostrar', self::POR_PAGINA), self::POR_PAGINA);
        $mostrar = min($mostrar, 120);

        $grupos = GaleriaFoto::query()
            ->when($categoria, fn ($q) => $q->where('album', $categoria))
            ->orderByDesc('destacada')
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($f) => $f->grupo ? $f->album . '|' . $f->grupo : 'foto-' . $f->id)
            ->map(fn ($g) => $g->sortBy('grupo_orden')->values())
            ->sortBy(fn ($g) => array_flip(
                array_keys(self::ALBUMES)
            )[$g->first()->album] ?? 99)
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
