<?php

namespace App\Http\Controllers;

use App\Models\GaleriaFoto;
use Illuminate\Http\Request;

class GaleriaController extends Controller
{
    private const POR_PAGINA = 12;

    private const ALBUMES = [
        "pole-urbano-2026"  => "2026 · Pole Urbano",
        "distrito-a-2025"   => "2025 · Festival Distrito A",
        "nacional-aps-2025" => "2025 · Nacional APS",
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

        $consulta = GaleriaFoto::query()
            ->when($categoria, fn ($q) => $q->where('album', $categoria))
            ->orderByDesc('destacada')
            ->orderBy('id');

        $total = (clone $consulta)->count();
        $fotos = $consulta->take($mostrar)->get();

        return view('galeria', [
            'fotos'      => $fotos,
            'total'      => $total,
            'categoria'  => $categoria,
            'categorias' => $albumes,
            'siguiente'  => $mostrar + self::POR_PAGINA,
        ]);
    }
}
