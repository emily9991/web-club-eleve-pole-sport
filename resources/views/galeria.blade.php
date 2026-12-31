@extends('layouts.app')

@section('titulo', 'Galería | Club Elevé')
@section('descripcion', 'Fotos de competencias, entrenamientos, backstage y masterclasses de Club Elevé, comunidad de pole sport en Colombia.')

@section('contenido')
  <section class="galeria">
    <h1 class="galeria__titulo">Galería Club Elevé</h1>
    <p class="galeria__subtitulo">Momentos de superación, entrenamiento y competencia</p>

    <nav class="galeria__filtros" aria-label="Filtrar fotos por categoría">
      <a class="galeria__chip {{ $categoria === null ? 'galeria__chip--activo' : '' }}"
         href="{{ route('galeria') }}#galeria-grid"
         @if ($categoria === null) aria-current="page" @endif>
        @if ($categoria === null)<span aria-hidden="true">✓</span>@endif Todas
      </a>
      @foreach ($categorias as $clave => $nombre)
        <a class="galeria__chip {{ $categoria === $clave ? 'galeria__chip--activo' : '' }}"
           href="{{ route('galeria', ['categoria' => $clave]) }}#galeria-grid"
           @if ($categoria === $clave) aria-current="page" @endif>
          @if ($categoria === $clave)<span aria-hidden="true">✓</span>@endif {{ $nombre }}
        </a>
      @endforeach
    </nav>

    <p class="galeria__estado" role="status" aria-live="polite">
      Mostrando {{ $fotos->count() }} de {{ $total }}
      {{ $total === 1 ? 'foto' : 'fotos' }}{{ $categoria ? ' en ' . $categorias[$categoria] : '' }}.
    </p>

    <div class="galeria__grid" id="galeria-grid">
      @forelse ($fotos as $foto)
        <button type="button"
                class="galeria__item {{ $foto->destacada ? 'galeria__item--destacada' : '' }}"
                data-src="{{ \App\Support\Media::url($foto->archivo) }}"
                data-alt="{{ $foto->descripcion }}"
                aria-label="Ampliar foto: {{ $foto->descripcion }}">
          <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="" loading="lazy">
          <span class="galeria__item-label">@foreach (explode(": ", $foto->descripcion, 2) as $linea)<span>{{ $linea }}</span>@endforeach</span>
        </button>
      @empty
        <p class="galeria__vacio">
          {{ $categoria ? 'Aún no hay fotos en esta categoría.' : 'Pronto subiremos nuevas fotos.' }}
        </p>
      @endforelse
    </div>

    @if ($fotos->count() < $total)
      <p class="galeria__mas">
        <a class="galeria__boton-mas"
           href="{{ route('galeria', ['categoria' => $categoria, 'mostrar' => $siguiente]) }}#galeria-grid">
          Cargar más fotos
        </a>
      </p>
    @endif
  </section>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada" hidden>
    <button type="button" class="lightbox__cerrar" aria-label="Cerrar imagen ampliada">✕</button>
    <img class="lightbox__imagen" src="" alt="">
  </div>
@endsection

@push('estilos')
  <link href="{{ asset('css/galeria-filtros.css') }}" rel="stylesheet">
@endpush

@push('scripts')
  <script src="{{ asset('js/carrusel.js') }}"></script>
@endpush
