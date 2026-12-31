@extends('layouts.app')

@section('titulo', 'Iniciar sesión | Club Elevé')
@section('descripcion', 'Ingreso de usuarios y afiliados a Club Deportivo Elevé Pole Club.')

@section('contenido')
<link href="{{ asset('css/registro.css') }}" rel="stylesheet">

<section class="menu-pagina registro-aislado">
  <h1 class="menu-pagina__titulo">Iniciar sesión</h1>
  <p class="menu-pagina__intro">
    Ingresa con tu cuenta de <strong>Club Deportivo Elevé Pole Club</strong>.
  </p>

  @if (session('estado_login'))
    <div class="legal-bloque" role="status">
      <p>{{ session('estado_login') }}</p>
    </div>
  @endif

  @if ($errors->any())
    <div class="legal-bloque" role="alert">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form class="registro-aislado__form" action="{{ Route::has('login.store') ? route('login.store') : url('/login') }}" method="POST" novalidate>
    @csrf

    <div class="registro-aislado__campo">
      <label class="registro-aislado__label" for="email">Correo electrónico</label>
      <input class="registro-aislado__input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
    </div>

    <div class="registro-aislado__campo">
      <label class="registro-aislado__label" for="password">Contraseña</label>
      <input class="registro-aislado__input" id="password" name="password" type="password" required autocomplete="current-password">
    </div>

    <div class="registro-aislado__check-box">
      <label class="registro-aislado__check" for="remember">
        <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
        <span>Recordar sesión en este dispositivo</span>
      </label>
    </div>

    <div class="registro-aislado__acciones">
      <button class="registro-aislado__submit" type="submit">Iniciar sesión</button>
      <a class="btn-club btn-club--secundario" href="{{ Route::has('register') ? route('register') : url('/registro') }}">Crear cuenta</a>
      <a class="btn-club btn-club--enlace" href="{{ url('/acceso') }}">Volver a Acceso</a>
    </div>
  </form>
</section>
@endsection
