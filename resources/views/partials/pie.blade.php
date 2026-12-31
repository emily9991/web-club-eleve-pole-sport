<footer class="pie">
  <p class="pie__nombre">Club Deportivo Elevé Pole Club</p>
  <ul class="pie__lista">
    <li><a href="{{ route('afiliarte') }}">Cómo afiliarte <span aria-hidden="true">→</span></a></li>
    <li><a href="{{ route('contacto') }}">Contactos <span aria-hidden="true">→</span></a></li>
    <li><a href="{{ route('quienes-somos') }}">Quiénes somos <span aria-hidden="true">→</span></a></li>
    <li><a href="{{ route('terminos') }}">Términos y condiciones <span aria-hidden="true">→</span></a></li>
    <li><a href="{{ route('privacidad') }}">Privacidad y tratamiento de datos</a></li>
    <li><a href="{{ route('vault.terminos') }}">Términos del Vault de competencia</a></li>
  </ul>
  <a class="pie__correo" href="mailto:elevepoleclub@gmail.com">elevepoleclub@gmail.com</a>
  <p class="pie__derechos">&copy; {{ date('Y') }} Club Deportivo Elevé Pole Club</p>
</footer>
