@push('estilos')
<link rel="stylesheet" href="{{ asset('css/carrusel-fotos.css') }}">
@endpush

<div class="carrusel-fotos">
  <div class="carrusel-fotos__pista">
    @foreach ($fotos as $foto)
      <button type="button" class="carrusel-fotos__item" aria-label="Ampliar foto {{ $loop->iteration }} de {{ $loop->count }}">
        <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="{{ $foto->descripcion }}" loading="lazy">
      </button>
    @endforeach
  </div>
  <div class="carrusel-fotos__puntos"></div>
  <dialog class="carrusel-fotos__visor" aria-label="Foto ampliada">
    <img src="" alt="">
    <button type="button" data-paso="-1" aria-label="Foto anterior">‹</button>
    <button type="button" data-cerrar>Cerrar ✕</button>
    <button type="button" data-paso="1" aria-label="Foto siguiente">›</button>
  </dialog>
</div>

@push('scripts')
<script src="{{ asset('js/carrusel-fotos.js') }}"></script>
@endpush
