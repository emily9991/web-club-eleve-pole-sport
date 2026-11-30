@extends('layouts.app')

@section('titulo', 'Disciplinas | Club Elevé')
@section('descripcion', 'Conoce las disciplinas de pole sport que se practican en Club Elevé.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Disciplinas</h1>
  <p class="menu-pagina__intro">Conoce las modalidades del club.</p>

  <ul class="menu-pagina__lista">
    @foreach (config('club.disciplinas') as $categoria)
      <li>
        <div class="menu-tarjeta">
          <span class="menu-tarjeta__texto">
            <span class="menu-tarjeta__nombre">{{ $categoria }}</span>
            <span class="menu-tarjeta__detalle">Descripción pendiente de aprobación del club.</span>
          </span>
        </div>
      </li>
    @endforeach
  </ul>
</section>
@endsection
