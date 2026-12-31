@extends('layouts.app')

@section('titulo', $h['titulo'] . ' | Club Elevé')

@section('contenido')
  @php($disco = \Illuminate\Support\Facades\Storage::disk(config('media.disk')))
  @php($mp4 = collect(isset($h['carpeta']) ? $disco->files($h['carpeta']) : []))
  <section class="historia">
    <p><a href="{{ route('eventos') }}">← Volver a eventos</a></p>
    <h1>{{ $h['titulo'] }}</h1>
    @if ($h['fecha'])<p class="historia__fecha">{{ $h['fecha'] }}</p>@endif
    @isset($h['portada'])
      <img class="historia__portada" src="{{ asset($h['portada']) }}"
           alt="Foto grupal: {{ $h['titulo'] }}">
    @endisset
    @foreach ($h['parrafos'] as $p)<p>{{ $p }}</p>@endforeach

    @if ($h['artistas'])
      <h2>En escena</h2>
      <p>(Da clic en cada nombre)</p>
      @foreach ($h['artistas'] as $nombre => $videos)
        <button type="button" class="artista" aria-haspopup="dialog"
                onclick="document.getElementById('artista-{{ $loop->index }}').showModal()">{{ $nombre }}</button>
        <dialog class="artista__tarjeta" id="artista-{{ $loop->index }}" aria-label="{{ $nombre }}"
                onclose="this.querySelectorAll('video').forEach(x => x.pause()); this.querySelectorAll('iframe').forEach(f => f.src = f.src)">
          <form method="dialog"><button class="artista__cerrar" aria-label="Cerrar">✕</button></form>
          <h3>{{ $nombre }}</h3>
          @php($propios = $mp4->filter(fn ($r) => str_starts_with(basename($r), \Illuminate\Support\Str::slug($nombre) . '-')))
          @foreach ($propios as $r)
            <video src="{{ \App\Support\Media::url($r) }}" controls playsinline preload="metadata"></video>
          @endforeach
          @php($suyas = $fotos->filter(fn ($f) => str_contains($f->descripcion, $nombre)))
          @foreach ($suyas as $foto)
            <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="{{ $foto->descripcion }}" loading="lazy">
          @endforeach
          @foreach ($videos as $video)
            <iframe src="https://www.youtube-nocookie.com/embed/{{ $video }}" title="Video de {{ $nombre }}"
                    loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
          @endforeach
          @if ($suyas->isEmpty() && ! $videos && $propios->isEmpty())
            <p>Pronto subiremos sus fotos y videos.</p>
          @endif
        </dialog>
      @endforeach
    @endif

    @foreach ($h['videos'] as $video)
      <iframe class="historia__video" src="https://www.youtube-nocookie.com/embed/{{ $video }}"
              title="Video: {{ $h['titulo'] }}" loading="lazy" allowfullscreen
              referrerpolicy="strict-origin-when-cross-origin"></iframe>
    @endforeach

    @if (! $h['artistas'] && $mp4->isNotEmpty())
      @include('partials.videos')
    @endif

    @if ($fotos->isNotEmpty())
      <h2>Fotos</h2>
      <div class="galeria__grid">
        @foreach ($fotos as $foto)
          <div class="galeria__tarjeta">
            <button type="button" class="galeria__item" data-src="{{ \App\Support\Media::url($foto->archivo) }}"
                    data-alt="{{ $foto->descripcion }}" aria-label="Ampliar foto: {{ $foto->descripcion }}">
              <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="" loading="lazy">
            </button>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada" hidden>
    <button type="button" class="lightbox__cerrar" aria-label="Cerrar imagen ampliada">✕</button>
    <img class="lightbox__imagen" src="" alt="">
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/carrusel.js') }}"></script>
@endpush
