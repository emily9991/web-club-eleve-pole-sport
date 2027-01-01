<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SubirArchivoTarjeta
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->hasFile('archivo')) {
            abort_unless(Gate::allows('admin.tarjetas.gestionar'), 403);
            $request->validate(['archivo' => 'file|mimes:jpg,jpeg,png,webp,gif,mp4,webm,pdf,docx,xlsx,pptx|max:51200']);
            $ruta = $request->file('archivo')->store('tarjetas', 'public');
            $request->merge(['imagen_url' => '/storage/'.$ruta]);
        }

        return $next($request);
    }
}
