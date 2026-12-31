<?php

namespace App\Http\Controllers;

use App\Models\Atleta;
use App\Models\Evento;
use App\Models\GaleriaFoto;

class InicioController extends Controller
{
    public function __invoke()
    {
        $podios = Atleta::select('competencias')->get()
            ->sum(fn ($a) => collect($a->competencias)->where('tipo', 'honor')->count());

        $cifras = collect([
            ['numero' => Atleta::count(), 'etiqueta' => 'Atletas'],
            ['numero' => $podios,         'etiqueta' => 'Podios'],
            ['numero' => Evento::count(), 'etiqueta' => 'Eventos'],
        ])->filter(fn ($c) => $c['numero'] > 0)->values();

        return view('inicio', [
            'cifras'  => $cifras,
            'atletas' => Atleta::where('destacado', true)->orderByDesc('puntaje')->orderBy('nombre')->limit(3)->get(),
            'eventos' => Evento::proximos()->limit(3)->get(),
            'galeria' => GaleriaFoto::orderBy('id')->get()->groupBy(fn ($f) => $f->grupo ? $f->album . '-' . $f->grupo : 'foto-' . $f->id)->sortByDesc(fn ($g) => $g->count())->take(4)->map(fn ($g) => $g->sortBy('grupo_orden')->values())->values(),
        ]);
    }
}
