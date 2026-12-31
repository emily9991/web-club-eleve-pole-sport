@extends('layouts.app')

@section('titulo', 'Atletas | Club Elevé')

@section('contenido')
  <section class="atletas">
    <p class="atletas__kicker"><span class="atletas__kicker-punto" aria-hidden="true"></span>Talento que inspira</p>
    <h1 class="atletas__titulo">Atletas destacadas</h1>
    <p class="atletas__subtitulo">Conoce a las deportistas de Club Elevé, su trayectoria, disciplina y pasión por el Pole Sport.</p>

    <div class="atletas__buscador">
      <label for="atletas-buscar" class="visually-hidden">Buscar atleta por nombre</label>
      <i class="bi bi-search atletas__lupa" aria-hidden="true"></i>
      <input type="search" id="atletas-buscar" class="atletas__buscar"
             placeholder="Buscar atleta por nombre..." autocomplete="off">
    </div>

    <div class="atletas__filtros" role="group" aria-label="Filtrar atletas por categoría">
      <button type="button" class="atletas__filtro atletas__filtro--activo" aria-pressed="true" data-categoria="todos">Todas</button>
      @foreach (config('club.categorias') as $clave => $nombre)
        <button type="button" class="atletas__filtro" aria-pressed="false" data-categoria="{{ $clave }}">{{ $nombre }}</button>
      @endforeach
    </div>

    <p class="visually-hidden" id="atletas-estado" role="status" aria-live="polite"></p>

    <h2 class="visually-hidden">Lista de atletas</h2>
    <div class="atletas__grid">
      @forelse ($atletas as $atleta)
        <x-atleta-card :atleta="$atleta" :detalle="true" />
      @empty
        <p class="atletas__vacio">Pronto publicaremos a nuestras atletas.</p>
      @endforelse
    </div>
    <p class="atletas__vacio" id="atletas-sin-resultados" hidden>No encontramos atletas con esa búsqueda.</p>
  </section>
  @include('partials.jueces')
@endsection

@push('scripts')
  <script src="{{ asset('js/atletas.js') }}"></script>
@endpush
