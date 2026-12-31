<footer class="pie">
  <p class="pie__nombre">Club Deportivo Elevé Pole Club</p>
  <ul class="pie__lista">
    <li><a href="{{ route('afiliarte') }}">Cómo afiliarte <span aria-hidden="true">→</span></a></li>
    <li><a href="{{ route('contacto') }}">Contactos <span aria-hidden="true">→</span></a></li>
    <li><span>Información del club (próximamente)</span></li>
    <li><span>Términos y condiciones (próximamente)</span></li>
    <li><a href="{{ route('privacidad') }}">Privacidad y tratamiento de datos</a></li>
  </ul>
  <a class="pie__correo" href="mailto:elevepoleclub@gmail.com">elevepoleclub@gmail.com</a>
  <p class="pie__derechos">&copy; {{ date('Y') }} Club Deportivo Elevé Pole Club</p>
</footer>
