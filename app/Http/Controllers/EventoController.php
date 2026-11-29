<?php

namespace App\Http\Controllers;

use App\Models\Evento;

class EventoController extends Controller
{
    public function __invoke()
    {
        return view('eventos', [
            'eventos' => Evento::proximos()->get(),
        ]);
    }

    public function show(Evento $evento)
    {
        $evento->load('fotos');

        return view('evento', ['evento' => $evento]);
    }
}
