<div id="vista-tarjeta" class="admin-preview__card" style="max-width:360px;margin:0 0 1rem;">
  <p id="vt-estado" aria-live="polite">Vista previa: tarjeta nueva, sin publicar</p>
  <img id="vt-img" alt="" hidden style="width:100%;height:180px;object-fit:cover;border-radius:12px;margin-top:.6rem;">
  <p id="vt-aviso" hidden style="margin-top:.6rem;">No se pudo cargar la imagen. Revisa el enlace.</p>
  <h3 id="vt-titulo" style="margin-top:.6rem;"></h3>
  <p id="vt-sub"></p>
  <span id="vt-boton" class="btn-club btn-club--primario" style="margin-top:.6rem;pointer-events:none;"></span>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const el = (id) => document.getElementById(id);
  const seccion = el('vista-tarjeta').closest('section');
  const img = el('vt-img');
  img.onerror = () => { img.hidden = true; el('vt-aviso').hidden = false; };

  const pintar = (form) => {
    const valor = (n) => (form.elements[n]?.value || '').trim();
    const esNueva = !form.elements.activa;
    const donde = valor('seccion') || form.querySelector('.admin-badge')?.textContent.trim();
    el('vt-estado').textContent = esNueva
      ? `Vista previa en ${donde}: tarjeta nueva, sin publicar`
      : `Vista previa en ${donde}: ${form.elements.activa.checked ? 'activa' : 'oculta'}, cambios sin guardar`;
    el('vt-titulo').textContent = valor('titulo') || 'Título de la tarjeta';
    el('vt-sub').textContent = valor('subtitulo');
    el('vt-boton').textContent = valor('cta_texto');
    el('vt-boton').style.display = valor('cta_texto') ? '' : 'none';

    const url = valor('imagen_url') || form.dataset.imagen || '';
    if (img.dataset.url !== url) {
      img.dataset.url = url;
      el('vt-aviso').hidden = true;
      img.hidden = !url;
      if (url) img.src = url;
    }
  };

  const formularios = seccion.querySelectorAll('form');
  formularios.forEach((f) => ['input', 'change', 'focusin'].forEach((ev) => f.addEventListener(ev, () => pintar(f))));
  pintar(formularios[0]);
});
</script>
