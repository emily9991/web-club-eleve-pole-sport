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
  @php $pasados = \App\Models\Evento::where('publicado', true)->where('creado_panel', true)->whereRaw('COALESCE(fecha_fin, fecha_inicio) < ?', [today()->toDateString()])->orderByDesc('fecha_inicio')->orderByDesc('id')->get(); @endphp
  @if ($pasados->isNotEmpty())
    <section class="eventos"><h2>Eventos pasados</h2><div class="eventos__lista">
      @foreach ($pasados as $evento) <x-evento-card :evento="$evento" /> @endforeach
    </div></section>
  @endif
  @include('partials.historias')
  @include('partials.participaciones')
@endsection
