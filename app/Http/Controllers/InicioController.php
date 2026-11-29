<?php

namespace App\Http\Controllers;

use App\Models\Atleta;
use App\Models\Evento;
use App\Models\GaleriaFoto;

class InicioController extends Controller
{
    public function __invoke()
    {
        return view('inicio', [
            'atletas' => Atleta::where('destacado', true)->orderByDesc('puntaje')->orderBy('nombre')->limit(3)->get(),
            'eventos' => Evento::proximos()->limit(3)->get(),
            'galeria' => GaleriaFoto::latest()->limit(6)->get(),
        ]);
    }
}
