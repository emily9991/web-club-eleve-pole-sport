@extends('layouts.app')

@section('titulo', 'Acceso | Club Elevé')
@section('descripcion', 'Paneles de acceso para usuarios y administración de Club Deportivo Elevé Pole Club.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Acceso</h1>
  <p class="menu-pagina__intro">
    Elige el panel correspondiente para ingresar o solicitar credenciales en <strong>Club Deportivo Elevé Pole Club</strong>.
  </p>

  <div class="acceso-paneles">
    <article class="acceso-tarjeta" aria-labelledby="panel-usuario">
      <div class="acceso-tarjeta__cabecera">
        <i class="bi bi-person-badge acceso-tarjeta__icono" aria-hidden="true"></i>
        <div>
          <h2 id="panel-usuario">Acceso de usuario</h2>
          <p class="acceso-tarjeta__sub">Atletas, afiliados y representantes legales</p>
        </div>
      </div>

      <p class="acceso-tarjeta__texto">
        Consulta tu estado de afiliación, eventos, constancias de menores y trámites del club.
      </p>

      <div class="acceso-tarjeta__acciones">
        <a class="btn-club btn-club--primario" href="{{ Route::has('login') ? route('login') : url('/acceso/usuario') }}">
          Iniciar sesión
        </a>
        <a class="btn-club btn-club--secundario" href="{{ Route::has('register') ? route('register') : route('afiliarte') }}">
          Crear cuenta
        </a>
      </div>
    </article>

    <article class="acceso-tarjeta acceso-tarjeta--admin" aria-labelledby="panel-admin">
      <div class="acceso-tarjeta__cabecera">
        <i class="bi bi-shield-lock acceso-tarjeta__icono" aria-hidden="true"></i>
        <div>
          <h2 id="panel-admin">Acceso administrativo</h2>
          <p class="acceso-tarjeta__sub">Comité Ejecutivo, secretaría y control</p>
        </div>
      </div>

      <p class="acceso-tarjeta__texto">
        Ingreso restringido para gestión de afiliados, actas, revisión de autorizaciones y publicaciones.
      </p>

      <div class="acceso-tarjeta__acciones">
        <a class="btn-club btn-club--enlace" href="{{ Route::has('admin.login') ? route('admin.login') : url('/acceso/administrativo') }}">
          Entrar al panel admin
        </a>
      </div>
    </article>
  </div>

  <p class="legal-bloque">
    <a href="{{ route('inicio') }}">Volver al inicio</a>
  </p>
</section>
@endsection
