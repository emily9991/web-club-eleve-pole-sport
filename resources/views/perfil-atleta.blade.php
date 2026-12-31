@extends('layouts.app')

@section('titulo', $atleta->nombre . ' | Club Elevé')
@section('descripcion', 'Perfil de ' . $atleta->nombre . ', atleta de Club Elevé. ' . $atleta->descripcion)

@php
  $categoria = config('club.categorias.' . $atleta->categoria, $atleta->categoria);
  $hitos     = collect($atleta->competencias ?? [])->sortByDesc('anio');
  $honores   = $hitos->where('tipo', 'honor');
@endphp

@section('contenido')
  <article class="ficha">
    <a href="{{ route('atletas') }}" class="ficha__volver">&larr; Volver a atletas</a>

    <div class="ficha__media">
      @if ($atleta->foto_portada)
        <img src="{{ \App\Support\Media::url($atleta->foto_portada) }}" style="object-position: {{ $atleta->foto_posicion ?? '50% 50%' }}"
             alt="{{ $atleta->nombre }}, atleta de pole sport" class="ficha__foto">
      @else
        <div class="ficha__foto ficha__foto--vacia" role="img" aria-label="{{ $atleta->nombre }}, foto pendiente"></div>
      @endif
    </div>

    <header class="ficha__cabecera">
      <p class="ficha__categoria"><span class="ficha__punto" aria-hidden="true"></span>{{ $categoria }}</p>
      @if ($atleta->roles)<p class="ficha__roles">{{ implode(" · ", $atleta->roles) }}</p>@endif
      <h1 class="ficha__nombre">{{ $atleta->nombre }}</h1>
      <p class="ficha__descripcion">{{ $atleta->descripcion }}</p>
      <p class="ficha__estado">✓ {{ $atleta->estado }}</p>
    </header>

    @if ($atleta->cita)
      <blockquote class="ficha__cita">“{{ $atleta->cita }}”</blockquote>
    @endif

    <dl class="ficha__metricas">
      @if ($atleta->puntaje)
      <div class="ficha__metrica">
        <dt>Puntaje</dt>
        <dd>{{ $atleta->puntaje ? number_format($atleta->puntaje, 2, ',', '.') . ' pts' : 'Por definir' }}</dd>
      </div>
      @endif
      <div class="ficha__metrica">
        <dt>División</dt>
        <dd>{{ $categoria }}</dd>
      </div>
      <div class="ficha__metrica">
        <dt>Experiencia</dt>
        <dd>{{ $atleta->anios_experiencia !== null ? $atleta->anios_experiencia . ' años' : 'Por definir' }}</dd>
      </div>
    </dl>


    @if ($atleta->biografia)
      <section class="ficha__seccion ficha__seccion--caja" aria-labelledby="sobre-titulo">
        <h2 id="sobre-titulo">Sobre {{ $atleta->nombre }}</h2>
        <p>{!! nl2br(e($atleta->biografia)) !!}</p>
        @if (!empty($atleta->especialidades))
          <h3 class="ficha__subtitulo">Especialidades</h3>
          <ul class="ficha__chips">
            @foreach ($atleta->especialidades as $esp)
              <li>{{ $esp }}</li>
            @endforeach
          </ul>
        @endif
      </section>
    @endif

    @if ($honores->isNotEmpty())
      <section class="ficha__seccion" aria-labelledby="honores-titulo">
        <h2 id="honores-titulo">Honores</h2>
        <ul class="ficha__lista">
          @foreach ($honores as $h)
            <li><strong>{{ $h['anio'] }}</strong> {{ $h['titulo'] }}</li>
          @endforeach
        </ul>
      </section>
    @endif

    @if ($hitos->isNotEmpty())
      <section class="ficha__seccion" aria-labelledby="trayectoria-titulo">
        <h2 id="trayectoria-titulo">Trayectoria</h2>
        <ol class="ficha__linea">
          @foreach ($hitos as $h)
            <li><strong>{{ $h['anio'] }}</strong> {{ $h['titulo'] }}</li>
          @endforeach
        </ol>
      </section>
    @endif

    <section class="ficha__seccion" aria-labelledby="mosaico-titulo">
      <h2 id="mosaico-titulo">Galería</h2>
      @includeWhen($atleta->fotos->isNotEmpty(), 'partials.carrusel-fotos', ['fotos' => $atleta->fotos])
    </section>
  </article>
@endsection
