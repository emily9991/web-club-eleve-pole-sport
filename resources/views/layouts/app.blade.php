<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="@yield('descripcion', 'Club Elevé: comunidad de pole sport de alto rendimiento en Colombia. Conoce a nuestras atletas, eventos y galería.')">
  <title>@yield('titulo', 'Club Elevé | Pole Sport Colombia')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Orden importa: variables primero -->
  <link href="{{ asset('css/variables.css') }}" rel="stylesheet">
  <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
  <link href="{{ asset('css/componentes.css') }}" rel="stylesheet">
  <link href="{{ asset('css/escritorio.css') }}" rel="stylesheet">
  @stack('estilos')
  @include('partials.clarity')
</head>
<body>

  @include('partials.encabezado')

  <main id="contenido">
    @yield('contenido')
  </main>

  @include('partials.pie')

  @include('partials.nav-inferior')
  @include('partials.whatsapp')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')

<script>
(function () {
  const btn = document.getElementById('btn-tema');
  const icon = document.getElementById('icono-tema');
  if (!btn) return;
  const aplicar = (esClaro) => {
    if (esClaro) {
      document.documentElement.setAttribute('data-tema', 'claro');
      btn.setAttribute('aria-pressed', 'true');
      btn.setAttribute('aria-label', 'Cambiar a modo oscuro');
      btn.title = 'Cambiar a modo oscuro';
      if (icon) icon.className = 'bi bi-moon-stars';
    } else {
      document.documentElement.removeAttribute('data-tema');
      btn.setAttribute('aria-pressed', 'false');
      btn.setAttribute('aria-label', 'Cambiar a modo claro');
      btn.title = 'Cambiar a modo claro';
      if (icon) icon.className = 'bi bi-sun';
    }
  };
  let esClaro = false;
  try { esClaro = localStorage.getItem('eleve_tema') === 'claro'; } catch (e) {}
  aplicar(esClaro);
  btn.addEventListener('click', () => {
    esClaro = document.documentElement.getAttribute('data-tema') !== 'claro';
    try { localStorage.setItem('eleve_tema', esClaro ? 'claro' : 'oscuro'); } catch (e) {}
    aplicar(esClaro);
  });
})();
</script>

</body>
</html>
