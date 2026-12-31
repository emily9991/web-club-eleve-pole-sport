<?php

namespace App\Console\Commands;

use App\Models\GaleriaFoto;
use App\Services\ImagenWebp;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImportarGaleria extends Command
{
    protected $signature = 'galeria:importar';
    protected $description = 'Sube las fotos de storage/app/importar a la galería';

    private const ALBUMES = [
        'canal 13'    => ['canal13-2024', 'Entrevista en Canal 13, 2024'],
        'IDRD'        => ['distrito-a-2025', 'Festival Distrito A 2025'],
        'APS'         => ['nacional-aps-2025', 'Primer Nacional APS World League 2025'],
        'Pole-urbano' => ['pole-urbano-2026', 'Pole Urbano 2026'],
    ];

    public function handle(ImagenWebp $webp): int
    {
        foreach (File::directories(storage_path('app/importar')) as $carpeta) {
            $clave = collect(array_keys(self::ALBUMES))->first(fn ($k) => str_contains(basename($carpeta), $k));
            if (! $clave) {
                $this->warn('Carpeta sin álbum: ' . basename($carpeta));
                continue;
            }
            [$album, $titulo] = self::ALBUMES[$clave];

            $fotos = collect(File::files($carpeta))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png']))
                ->sortBy(fn ($f) => $f->getFilename())
                ->values();

            foreach ($fotos as $i => $foto) {
                $nombre = Str::lower($foto->getFilename());
                [$categoria, $tipo] = match (true) {
                    in_array($clave, ['canal 13', 'Pole-urbano']) => ['comunidad', 'Comunidad'],
                    str_contains($nombre, 'stuff')      => ['backstage', 'Equipo de staff'],
                    str_contains($nombre, 'tallerista') => ['masterclasses', 'Tallerista'],
                    str_contains($nombre, 'telas')      => ['competencias', 'Telas acrobáticas'],
                    str_contains($nombre, 'show')       => ['competencias', 'Show aéreo'],
                    default                             => ['competencias', 'Momento'],
                };

                $ruta = $webp->guardar($foto->getPathname(), "galeria/$album", sprintf('%s-%02d', $album, $i + 1));

                GaleriaFoto::updateOrCreate(
                    ['archivo' => $ruta],
                    ['descripcion' => "$tipo: $titulo", 'categoria' => $categoria, 'album' => $album],
                );
                $this->line($ruta);
            }
        }

        $this->info('Fotos en la galería: ' . GaleriaFoto::count());

        return self::SUCCESS;
    }
}
