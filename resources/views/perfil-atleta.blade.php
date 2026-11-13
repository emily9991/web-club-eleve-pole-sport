@extends('layouts.app')

@section('titulo', $atleta->nombre . ' | Club Elevé')

@section('contenido')
  <section class="perfil">
    <a href="{{ route('atletas') }}" class="perfil__volver">&larr; Volver a atletas</a>

    <div class="perfil__cabecera">
      @if ($atleta->foto_portada)
        <img src="{{ asset('storage/' . $atleta->foto_portada) }}"
             alt="{{ $atleta->nombre }}, atleta de pole sport"
             class="perfil__foto">
      @endif
      <div class="perfil__datos">
        <h1 class="perfil__titulo">{{ $atleta->nombre }}</h1>
        <span class="perfil__badge">{{ $atleta->estado }}</span>
        <p class="perfil__categoria">{{ ucfirst($atleta->categoria) }}</p>
        <p class="perfil__descripcion">{{ $atleta->descripcion }}</p>
        @if ($atleta->logro)
          <p class="perfil__logro">
            <span class="perfil__logro-etiqueta">Logro destacado:</span>
            {{ $atleta->logro }}
          </p>
        @endif
      </div>
    </div>
  </section>

  @if ($atleta->biografia)
    <section class="perfil-bio" aria-labelledby="bio-titulo">
      <h2 class="perfil-bio__titulo" id="bio-titulo">Sobre {{ $atleta->nombre }}</h2>
      <p class="perfil-bio__texto">{!! nl2br(e($atleta->biografia)) !!}</p>
    </section>
  @endif

  <section class="perfil-galeria" aria-labelledby="galeria-titulo">
    <h2 class="perfil-galeria__titulo" id="galeria-titulo">Galería</h2>
    @forelse ($atleta->fotos as $foto)
      @if ($loop->first)
        <div class="perfil-galeria__grid">
      @endif
      <img src="{{ asset('storage/' . $foto->archivo) }}"
           alt="{{ $foto->descripcion }}"
           class="perfil-galeria__item" loading="lazy">
      @if ($loop->last)
        </div>
      @endif
    @empty
      <p class="perfil-galeria__vacio">Pronto subiremos más fotos.</p>
    @endforelse
  </section>
@endsection
