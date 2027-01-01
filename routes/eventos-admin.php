<?php
use App\Models\Evento;
use App\Services\ImagenWebp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::middleware(['auth', 'can:admin.tarjetas.gestionar'])->prefix('admin/eventos')->group(function () {
    Route::post('/guardar/{id?}', function (Request $r, ImagenWebp $webp, ?int $id = null) {
        $d = $r->validate([
            'nombre' => 'required|max:150', 'descripcion' => 'required|max:255',
            'tipo' => 'required|in:Competencia,Invitación,Nacional,Mundial',
            'fecha_inicio' => 'required|date', 'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'lugar' => 'required|max:100', 'convocatoria' => 'nullable|string',
            'requisitos' => 'nullable|string', 'reglamento' => 'nullable|string',
            'enlace_inscripcion' => 'nullable|url:http,https|max:255',
            'enlace_externo' => 'nullable|url:http,https|max:255', 'enlace_texto' => 'nullable|max:60',
            'afiche' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'fotos' => 'nullable|array|max:10', 'fotos.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'required' => 'Falta el campo :attribute.',
            'url' => 'El :attribute debe empezar por https:// o quedar vacío.',
            'after_or_equal' => 'La fecha final no puede ser anterior a la de inicio.',
        ]);
        unset($d['afiche'], $d['fotos']);
        $e = $id ? Evento::findOrFail($id) : new Evento(['publicado' => false, 'creado_panel' => true]);
        abort_if($id && ! $e->puedeGestionar($r->user()), 403);
        if (! $id) { $e->creado_por = $r->user()->id; }
        $e->fill($d);
        $e->inscripciones_abiertas = $r->boolean('inscripciones_abiertas');
        $e->slug = $e->slug ?: Str::limit(Str::slug($e->nombre), 100, '').'-'.Str::lower(Str::random(5));
        if ($r->input('accion') === 'publicar') { $e->publicado = true; }
        $e->save();
        if ($r->hasFile('afiche')) {
            $e->update(['afiche' => $webp->guardar($r->file('afiche'), "eventos/{$e->id}", 'afiche-'.Str::random(6))]);
        }
        foreach ($r->file('fotos', []) as $i => $foto) {
            $e->fotos()->forceCreate([
                'evento_id' => $e->id, 'album' => "evento-{$e->id}", 'grupo' => $e->nombre, 'grupo_orden' => $i,
                'descripcion' => Str::limit($e->nombre, 140),
                'archivo' => $webp->guardar($foto, "eventos/{$e->id}", 'foto-'.Str::random(8)),
            ]);
        }
        if (! $e->afiche && ($portada = $e->fotos()->value('archivo'))) { $e->update(['afiche' => $portada]); }
        return redirect()->route('admin.panel', ['tab' => 'tarjetas', 'editar' => $e->id])->with('estado_admin', 'Evento guardado.');
    })->name('admin.eventos.guardar');

    Route::post('/previa', function (Request $r) {
        $id = $r->integer('id');
        $guardado = $id ? Evento::find($id) : null;
        abort_if($guardado && ! $guardado->puedeGestionar($r->user()), 403);
        $e = new Evento($r->only('nombre', 'descripcion', 'tipo', 'lugar', 'enlace_externo', 'enlace_texto'));
        $e->nombre = $e->nombre ?: 'Nombre del evento';
        $e->slug = 'vista-previa';
        $e->fecha_inicio = $r->date('fecha_inicio') ?? today();
        $e->fecha_fin = $r->date('fecha_fin');
        $e->inscripciones_abiertas = $r->boolean('inscripciones_abiertas');
        $e->afiche = $guardado?->afiche ?: ($r->boolean('con_afiche') ? 'pendiente' : null);
        return \Illuminate\Support\Facades\Blade::render('<x-evento-card :evento="$e" />', ['e' => $e]);
    })->name('admin.eventos.previa');

    Route::post('/publicar/{id}', function (Request $r, int $id) {
        $e = Evento::findOrFail($id);
        abort_unless($e->puedeGestionar($r->user()), 403);
        $e->update(['publicado' => ! $e->publicado]);
        return redirect()->route('admin.panel', ['tab' => 'tarjetas'])->with('estado_admin', $e->publicado ? 'Evento publicado.' : 'Evento oculto.');
    })->name('admin.eventos.publicar');

    Route::delete('/{id}', function (Request $r, int $id) {
        $e = Evento::findOrFail($id);
        abort_unless($e->puedeGestionar($r->user()), 403);
        if ($e->creado_panel) {
            $e->fotos()->delete();
            \Illuminate\Support\Facades\Storage::disk(config('media.disk'))->deleteDirectory("eventos/{$e->id}");
        }
        $e->delete();
        return redirect()->route('admin.panel', ['tab' => 'tarjetas'])->with('estado_admin', 'Evento eliminado.');
    })->name('admin.eventos.eliminar');
});
