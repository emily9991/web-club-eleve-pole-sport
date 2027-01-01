<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/themes/dark.css">
<style>
  input[type="file"]::file-selector-button { margin-right:.75rem; padding:.5rem 1.1rem; border:0; border-radius:999px; background:#98E8C1; color:#061413; font-weight:700; cursor:pointer; }
  .flatpickr-calendar, .flatpickr-months .flatpickr-month, .flatpickr-weekdays, span.flatpickr-weekday, .flatpickr-monthDropdown-months { background:#0b201e !important; }
  .flatpickr-day.selected, .flatpickr-day.selected:hover { background:#98E8C1; border-color:#98E8C1; color:#061413; }
  .flatpickr-day.today { border-color:#4fd1c5; }
</style>

<h3 style="margin-top:1.5rem;">Vista previa antes de publicar</h3>
<iframe scrolling="no" id="vista-evento" title="Vista previa de la tarjeta" sandbox="allow-same-origin" style="width:100%;height:320px;border:1px solid var(--borde);border-radius:12px;"></iframe>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/l10n/es.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const marco = document.getElementById('vista-evento');
  const form = document.querySelector('form[action*="admin/eventos/guardar"]');
  let caja, espera, turno = 0;
  const ajustar = () => { marco.style.height = marco.contentDocument.body.scrollHeight + 'px'; };

  const pintar = async () => {
    if (!caja) return;
    const mio = ++turno;
    const datos = new FormData(form);
    datos.delete('afiche'); datos.delete('fotos[]');
    datos.set('id', '{{ $e?->id }}');
    const afiche = form.elements.afiche.files[0] || ({{ $e?->afiche ? 'true' : 'false' }} ? null : form.elements['fotos[]'].files[0]);
    if (afiche) datos.set('con_afiche', '1');
    const r = await fetch('{{ route('admin.eventos.previa') }}', { method: 'POST', body: datos });
    if (mio !== turno) return;
    if (!r.ok) { caja.textContent = 'No se pudo generar la vista previa. Recarga la página.'; return; }
    caja.innerHTML = await r.text();
    const img = caja.querySelector('img');
    if (img && afiche) img.src = URL.createObjectURL(afiche);
    caja.querySelectorAll('img').forEach((i) => { i.loading = 'eager'; i.onload = ajustar; });
    ajustar();
  };

  const preparar = async () => {
    const pagina = await (await fetch('{{ route('eventos') }}')).text();
    const sitio = new DOMParser().parseFromString(pagina, 'text/html');
    const estilos = [...sitio.querySelectorAll('link[rel="stylesheet"], style')].map((x) => x.outerHTML).join('');
    const atributos = (el) => [...el.attributes].map((a) => `${a.name}="${a.value.replace(/"/g, '&quot;')}"`).join(' ');
    marco.onload = () => { caja = marco.contentDocument.getElementById('caja'); pintar(); };
    marco.srcdoc = `<!doctype html><html ${atributos(sitio.documentElement)}><head>${estilos}<style>body{padding:1rem!important;margin:0;min-height:0!important}a{pointer-events:none}</style></head><body><section class="eventos"><div class="eventos__lista" id="caja"></div></section></body></html>`;
  };

  const programar = () => { clearTimeout(espera); espera = setTimeout(pintar, 300); };
  form.addEventListener('input', programar);
  form.addEventListener('change', programar);
  if (window.flatpickr) flatpickr(form.querySelectorAll('input[type="date"]'), { locale: 'es', altInput: true, altFormat: 'j F, Y', dateFormat: 'Y-m-d', disableMobile: true });
  preparar();
});
</script>
