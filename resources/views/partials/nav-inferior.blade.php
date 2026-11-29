@php
  $items = [
    'inicio'   => ['bi-house-door', 'Inicio', 'inicio'],
    'atletas'  => ['bi-person-arms-up', 'Atletas', 'atleta*'],
    'eventos'  => ['bi-calendar-event', 'Eventos', 'eventos*'],
    'galeria'  => ['bi-images', 'Galería', 'galeria*'],
    'contacto' => ['bi-envelope', 'Contactos', 'contacto*'],
    'menu'     => ['bi-grid', 'Menú', 'menu*'],
  ];
@endphp

<nav class="nav-inferior" aria-label="Navegación principal">
  @foreach ($items as $ruta => [$icono, $texto, $patron])
    @php $activo = request()->routeIs($patron); @endphp
    <a href="{{ route($ruta) }}"
       class="nav-inferior__item{{ $activo ? ' nav-inferior__item--activo' : '' }}"
       @if ($activo) aria-current="page" @endif>
      <i class="bi {{ $icono }}" aria-hidden="true"></i>
      <span class="nav-inferior__texto">{{ $texto }}</span>
    </a>
  @endforeach
</nav>
