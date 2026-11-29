<?php

namespace Database\Seeders;

use App\Models\Evento;
use Illuminate\Database\Seeder;

class InterclubesSeeder extends Seeder
{
    public function run(): void
    {
        // Solo datos confirmados: nombre, fecha e inscripciones abiertas.
        // Todo lo demás está por confirmar con el club.
        Evento::updateOrCreate(
            ['slug' => 'interclubes-2027'],
            [
                'nombre'                 => 'Interclubes 2027',
                'descripcion'            => 'Certamen entre clubes de pole sport. Detalles por confirmar con el club.',
                'tipo'                   => 'Competencia',
                'fecha_inicio'           => '2027-05-15',
                'fecha_fin'              => null,
                'lugar'                  => 'Por confirmar',
                'inscripciones_abiertas' => true,
                'convocatoria'           => null,
                'categorias'             => null,
                'requisitos'             => null,
                'reglamento'             => null,
                'enlace_inscripcion'     => null,
            ]
        );
    }
}
