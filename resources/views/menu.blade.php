@extends('layouts.app')

@section('titulo', 'Menú | Club Elevé')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Menú</h1>
  <p class="menu-pagina__intro">Elige a dónde quieres ir.</p>

  <ul class="menu-pagina__lista">
      <li>
      <a class="menu-tarjeta" href="{{ url('/acceso') }}">
        <i class="bi bi-person-circle menu-tarjeta__icono" aria-hidden="true"></i>
        <span class="menu-tarjeta__texto">
          <span class="menu-tarjeta__nombre">Crear cuenta / Iniciar sesión</span>
          <span class="menu-tarjeta__detalle">Accede a tu perfil o regístrate</span>
        </span>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
      </a>
    </li>
    <li>
      <a class="menu-tarjeta" href="{{ route('disciplinas') }}">
        <i class="bi bi-stars menu-tarjeta__icono" aria-hidden="true"></i>
        <span class="menu-tarjeta__texto">
          <span class="menu-tarjeta__nombre">Disciplinas</span>
          <span class="menu-tarjeta__detalle">Telas, pole, péndulo y aro aéreo</span>
        </span>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
      </a>
    </li>
    <li>
      <a class="menu-tarjeta" href="{{ route('afiliarte') }}">
        <i class="bi bi-person-plus menu-tarjeta__icono" aria-hidden="true"></i>
        <span class="menu-tarjeta__texto">
          <span class="menu-tarjeta__nombre">Cómo afiliarte</span>
          <span class="menu-tarjeta__detalle">Pasos para hacer parte del club</span>
        </span>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
      </a>
    </li>
    <li>
      <a class="menu-tarjeta" href="{{ route('menores') }}">
        <i class="bi bi-shield-check menu-tarjeta__icono" aria-hidden="true"></i>
        <span class="menu-tarjeta__texto">
          <span class="menu-tarjeta__nombre">Menores de edad</span>
          <span class="menu-tarjeta__detalle">Requisitos y autorización</span>
        </span>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
      </a>
    </li>
    <li>
      <a class="menu-tarjeta" href="{{ route('terminos') }}">
        <i class="bi bi-file-text menu-tarjeta__icono" aria-hidden="true"></i>
        <span class="menu-tarjeta__texto">
          <span class="menu-tarjeta__nombre">Términos y condiciones</span>
          <span class="menu-tarjeta__detalle">Normas de uso del club</span>
        </span>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
      </a>
    </li>
  </ul>
</section>
@endsection
