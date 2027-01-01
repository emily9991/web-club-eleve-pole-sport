<?php

namespace App\View\Components;

use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;

class TarjetasSeccion extends Component
{
    public function __construct(public string $seccion) {}

    public function render()
    {
        return view('components.tarjetas-seccion', [
            'tarjetas' => DB::table('secciones_tarjetas')
                ->where('seccion', $this->seccion)
                ->where('activa', true)
                ->orderBy('orden')->orderByDesc('id')
                ->get(),
        ]);
    }
}
