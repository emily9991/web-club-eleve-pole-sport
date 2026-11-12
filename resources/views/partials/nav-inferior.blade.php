@php
  $items = [
    'inicio'   => ['bi-house-door', 'Inicio'],
    'atletas'  => ['bi-person-arms-up', 'Atletas'],
    'eventos'  => ['bi-calendar-event', 'Eventos'],
    'galeria'  => ['bi-images', 'Galería'],
    'contacto' => ['bi-envelope', 'Contacto'],
  ];
@endphp

<nav class="nav-inferior" aria-label="Navegación principal">
  @foreach ($items as $ruta => [$icono, $texto])
    @php $activo = request()->routeIs($ruta . '*'); @endphp
    <a href="{{ route($ruta) }}"
       class="nav-inferior__item{{ $activo ? ' nav-inferior__item--activo' : '' }}"
       @if ($activo) aria-current="page" @endif>
      <i class="bi {{ $icono }}" aria-hidden="true"></i>
      <span class="nav-inferior__texto">{{ $texto }}</span>
    </a>
  @endforeach
</nav>
