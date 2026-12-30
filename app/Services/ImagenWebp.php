<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class ImagenWebp
{
    /**
     * Convierte un JPG o PNG a WebP, lo reduce si es muy ancho
     * y lo guarda en el disco de medios. Devuelve la ruta guardada.
     */
    public function guardar(UploadedFile|string $origen, string $carpeta, ?string $nombre = null): string
    {
        $ruta = $origen instanceof UploadedFile ? $origen->getRealPath() : $origen;

        $imagen = Image::decode($ruta)
            ->orient()
            ->scaleDown(width: config('media.ancho_max'));

        $webp = $imagen->encodeUsingFormat(Format::WEBP, quality: config('media.calidad'));

        $nombre = Str::slug($nombre ?: pathinfo($ruta, PATHINFO_FILENAME));
        $destino = trim($carpeta, '/') . '/' . $nombre . '.webp';

        Storage::disk(config('media.disk'))->put($destino, $webp->toString());

        return $destino;
    }
}
