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
}
