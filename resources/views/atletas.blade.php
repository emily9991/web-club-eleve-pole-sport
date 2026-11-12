@extends('layouts.app')

@section('titulo', 'Atletas | Club Elevé')

@section('contenido')
  <section class="atletas">
    <h1 class="atletas__titulo">Nuestros Atletas</h1>
    <p class="atletas__subtitulo">Selección de alto rendimiento del club</p>

    <!-- FILTROS -->
    <div class="atletas__filtros" role="group" aria-label="Filtrar atletas por categoría">
      <button type="button" class="atletas__filtro atletas__filtro--activo" aria-pressed="true" data-categoria="todos">Todos</button>
      <button type="button" class="atletas__filtro" aria-pressed="false" data-categoria="elite">Élite</button>
      <button type="button" class="atletas__filtro" aria-pressed="false" data-categoria="juvenil">Juvenil</button>
      <button type="button" class="atletas__filtro" aria-pressed="false" data-categoria="instructores">Instructores</button>
    </div>

    <!-- Aviso para lectores de pantalla cuando cambia el filtro -->
    <p class="visually-hidden" id="atletas-estado" role="status" aria-live="polite"></p>

    <!-- GRID DE ATLETAS -->
    <h2 class="visually-hidden">Lista de atletas</h2>
    <div class="atletas__grid">
      @forelse ($atletas as $atleta)
        <x-atleta-card :atleta="$atleta" :detalle="true" />
      @empty
        <p class="atletas__vacio">Pronto publicaremos a nuestros atletas.</p>
      @endforelse
    </div>
  </section>
@endsection

@push('scripts')
  <script src="{{ asset('js/atletas.js') }}"></script>
@endpush
