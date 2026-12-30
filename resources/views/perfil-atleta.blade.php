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
        <img src="{{ \App\Support\Media::url($atleta->foto_portada) }}"
             alt="{{ $atleta->nombre }}, atleta de pole sport" class="ficha__foto">
      @else
        <div class="ficha__foto ficha__foto--vacia" role="img" aria-label="{{ $atleta->nombre }}, foto pendiente"></div>
      @endif
    </div>

    <header class="ficha__cabecera">
      <p class="ficha__categoria"><span class="ficha__punto" aria-hidden="true"></span>{{ $categoria }}</p>
      <h1 class="ficha__nombre">{{ $atleta->nombre }}</h1>
      <p class="ficha__descripcion">{{ $atleta->descripcion }}</p>
      <p class="ficha__estado">✓ {{ $atleta->estado }}</p>
    </header>

    @if ($atleta->cita)
      <blockquote class="ficha__cita">“{{ $atleta->cita }}”</blockquote>
    @endif

    <dl class="ficha__metricas">
      <div class="ficha__metrica">
        <dt>Puntaje</dt>
        <dd>{{ $atleta->puntaje ? number_format($atleta->puntaje, 2, ',', '.') . ' pts' : 'Por definir' }}</dd>
      </div>
      <div class="ficha__metrica">
        <dt>Categoría</dt>
        <dd>{{ $categoria }}</dd>
      </div>
      <div class="ficha__metrica">
        <dt>Experiencia</dt>
        <dd>{{ $atleta->anios_experiencia !== null ? $atleta->anios_experiencia . ' años' : 'Por definir' }}</dd>
      </div>
    </dl>

    <a href="{{ route('contacto') }}" class="ficha__contacto"
       aria-label="Contactar al club por {{ $atleta->nombre }}">Contactar al club</a>

    @if ($atleta->biografia)
      <section class="ficha__seccion" aria-labelledby="sobre-titulo">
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
      @forelse ($atleta->fotos as $foto)
        @if ($loop->first)<div class="ficha__mosaico">@endif
        <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="{{ $foto->descripcion }}" loading="lazy">
        @if ($loop->last)</div>@endif
      @empty
        <p class="ficha__vacio">Pronto subiremos más fotos.</p>
      @endforelse
    </section>
  </article>
@endsection
