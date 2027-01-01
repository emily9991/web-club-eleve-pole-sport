<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::delete('/admin/modulos', function (Request $r) {
    abort_unless($r->user()->admin_role === 'super_admin', 403);
    $base = ['camino', 'instructor', 'vault', 'agenda', 'configuracion'];
    $m = DB::table('panel_usuario_modulos')->where('clave', $r->input('clave'))->whereNotIn('clave', $base)->first();
    abort_unless($m, 404);
    if (str_starts_with($m->media_url ?? '', '/storage/modulos/')) {
        Storage::disk('public')->delete(substr($m->media_url, 9));
    }
    DB::table('panel_usuario_modulos')->where('id', $m->id)->delete();

    return redirect()->route('admin.panel', ['tab' => 'modulos'])->with('estado_admin', 'Módulo eliminado.');
})->middleware('auth')->name('admin.modulos.eliminar');
