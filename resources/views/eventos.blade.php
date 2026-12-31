@extends('layouts.app')

@section('titulo', 'Eventos | Club Elevé')

@section('contenido')
  <section class="eventos">
    <h1 class="eventos__titulo">Próximos Eventos</h1>
    <p class="eventos__subtitulo">Torneos, talleres y clasificatorios</p>

    <h2 class="visually-hidden">Lista de eventos</h2>
    <div class="eventos__lista">
      @forelse ($eventos as $evento)
        <x-evento-card :evento="$evento" />
      @empty
        <p class="eventos__vacio">No hay eventos programados por ahora. ¡Vuelve pronto!</p>
      @endforelse
    </div>
  </section>
  @include('partials.historias')
  @include('partials.participaciones')
@endsection
