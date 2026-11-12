<?php

namespace App\Http\Controllers;

use App\Models\Atleta;

class AtletaController extends Controller
{
    public function index()
    {
        return view('atletas', [
            'atletas' => Atleta::orderBy('nombre')->get(),
        ]);
    }
}
