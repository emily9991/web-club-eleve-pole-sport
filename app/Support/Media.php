<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    public static function url(?string $ruta): ?string
    {
        if (! $ruta) {
            return null;
        }

        // Archivos locales: en public/ o en public/storage/
        foreach ([$ruta, "storage/$ruta"] as $local) {
            if (file_exists(public_path($local))) {
                return asset($local);
            }
        }

        // El resto está en R2: enlace firmado por una hora
        return Storage::disk(config('media.disk'))->temporaryUrl($ruta, now()->addHour());
    }
}
