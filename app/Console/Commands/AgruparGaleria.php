<?php

namespace App\Console\Commands;

use App\Models\GaleriaFoto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AgruparGaleria extends Command
{
    protected $signature = 'galeria:agrupar';
    protected $description = 'Agrupa las fotos según el nombre del archivo original';

    public function handle(): int
    {
        $albumes = ['canal 13' => 'canal13-2024', 'IDRD' => 'distrito-a-2025', 'APS' => 'nacional-aps-2025', 'Pole-urbano' => 'pole-urbano-2026'];
        $total = 0;

        foreach (File::directories(storage_path('app/importar')) as $dir) {
            $clave = collect(array_keys($albumes))->first(fn ($k) => str_contains(basename($dir), $k));
            if (! $clave) {
                continue;
            }
            $album = $albumes[$clave];

            // Mismo orden que usó la importación
            $grupos = collect(File::files($dir))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png']))
                ->sortBy(fn ($f) => $f->getFilename())
                ->values()
                ->map(fn ($f, $i) => [
                    'ruta' => sprintf('galeria/%s/%s-%02d.webp', $album, $album, $i + 1),
                    'nombre' => $f->getFilename(),
                ])
                ->groupBy(function ($x) {
                    $n = Str::lower(Str::ascii(pathinfo($x['nombre'], PATHINFO_FILENAME)));
                    $n = preg_replace('/\(\d+\)|portada|porada/', '', $n);

                    return preg_replace('/[^a-z0-9]/', '', $n);
                });

            foreach ($grupos as $grupo => $items) {
                $items = $items->sortBy(
                    fn ($x) => (preg_match('/portada|porada/i', $x['nombre']) ? '0' : '1') . $x['nombre'],
                    SORT_NATURAL
                )->values();

                foreach ($items as $n => $x) {
                    $total += GaleriaFoto::where('archivo', $x['ruta'])->update(['grupo' => $grupo, 'grupo_orden' => $n]);
                }
                $this->line($items->count() . ' · ' . $items[0]['nombre']);
            }
        }

        $this->info("Fotos agrupadas: $total");

        return self::SUCCESS;
    }
}
