<section class="galeria-preview">
  <h2 class="galeria-preview__titulo">Galería</h2>
  <div class="galeria__grid">
    @forelse ($galeria as $grupo)
      <article class="galeria__tarjeta">
        <div class="galeria__marco">
          <div class="galeria__pista">
            @foreach ($grupo as $foto)
              <button type="button" class="galeria__item"
                      data-src="{{ \App\Support\Media::url($foto->archivo) }}"
                      data-alt="{{ $foto->descripcion }}"
                      aria-label="Ampliar foto {{ $loop->iteration }} de {{ $loop->count }}: {{ $foto->descripcion }}">
                <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="" loading="lazy">
              </button>
            @endforeach
          </div>
          @if ($grupo->count() > 1)
            <button type="button" class="galeria__flecha galeria__flecha--izq" aria-label="Foto anterior">‹</button>
            <button type="button" class="galeria__flecha galeria__flecha--der" aria-label="Foto siguiente">›</button>
            <span class="galeria__contador" aria-live="polite">1 / {{ $grupo->count() }}</span>
          @endif
        </div>
        <p class="galeria__item-label">@foreach (explode(": ", $grupo->first()->descripcion, 2) as $linea)<span>{{ $linea }}</span>@endforeach</p>
      </article>
    @empty
      <p class="galeria-preview__vacio">Pronto subiremos nuevas fotos.</p>
    @endforelse
  </div>
  <a href="{{ route('galeria') }}" class="galeria-preview__link">Ver galería completa</a>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Foto ampliada" hidden>
  <button type="button" class="lightbox__cerrar" aria-label="Cerrar imagen ampliada">✕</button>
  <img class="lightbox__imagen" src="" alt="">
</div>

@push('scripts')
  <script src="{{ asset('js/carrusel.js') }}"></script>
  <script src="{{ asset('js/galeria-tarjetas.js') }}"></script>
@endpush
