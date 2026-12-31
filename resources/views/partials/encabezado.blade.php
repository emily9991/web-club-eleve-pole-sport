<header class="encabezado">
  <a class="encabezado__logo" href="{{ route('inicio') }}" aria-label="Club Elevé, ir al inicio">
    <img src="{{ asset('img/general/Logo_Eleve.webp') }}" alt="" class="encabezado__logo-img" width="223" height="112">
  </a>

  <nav class="encabezado__nav" aria-label="Navegación principal">
    @foreach (config('club.navegacion') as $ruta => [$icono, $texto, $patron])
      @php $activo = request()->routeIs($patron); @endphp
      <a href="{{ route($ruta) }}"
         class="encabezado__nav-item{{ $activo ? ' encabezado__nav-item--activo' : '' }}"
         @if ($activo) aria-current="page" @endif>{{ $texto }}</a>
    @endforeach
  </nav>

  <div class="encabezado__acciones">
    <a class="encabezado__icono" href="{{ route('eventos') }}" aria-label="Ver próximos eventos">
      <i class="bi bi-bell" aria-hidden="true"></i>
    </a>
    <a class="encabezado__icono" href="{{ route('acceso') }}" aria-label="Acceso de usuarios">
      <i class="bi bi-person" aria-hidden="true"></i>
    </a>

      <button type="button"
              class="encabezado__icono"
              id="btn-tema"
              aria-label="Cambiar a modo claro"
              aria-pressed="false"
              title="Cambiar a modo claro">
        <i class="bi bi-sun" id="icono-tema" aria-hidden="true"></i>
      </button>
  </div>
</header>
