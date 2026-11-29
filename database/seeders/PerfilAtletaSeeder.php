<?php

namespace Database\Seeders;

use App\Models\Atleta;
use Illuminate\Database\Seeder;

class PerfilAtletaSeeder extends Seeder
{
    public function run(): void
    {
        // Datos FICTICIOS para desarrollo. No cargar personas reales
        // hasta contar con la autorización escrita del club.
        $perfiles = [
            'valentina-gomez' => [
                'anio_inicio'    => 2016,
                'especialidades' => ['Pole sport élite', 'Fuerza dinámica', 'Transiciones'],
                'biografia'      => "Atleta de ejemplo que representa la categoría Élite Senior.\n\nSu entrenamiento combina fuerza, técnica y constancia.",
                'competencias'   => [
                    ['anio' => 2024, 'titulo' => 'Campeonato nacional de ejemplo', 'tipo' => 'honor'],
                    ['anio' => 2023, 'titulo' => 'Copa abierta de ejemplo', 'tipo' => 'honor'],
                    ['anio' => 2022, 'titulo' => 'Torneo regional de ejemplo', 'tipo' => 'competencia'],
                    ['anio' => 2016, 'titulo' => 'Ingreso al club', 'tipo' => 'hito'],
                ],
            ],
            'camila-restrepo' => [
                'anio_inicio'    => 2018,
                'especialidades' => ['Pole art', 'Flexibilidad avanzada', 'Coreografía'],
                'biografia'      => "Atleta de ejemplo de la categoría Pole Art & Coreografía.\n\nTrabaja la expresión artística y la flexibilidad en cada rutina.",
                'competencias'   => [
                    ['anio' => 2024, 'titulo' => 'Festival de pole art de ejemplo', 'tipo' => 'honor'],
                    ['anio' => 2022, 'titulo' => 'Exhibición del club de ejemplo', 'tipo' => 'competencia'],
                    ['anio' => 2018, 'titulo' => 'Ingreso al club', 'tipo' => 'hito'],
                ],
            ],
            'daniela-morales' => [
                'anio_inicio'    => 2019,
                'especialidades' => ['Fuerza estática', 'Acondicionamiento', 'Core'],
                'biografia'      => "Atleta de ejemplo de la categoría Fuerza Estática.\n\nSe enfoca en el control corporal y la resistencia.",
                'competencias'   => [
                    ['anio' => 2024, 'titulo' => 'Torneo de fuerza de ejemplo', 'tipo' => 'honor'],
                    ['anio' => 2023, 'titulo' => 'Copa del club de ejemplo', 'tipo' => 'competencia'],
                    ['anio' => 2019, 'titulo' => 'Ingreso al club', 'tipo' => 'hito'],
                ],
            ],
        ];

        foreach ($perfiles as $slug => $datos) {
            Atleta::where('slug', $slug)->first()?->update($datos);
        }
    }
}
