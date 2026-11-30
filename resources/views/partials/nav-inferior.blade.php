<nav class="nav-inferior" aria-label="Navegación principal">
  @foreach (config('club.navegacion') as $ruta => [$icono, $texto, $patron])
    @php $activo = request()->routeIs($patron); @endphp
    <a href="{{ route($ruta) }}"
       class="nav-inferior__item{{ $activo ? ' nav-inferior__item--activo' : '' }}"
       @if ($activo) aria-current="page" @endif>
      <i class="bi {{ $icono }}" aria-hidden="true"></i>
      <span class="nav-inferior__texto">{{ $texto }}</span>
    </a>
  @endforeach
</nav>
