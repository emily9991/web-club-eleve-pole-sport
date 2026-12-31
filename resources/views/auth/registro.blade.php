@extends('layouts.app')

@section('titulo', 'Crear cuenta | Club Elevé')
@section('descripcion', 'Registro de cuenta para atletas, familias y comunidad de Club Deportivo Elevé Pole Club.')

@section('contenido')
<link href="{{ asset('css/registro.css') }}" rel="stylesheet">

<section class="menu-pagina registro-aislado">
  <h1 class="menu-pagina__titulo">Crear cuenta</h1>
  <p class="menu-pagina__intro">
    Completa tus datos para crear tu cuenta en <strong>Club Deportivo Elevé Pole Club</strong>.
  </p>

  @if (session('estado_registro'))
    <div class="legal-bloque" role="status">
      <p>{{ session('estado_registro') }}</p>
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

  <form class="registro-aislado__form" action="{{ Route::has('register.store') ? route('register.store') : url('/registro') }}" method="POST" novalidate>
    @csrf

    <div class="registro-aislado__campo">
      <label class="registro-aislado__label" for="name">Nombres y apellidos</label>
      <input class="registro-aislado__input" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
    </div>

    <div class="registro-aislado__campo">
      <label class="registro-aislado__label" for="email">Correo electrónico</label>
      <input class="registro-aislado__input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
    </div>

    <div class="registro-aislado__campo">
      <label class="registro-aislado__label" for="password">Contraseña</label>
      <input class="registro-aislado__input" id="password" name="password" type="password" required autocomplete="new-password">
    </div>

    <div class="registro-aislado__campo">
      <label class="registro-aislado__label" for="password_confirmation">Confirmar contraseña</label>
      <input class="registro-aislado__input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
    </div>

    <div class="registro-aislado__check-box">
      <label class="registro-aislado__check" for="es_afiliado">
        <input id="es_afiliado" name="es_afiliado" type="checkbox" value="1" {{ old('es_afiliado') ? 'checked' : '' }}>
        <span>¿Está usted afiliado al Club Elevé?</span>
      </label>

      <div class="registro-aislado__campo registro-aislado__extra" id="campo-afiliacion" style="{{ old('es_afiliado') ? '' : 'display:none;' }}">
        <label class="registro-aislado__label" for="codigo_afiliacion">Número de documento o código de afiliación (opcional)</label>
        <input class="registro-aislado__input" id="codigo_afiliacion" name="codigo_afiliacion" type="text" value="{{ old('codigo_afiliacion') }}">
      </div>
    </div>

    <div class="registro-aislado__check-box">
      <label class="registro-aislado__check" for="acepta_privacidad">
        <input id="acepta_privacidad" name="acepta_privacidad" type="checkbox" value="1" {{ old('acepta_privacidad') ? 'checked' : '' }} required>
        <span>
          Acepto la <a href="{{ route('privacidad') }}">Política de tratamiento de datos y privacidad</a> y los <a href="{{ route('terminos') }}">Términos y condiciones</a>.
        </span>
      </label>
    </div>

    <div class="registro-aislado__acciones">
      <button class="registro-aislado__submit" type="submit">Crear cuenta</button>
      <a class="btn-club btn-club--enlace" href="{{ url('/acceso') }}">Volver a Acceso</a>
    </div>
  </form>
</section>

<script>
  (function () {
    const chk = document.getElementById('es_afiliado');
    const box = document.getElementById('campo-afiliacion');
    if (!chk || !box) return;
    chk.addEventListener('change', function () {
      box.style.display = chk.checked ? 'block' : 'none';
    });
  })();
</script>
@endsection
