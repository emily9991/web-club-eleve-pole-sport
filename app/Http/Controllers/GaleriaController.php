<?php

namespace App\Http\Controllers;

use App\Models\GaleriaFoto;
use Illuminate\Http\Request;

class GaleriaController extends Controller
{
    private const POR_PAGINA = 12;

    public function __invoke(Request $request)
    {
        $categoria = $request->query('categoria');
        if (! is_string($categoria) || ! array_key_exists($categoria, GaleriaFoto::CATEGORIAS)) {
            $categoria = null;
        }

        $mostrar = max((int) $request->query('mostrar', self::POR_PAGINA), self::POR_PAGINA);
        $mostrar = min($mostrar, 120);

        $consulta = GaleriaFoto::query()
            ->when($categoria, fn ($q) => $q->where('categoria', $categoria))
            ->orderByDesc('destacada')
            ->orderBy('id');

        $total = (clone $consulta)->count();
        $fotos = $consulta->take($mostrar)->get();

        return view('galeria', [
            'fotos'      => $fotos,
            'total'      => $total,
            'categoria'  => $categoria,
            'categorias' => GaleriaFoto::CATEGORIAS,
            'siguiente'  => $mostrar + self::POR_PAGINA,
        ]);
    }
}
