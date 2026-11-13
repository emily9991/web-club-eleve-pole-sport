<?php

namespace App\Http\Controllers;

use App\Models\GaleriaFoto;

class GaleriaController extends Controller
{
    public function __invoke()
    {
        return view('galeria', [
            'fotos' => GaleriaFoto::orderBy('id')->get(),
        ]);
    }
}
