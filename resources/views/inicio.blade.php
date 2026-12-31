@extends('layouts.app')

@section('titulo', 'Club Elevé - Pole Sport Colombia')

@section('contenido')

  <!-- HERO -->
  <section class="inicio-hero">
    <div class="hero__contenido">
      <p class="hero__etiqueta">Club oficial de Pole Sport Colombia</p>
      <h1 class="hero__titulo">
        Eleva tu fuerza,
        <span class="hero__titulo-acento">supera tus límites</span>
      </h1>
      {{-- <p class="hero__propuesta">Entrena, compite y crece con la comunidad de pole sport de alto rendimiento en Colombia.</p> --}}
    </div>
    <img class="inicio-hero__imagen" src="{{ asset('img/general/hero.webp') }}" alt="" width="1600" height="834" fetchpriority="high">
  </section>

  <!-- STATS -->
  @include('partials.indicadores')

  <div class="inicio-acciones">
    <a href="{{ route('contacto') }}" class="hero__cta">AGENDAR EVALUACIÓN</a>
    <a href="{{ url('/disciplinas') }}" class="hero__cta hero__cta--outline">VER DISCIPLINAS</a>
  </div>

  <!-- ATLETAS DESTACADOS -->
  @include('partials.cuadro-honor')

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
          @elseif ($evento->tipo !== 'Invitación')
            <span class="card-evento__badge card-evento__badge--cerrado">Inscripciones por confirmar</span>
          @else
            <span class="card-evento__badge card-evento__badge--info">Participación libre</span>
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
        <img src="{{ \App\Support\Media::url($foto->archivo) }}"
             alt="{{ $foto->descripcion }}"
             class="galeria-preview__item" loading="lazy">
      @empty
        <p class="galeria-preview__vacio">Pronto subiremos nuevas fotos.</p>
      @endforelse
    </div>
    <a href="{{ route('galeria') }}" class="galeria-preview__link">Ver galería completa</a>
  </section>

@endsection
