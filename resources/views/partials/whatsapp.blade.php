@if (config('club.whatsapp'))
  <a class="whatsapp-flotante"
     href="https://wa.me/{{ config('club.whatsapp') }}?text={{ urlencode('Hola, quiero información sobre Club Elevé') }}"
     target="_blank" rel="noopener"
     aria-label="Escribir por WhatsApp al club (se abre en una pestaña nueva)">
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
  </a>
@endif
