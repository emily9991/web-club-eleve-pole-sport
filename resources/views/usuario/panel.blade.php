@extends('layouts.app')

@section('titulo', 'Mi cuenta | Club Elevé')
@section('descripcion', 'Panel de usuario para atletas, afiliados y representantes legales.')

@section('contenido')
<link href="{{ asset('css/registro.css') }}" rel="stylesheet">

<section class="menu-pagina registro-aislado">
  <h1 class="menu-pagina__titulo">Mi cuenta</h1>
  <p class="menu-pagina__intro">
    Hola, <strong>{{ $user->name }}</strong>.
  </p>

  @if (session('estado_panel'))
    <div class="legal-bloque" role="status">
      <p>{{ session('estado_panel') }}</p>
    </div>
  @endif

  <div class="registro-aislado__form">
    <div class="registro-aislado__check-box">
      <p class="registro-aislado__label">Estado de afiliación</p>
      <p class="registro-aislado__check" style="cursor:default;">
        {{ $user->es_afiliado ? 'Afiliado al Club Elevé' : 'Cuenta sin afiliación registrada' }}
        @if ($user->codigo_afiliacion)
          — Código: <strong>{{ $user->codigo_afiliacion }}</strong>
        @endif
      </p>
    </div>

    <div class="registro-aislado__acciones">
      <a class="btn-club btn-club--secundario" href="{{ url('/como-afiliarte') }}">Cómo afiliarte</a>
      <a class="btn-club btn-club--enlace" href="{{ url('/eventos') }}">Ver eventos</a>
      <form method="POST" action="{{ route('logout') }}" style="width:100%;">
        @csrf
        <button class="registro-aislado__submit" type="submit">Cerrar sesión</button>
      </form>
    </div>
  </div>
</section>
@endsection
