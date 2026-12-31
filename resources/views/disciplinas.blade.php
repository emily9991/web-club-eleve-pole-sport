@extends('layouts.app')

@section('titulo', 'Disciplinas | Club Elevé')
@section('descripcion', 'Conoce las disciplinas de pole sport que se practican en Club Elevé.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Disciplinas</h1>
  <p class="menu-pagina__intro">Conoce las modalidades del club. Toca una tarjeta para ver su ficha.</p>

  <ul class="menu-pagina__lista">
    @foreach (config('club.disciplinas', []) as $clave => $nombre)
      @php
        $ficha = config("club.disciplinas_fichas.{$clave}", []);
        $resumen = $ficha['resumen'] ?? config("club.disciplinas_detalle.{$clave}", 'Descripción pendiente de aprobación del club.');
        $puntos = $ficha['puntos'] ?? [];
        $nota = $ficha['nota'] ?? null;
        $media = collect(config("club.disciplinas_media.{$clave}", []))->values();
        $dialogId = 'disciplina-' . $clave;
        $carruselId = 'carrusel-' . $clave;
      @endphp
      <li>
        <button type="button"
                class="menu-tarjeta menu-tarjeta--boton"
                aria-haspopup="dialog"
                aria-controls="{{ $dialogId }}"
                onclick="document.getElementById('{{ $dialogId }}').showModal()">
          <span class="menu-tarjeta__texto">
            <span class="menu-tarjeta__nombre">{{ $nombre }}</span>
            <span class="menu-tarjeta__detalle">{{ $resumen }}</span>
            <span class="menu-tarjeta__accion">Ver detalles</span>
          </span>
        </button>

        <dialog class="artista__tarjeta"
                id="{{ $dialogId }}"
                aria-labelledby="{{ $dialogId }}-titulo"
                onclose="window.EleveDisciplinasMedia && window.EleveDisciplinasMedia.reset('{{ $carruselId }}')">
          <form method="dialog">
            <button type="submit" class="artista__cerrar" aria-label="Cerrar">✕</button>
          </form>
          <h2 id="{{ $dialogId }}-titulo">{{ $nombre }}</h2>
          <p>{{ $resumen }}</p>
          @if (!empty($puntos))
            <ul>
              @foreach ($puntos as $punto)
                <li>{{ $punto }}</li>
              @endforeach
            </ul>
          @endif
          @if ($nota)
            <p><small>{{ $nota }}</small></p>
          @endif

          <div class="disciplina-media" id="{{ $carruselId }}" data-index="0">
            @if ($media->isNotEmpty())
              <div class="disciplina-media__viewport">
                @foreach ($media as $i => $item)
                  @php
                    $tipo = $item['tipo'] ?? 'imagen';
                    $src = $item['src'] ?? '';
                    $url = str_starts_with($src, 'http') ? $src : asset($src);
                  @endphp
                  <div class="disciplina-media__slide" data-slide="{{ $i }}" @if ($i !== 0) hidden @endif>
                    @if ($tipo === 'video')
                      <video src="{{ $url }}"
                             @if (!empty($item['poster'])) poster="{{ str_starts_with($item['poster'], 'http') ? $item['poster'] : asset($item['poster']) }}" @endif
                             controls
                             playsinline
                             preload="metadata"></video>
                    @else
                      <img src="{{ $url }}"
                           alt="{{ $item['alt'] ?? ($nombre . ' — muestra ' . ($i + 1)) }}"
                           loading="lazy">
                    @endif
                  </div>
                @endforeach
              </div>

              @if ($media->count() > 1)
                <div class="disciplina-media__controles">
                  <button type="button"
                          class="disciplina-media__flecha disciplina-media__flecha--prev"
                          aria-label="Anterior"
                          onclick="window.EleveDisciplinasMedia && window.EleveDisciplinasMedia.step('{{ $carruselId }}', -1)">‹</button>
                  <div class="disciplina-media__puntos" role="tablist" aria-label="Elementos de {{ $nombre }}">
                    @foreach ($media as $i => $item)
                      <button type="button"
                              class="disciplina-media__punto {{ $i === 0 ? 'is-activo' : '' }}"
                              data-index="{{ $i }}"
                              aria-label="Ir al elemento {{ $i + 1 }}"
                              aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                              onclick="window.EleveDisciplinasMedia && window.EleveDisciplinasMedia.go('{{ $carruselId }}', {{ $i }})"></button>
                    @endforeach
                  </div>
                  <button type="button"
                          class="disciplina-media__flecha disciplina-media__flecha--next"
                          aria-label="Siguiente"
                          onclick="window.EleveDisciplinasMedia && window.EleveDisciplinasMedia.step('{{ $carruselId }}', 1)">›</button>
                </div>
              @endif
            @else
              <div class="disciplina-media__vacio">
                <p><small>Fotos y videos de {{ $nombre }} pendientes por cargar.</small></p>
              </div>
            @endif
          </div>

          <p>
            <a class="unete__boton unete__boton--principal" href="{{ route('contacto') }}">Consultar sobre esta disciplina</a>
          </p>
        </dialog>
      </li>
    @endforeach
  </ul>
</section>
@endsection

@push('scripts')
  <script src="{{ asset('js/disciplinas-carrusel.js') }}" defer></script>
@endpush
