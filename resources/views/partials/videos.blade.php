@php
  $grupos = $mp4->groupBy(fn ($r) => preg_replace(['/^video-/', '/(?<!atleta)-2$/'], '', basename($r, '.mp4')))
    ->mapWithKeys(function ($videos, $clave) {
        $titulo = str_contains($clave, 'show') ? 'Show de cadenas'
            : (str_contains($clave, 'telas') ? 'Telas acrobáticas' : \Illuminate\Support\Str::headline($clave));
        if (preg_match('/atleta-?(\d+)/', $clave, $n)) {
            $titulo .= ' · Atleta ' . $n[1];
        }
        return [$titulo => $videos];
    })->sortKeys(SORT_NATURAL);
@endphp
<h2>Videos</h2>
<div class="videos">
  @foreach ($grupos as $titulo => $videos)
    <button type="button" class="videos__tarjeta" aria-haspopup="dialog"
            onclick="document.getElementById('videos-{{ $loop->index }}').showModal()">
      <video src="{{ \App\Support\Media::url($videos->first()) }}#t=1" muted playsinline preload="metadata" tabindex="-1" aria-hidden="true"></video>
      <strong>{{ $titulo }}</strong>
      <span>▶ {{ $videos->count() }} {{ $videos->count() === 1 ? 'video' : 'videos' }}</span>
    </button>
    <dialog class="artista__tarjeta" id="videos-{{ $loop->index }}" aria-label="{{ $titulo }}"
            onclose="this.querySelectorAll('video').forEach(x => x.pause())">
      <form method="dialog"><button class="artista__cerrar" aria-label="Cerrar">✕</button></form>
      <h3>{{ $titulo }}</h3>
      @foreach ($videos as $r)
        <video src="{{ \App\Support\Media::url($r) }}" controls playsinline preload="none"></video>
      @endforeach
    </dialog>
  @endforeach
</div>
