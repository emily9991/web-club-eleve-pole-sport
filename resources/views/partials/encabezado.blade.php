<header class="encabezado">
  <a class="encabezado__logo" href="{{ route('inicio') }}" aria-label="Club Elevé, ir al inicio">
    <img src="{{ asset('img/general/Logo_Eleve.webp') }}" alt="Club Elevé" class="encabezado__logo-img" width="223" height="112">
  </a>

  <a class="encabezado__icono" href="{{ route('eventos') }}" aria-label="Ver próximos eventos">
    <i class="bi bi-bell" aria-hidden="true"></i>
  </a>

  <button class="encabezado__icono encabezado__menu-btn" type="button"
          aria-label="Abrir menú" aria-expanded="false" aria-controls="menu-panel">
    <i class="bi bi-list" aria-hidden="true"></i>
  </button>

  <nav id="menu-panel" class="menu-panel" aria-label="Menú secundario" hidden>
    <a href="{{ route('inicio') }}">Sobre el club</a>
    <a href="{{ route('contacto') }}">Contacto</a>
  </nav>
</header>
