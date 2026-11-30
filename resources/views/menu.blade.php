@extends('layouts.app')

@section('titulo', 'Menú | Club Elevé')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Menú</h1>
  <p class="menu-pagina__intro">Elige a dónde quieres ir.</p>

  <ul class="menu-pagina__lista">
    <li>
      <a class="menu-tarjeta" href="{{ route('contacto') }}">
        <i class="bi bi-envelope menu-tarjeta__icono" aria-hidden="true"></i>
        <span class="menu-tarjeta__texto">
          <span class="menu-tarjeta__nombre">Contactos</span>
          <span class="menu-tarjeta__detalle">Escríbenos o encuentra nuestras sedes</span>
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

    @foreach ([
      ['bi-shield-check', 'Menores de edad', 'Requisitos y autorización'],
      ['bi-file-text', 'Términos y condiciones', 'Normas de uso del club'],
    ] as [$icono, $nombre, $detalle])
      <li>
        <div class="menu-tarjeta menu-tarjeta--pendiente">
          <i class="bi {{ $icono }} menu-tarjeta__icono" aria-hidden="true"></i>
          <span class="menu-tarjeta__texto">
            <span class="menu-tarjeta__nombre">{{ $nombre }}</span>
            <span class="menu-tarjeta__detalle">{{ $detalle }}</span>
          </span>
          <span class="menu-tarjeta__etiqueta">Próximamente</span>
        </div>
      </li>
    @endforeach
  </ul>
</section>
@endsection
