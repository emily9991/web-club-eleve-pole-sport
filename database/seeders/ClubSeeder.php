<?php

namespace Database\Seeders;

use App\Models\Atleta;
use App\Models\Evento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        // Datos FICTICIOS para desarrollo. No cargar personas reales
        // hasta contar con la autorización escrita del club.
        $atletas = [
            ['Valentina Gómez', 'elite', 'Pole Sport Élite - Campeona Nal.', 'Medalla de Oro Nal. 2024', true],
            ['Camila Restrepo', 'elite', 'Pole Art & Flexibilidad Avanzada', 'Master Flexibilidad e Inversiones', true],
            ['Daniela Morales', 'instructores', 'Pole Fitness & Acondicionamiento', 'Fuerza Calisténica & Core', true],
        ];

        foreach ($atletas as [$nombre, $categoria, $descripcion, $logro, $destacado]) {
            Atleta::updateOrCreate(
                ['slug' => Str::slug($nombre)],
                [
                    'nombre'       => $nombre,
                    'categoria'    => $categoria,
                    'descripcion'  => $descripcion,
                    'logro'        => $logro,
                    'destacado'    => $destacado,
                    'competencias' => [
                        ['nombre' => 'Torneo de ejemplo', 'anio' => 2025, 'puesto' => 1],
                    ],
                    'redes'        => ['instagram' => null],
                ]
            );
        }

        Atleta::where("slug", "valentina-gomez")->update(["puntaje" => 980, "posicion" => 1]);
        Atleta::where("slug", "camila-restrepo")->update(["puntaje" => 940, "posicion" => 2]);
        Atleta::where("slug", "daniela-morales")->update(["puntaje" => 890, "posicion" => 3]);

        $eventos = [
            ['Campeonato Nacional Pole Sport', 'Categorías Profesional, Élite y Amateur.', 'Nacional', 60, 62, 'Medellín, Antioquia'],
            ['Workshop Internacional: Dynamic Tricks', 'Transiciones de poder y caídas seguras.', 'Masterclass', 100, null, 'Bogotá D.C.'],
            ['Copa Elevé: Flexibilidad & Fuerza', 'Exhibición abierta y división juvenil.', 'Torneo Abierto', 150, null, 'Cali, Valle'],
        ];

        foreach ($eventos as [$nombre, $descripcion, $tipo, $dias, $diasFin, $lugar]) {
            Evento::updateOrCreate(
                ['nombre' => $nombre],
                [
                    'descripcion'            => $descripcion,
                    'tipo'                   => $tipo,
                    'fecha_inicio'           => now()->addDays($dias)->toDateString(),
                    'fecha_fin'              => $diasFin ? now()->addDays($diasFin)->toDateString() : null,
                    'lugar'                  => $lugar,
                    'inscripciones_abiertas' => true,
                ]
            );
        }
    }
}
