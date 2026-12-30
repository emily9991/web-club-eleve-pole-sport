<?php

namespace App\Console\Commands;

use App\Models\Atleta;
use App\Services\ImagenWebp;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ImportarAtletas extends Command
{
    protected $signature = 'atletas:importar';
    protected $description = 'Sube las fotos a R2 y crea los perfiles reales';

    public function handle(ImagenWebp $webp): int
    {
        ini_set('memory_limit', '512M');
        Model::unguard();

        $this->importar($webp, 'jazmin-cardozo', 'jazmin_cardozo.jpeg', null, [
            'nombre' => 'Jazmín Cardozo',
            'categoria' => 'Amateur',
            'grupo_edad' => 'A2',
            'roles' => ['Atleta'],
            'descripcion' => 'Atleta de Pole Artistic en Bogotá. Bronce IPSF Amateur 2025. Empezó en 2024 y demuestra que nunca es tarde para comenzar.',
            'logro' => 'Bronce IPSF Amateur 2025',
            'anio_inicio' => 2024,
        ]);

        $this->importar($webp, 'daniela-reinoso', 'atleta-daniela-reinoso-competidora.jpeg', 'atleta-daniela-reinoso-juez-portada.jpeg', [
            'nombre' => 'Daniela Reinoso',
            'categoria' => 'Élite',
            'grupo_edad' => 'A1',
            'roles' => ['Atleta', 'Instructora', 'Jueza'],
            'descripcion' => 'Atleta, instructora y jueza de pole sport en Elevé Pole Club.',
        ]);

        return self::SUCCESS;
    }

    private function importar(ImagenWebp $webp, string $slug, string $portada, ?string $juez, array $datos): void
    {
        $carpeta = storage_path("app/importar/$slug");

        if (File::exists("$carpeta/biografia.txt")) {
            $datos['biografia'] = trim(File::get("$carpeta/biografia.txt"));
        }

        $atleta = Atleta::updateOrCreate(['slug' => $slug], $datos);
        $orden = 0;

        foreach (collect(File::files($carpeta))->sortBy->getFilename()->values() as $i => $foto) {
            if (! in_array(strtolower($foto->getExtension()), ['jpg', 'jpeg', 'png'])) {
                continue;
            }

            $ruta = $webp->guardar($foto->getPathname(), "atletas/$slug", sprintf('%s-%02d', $slug, $i + 1));

            if (! Storage::disk(config('media.disk'))->exists($ruta)) {
                throw new \RuntimeException("No se subió: $ruta");
            }

            if ($foto->getFilename() === $portada) {
                $atleta->update(['foto_portada' => $ruta]);
            } elseif ($foto->getFilename() === $juez) {
                $atleta->update(['foto_juez' => $ruta]);
            } else {
                $atleta->fotos()->updateOrCreate(['archivo' => $ruta], [
                    'descripcion' => "Foto de {$atleta->nombre}",
                    'orden' => ++$orden,
                ]);
            }

            $this->line("OK $ruta");
        }
    }
}
