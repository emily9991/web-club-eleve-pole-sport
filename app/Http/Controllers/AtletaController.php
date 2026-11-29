<?php

namespace App\Http\Controllers;

use App\Models\Atleta;

class AtletaController extends Controller
{
    public function index()
    {
        return view('atletas', [
            'atletas' => Atleta::orderByDesc('puntaje')->orderBy('nombre')->get(),
        ]);
    }

    public function show(Atleta $atleta)
    {
        $atleta->load(['fotos' => fn ($q) => $q->orderBy('orden')]);

        return view('perfil-atleta', ['atleta' => $atleta]);
    }
}
