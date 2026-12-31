<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubirVideos extends Command
{
    protected $signature = 'videos:subir';
    protected $description = 'Sube a R2 los videos de importar/videos/año/evento';

    public function handle(): int
    {
        $artistas = ['daniela' => 'daniela-reinoso', 'jazmin' => 'jazmin-cardozo', 'alison' => 'alisson-useche', 'alisson' => 'alisson-useche', 'andrea' => 'andrea-martinez'];
        $disco = Storage::disk(config('media.disk'));
        $usados = [];

        foreach (File::allFiles(storage_path('app/importar/videos')) as $archivo) {
            if (strtolower($archivo->getExtension()) !== 'mp4') {
                continue;
            }
            $nombre = Str::slug(pathinfo($archivo->getFilename(), PATHINFO_FILENAME));
            foreach ($artistas as $clave => $slug) {
                if (str_starts_with($nombre, $clave)) {
                    $nombre = $slug . (str_contains($nombre, 'portada') ? '-1-portada' : '-2');
                    break;
                }
            }
            $carpeta = 'videos/' . str_replace('\\', '/', $archivo->getRelativePath());
            $ruta = $carpeta . '/' . Str::limit($nombre, 90, '') . '.mp4';
            while (in_array($ruta, $usados)) {
                $ruta = str_replace('.mp4', '-b.mp4', $ruta);
            }
            $usados[] = $ruta;

            $flujo = fopen($archivo->getPathname(), 'r');
            $ok = $disco->writeStream($ruta, $flujo);
            if (is_resource($flujo)) {
                fclose($flujo);
            }
            $this->line(($ok ? 'OK    ' : 'FALLÓ ') . $ruta);
        }

        return self::SUCCESS;
    }
}
