@extends('layouts.app')

@section('titulo', $evento->nombre . ' | Club Elevé')
@section('descripcion', $evento->descripcion)

@section('contenido')
  <article class="evento">
    <a class="evento__volver" href="{{ route('eventos') }}">← Volver a eventos</a>

    @unless ($evento->publicado) <p role="status">Borrador: solo lo ve el equipo administrativo.</p> @endunless
    @if ($evento->afiche)
    <img src="{{ \App\Support\Media::url($evento->afiche) }}" alt="Afiche de {{ $evento->nombre }}" style="max-width:100%;border-radius:12px;" loading="lazy">
  @endif
  <header class="evento__cabecera">
      <p class="evento__tipo">{{ $evento->tipo }}</p>
      <h1 class="evento__titulo">{{ $evento->nombre }}</h1>
      <p class="evento__descripcion">{{ $evento->descripcion }}</p>

      @if ($evento->inscripciones_abiertas)
        <p class="evento__estado evento__estado--abierto">✓ Inscripciones abiertas</p>
      @else
        <p class="evento__estado evento__estado--cerrado">Inscripciones por confirmar</p>
      @endif

      <ul class="evento__meta">
        <li><span aria-hidden="true">📅</span> <span class="visually-hidden">Fecha:</span> {{ $evento->fecha_texto }}</li>
        <li><span aria-hidden="true">📍</span> <span class="visually-hidden">Lugar:</span> {{ $evento->lugar }}</li>
      </ul>
    </header>

    @if ($evento->fotos->isNotEmpty())
      <section class="evento__seccion" aria-labelledby="fotos-titulo">
        <h2 id="fotos-titulo" class="evento__subtitulo">Así se vive nuestra comunidad</h2>
        <div class="evento__fotos">
          @foreach ($evento->fotos as $foto)
            <img src="{{ \App\Support\Media::url($foto->archivo) }}" alt="{{ $foto->descripcion }}" loading="lazy">
          @endforeach
        </div>
      </section>
    @endif

    @if ($evento->convocatoria)
      <section class="evento__seccion" aria-labelledby="convocatoria-titulo">
        <h2 id="convocatoria-titulo" class="evento__subtitulo">Convocatoria</h2>
        <p>{!! nl2br(e($evento->convocatoria)) !!}</p>
      </section>
    @endif

    @if ($evento->categorias)
      <section class="evento__seccion" aria-labelledby="categorias-titulo">
        <h2 id="categorias-titulo" class="evento__subtitulo">Categorías</h2>
        <ul class="evento__lista">
          @foreach ($evento->categorias as $categoria)
            <li>{{ $categoria }}</li>
          @endforeach
        </ul>
      </section>
    @endif

    @if ($evento->requisitos)
      <section class="evento__seccion" aria-labelledby="requisitos-titulo">
        <h2 id="requisitos-titulo" class="evento__subtitulo">Requisitos</h2>
        <p>{!! nl2br(e($evento->requisitos)) !!}</p>
      </section>
    @endif

    @if ($evento->reglamento)
      <section class="evento__seccion" aria-labelledby="reglamento-titulo">
        <h2 id="reglamento-titulo" class="evento__subtitulo">Reglamento y términos y condiciones</h2>
        <p>{!! nl2br(e($evento->reglamento)) !!}</p>
      </section>
    @endif

    @if ($evento->enlace_externo)
    <a class="card-evento__enlace" href="{{ $evento->enlace_externo }}" target="_blank" rel="noopener noreferrer">{{ $evento->enlace_texto ?: 'Más información' }}</a>
  @endif
  <section class="evento__seccion evento__inscripcion" aria-labelledby="inscripcion-titulo">
      <h2 id="inscripcion-titulo" class="evento__subtitulo">Inscripción</h2>
      @if ($evento->inscripciones_abiertas && $evento->enlace_inscripcion)
        <a class="evento__boton" href="{{ $evento->enlace_inscripcion }}" target="_blank" rel="noopener"
           aria-label="Inscribirme en {{ $evento->nombre }} (se abre en otra pestaña)">Inscribirme</a>
      @elseif ($evento->inscripciones_abiertas)
        <p>El enlace de inscripción se publicará pronto.</p>
      @else
        <p>Las inscripciones para este evento están cerradas.</p>
      @endif
    </section>
  </article>
@endsection

@push('estilos')
  <link href="{{ asset('css/evento.css') }}" rel="stylesheet">
@endpush
