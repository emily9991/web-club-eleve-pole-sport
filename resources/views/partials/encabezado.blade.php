<header class="encabezado">
  <a class="encabezado__logo" href="{{ route('inicio') }}" aria-label="Club Elevé, ir al inicio">
    <img src="{{ asset('img/general/Logo_Eleve.webp') }}" alt="" class="encabezado__logo-img" width="223" height="112">
  </a>

  <div class="encabezado__acciones">
    <a class="encabezado__icono" href="{{ route('eventos') }}" aria-label="Ver próximos eventos">
      <i class="bi bi-bell" aria-hidden="true"></i>
    </a>
    <a class="encabezado__icono" href="{{ route('acceso') }}" aria-label="Acceso de usuarios">
      <i class="bi bi-person" aria-hidden="true"></i>
    </a>
  </div>
</header>
