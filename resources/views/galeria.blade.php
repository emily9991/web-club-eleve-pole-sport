@extends('layouts.app')

@section('titulo', 'Galería | Club Elevé')

@section('contenido')
  <section class="galeria">
    <h1 class="galeria__titulo">Galería Club Elevé</h1>
    <p class="galeria__subtitulo">Momentos de superación, entrenamiento y competencia</p>

    <div class="galeria__grid">
      @forelse ($fotos as $foto)
        <button type="button" class="galeria__item"
                data-src="{{ asset('storage/' . $foto->archivo) }}"
                data-alt="{{ $foto->descripcion }}"
                aria-label="Ampliar foto: {{ $foto->descripcion }}">
          <img src="{{ asset('storage/' . $foto->archivo) }}" alt="" loading="lazy">
          <span class="galeria__item-label">{{ $foto->descripcion }}</span>
        </button>
      @empty
        <p class="galeria__vacio">Pronto subiremos nuevas fotos.</p>
      @endforelse
    </div>
  </section>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada" hidden>
    <button type="button" class="lightbox__cerrar" aria-label="Cerrar imagen ampliada">✕</button>
    <img class="lightbox__imagen" src="" alt="">
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/carrusel.js') }}"></script>
@endpush
