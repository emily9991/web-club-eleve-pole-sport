@extends('layouts.app')

@section('titulo', 'Club Elevé - Pole Sport Colombia')

@section('contenido')

  <!-- HERO -->
  <div class="hero__contenido">
    <p class="hero__etiqueta">Club oficial de Pole Sport Colombia</p>
    <h1 class="hero__titulo">
      Elevá tu fuerza,
      <span class="hero__titulo-acento">supera tus límites</span>
    </h1>
    <p class="hero__subtitulo">
      La comunidad de atletas de pole sport de alto rendimiento en Colombia.
      Disciplina aérea, técnica y potencia.
    </p>
    <div class="hero__botones">
      <a href="{{ route('atletas') }}" class="hero__cta">
        VER ATLETAS
        <svg viewBox="0 0 16 16" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/></svg>
      </a>
      <a href="{{ route('eventos') }}" class="hero__cta hero__cta--outline">
        VER EVENTOS
        <svg viewBox="0 0 16 16" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/></svg>
      </a>
    </div>
  </div>

  <!-- STATS -->
  <section class="stats" aria-label="El club en cifras">
    <div class="stats__item">
      <span class="stats__numero">50+</span>
      <span class="stats__label">Atletas</span>
    </div>
    <div class="stats__item">
      <span class="stats__numero">5</span>
      <span class="stats__label">Años</span>
    </div>
    <div class="stats__item">
      <span class="stats__numero">20+</span>
      <span class="stats__label">Eventos</span>
    </div>
  </section>

  <!-- ATLETAS DESTACADOS -->
  <section class="atletas-preview">
    <h2 class="atletas-preview__titulo">Atletas destacados</h2>
    <div class="atletas-preview__carrusel">
      @forelse ($atletas as $atleta)
        <div class="card-atleta">
          @if ($atleta->foto_portada)
            <img src="{{ asset('storage/' . $atleta->foto_portada) }}"
                 alt="{{ $atleta->nombre }}, atleta de pole sport"
                 class="card-atleta__foto" loading="lazy">
          @else
            <div class="card-atleta__foto card-atleta__foto--vacia" role="img"
                 aria-label="{{ $atleta->nombre }}, foto pendiente"></div>
          @endif
          <h3 class="card-atleta__nombre">{{ $atleta->nombre }}</h3>
          <span class="card-atleta__badge">{{ $atleta->estado }}</span>
        </div>
      @empty
        <p class="atletas-preview__vacio">Pronto publicaremos a nuestros atletas destacados.</p>
      @endforelse
    </div>
    <a href="{{ route('atletas') }}" class="atletas-preview__link">Ver todos los atletas</a>
  </section>

  <!-- EVENTOS -->
  <section class="eventos-preview">
    <h2 class="eventos-preview__titulo">Próximos eventos</h2>
    <div class="eventos-preview__lista">
      @forelse ($eventos as $evento)
        <div class="card-evento">
          <span class="card-evento__fecha">{{ $evento->fecha_texto }}</span>
          <h3 class="card-evento__nombre">{{ $evento->nombre }}</h3>
          @if ($evento->inscripciones_abiertas)
            <span class="card-evento__badge card-evento__badge--info">Inscripciones abiertas</span>
          @else
            <span class="card-evento__badge card-evento__badge--cerrado">Inscripciones cerradas</span>
          @endif
        </div>
      @empty
        <p class="eventos-preview__vacio">No hay eventos programados por ahora.</p>
      @endforelse
    </div>
    <a href="{{ route('eventos') }}" class="eventos-preview__link">Ver todos los eventos</a>
  </section>

  <!-- GALERÍA -->
  <section class="galeria-preview">
    <h2 class="galeria-preview__titulo">Galería</h2>
    <div class="galeria-preview__grid">
      @forelse ($galeria as $foto)
        <img src="{{ asset('storage/' . $foto->archivo) }}"
             alt="{{ $foto->descripcion }}"
             class="galeria-preview__item" loading="lazy">
      @empty
        <p class="galeria-preview__vacio">Pronto subiremos nuevas fotos.</p>
      @endforelse
    </div>
    <a href="{{ route('galeria') }}" class="galeria-preview__link">Ver galería completa</a>
  </section>

@endsection
