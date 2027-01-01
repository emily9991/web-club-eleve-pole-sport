<style>
  label:has(> input[type="file"]) { grid-column: span 2; flex: 1 1 320px; }
  input[type="file"].admin-input { width: 100%; }
  input[type="file"]::file-selector-button { margin-right: .75rem; padding: .5rem 1.1rem; border: 0; border-radius: 999px; background: #98E8C1; color: #061413; font-weight: 700; cursor: pointer; }
  input[type="file"]::file-selector-button:hover { background: #BDF3D8; }
</style>
<link rel="stylesheet" href="{{ asset('css/tarjeta-club.css') }}">
<div id="vista-tarjeta" style="max-width:320px;margin:0 0 1rem;">
  <p id="vt-estado" aria-live="polite"></p>
  <p id="vt-aviso" hidden>No se pudo mostrar el archivo. Revisa el enlace.</p>
  <article class="tarjeta-club">
    <img id="vt-img" class="tarjeta-club__imagen" alt="" hidden>
    <video id="vt-video" class="tarjeta-club__imagen" controls preload="metadata" hidden></video>
    <div class="tarjeta-club__cuerpo">
      <h3 id="vt-titulo" class="tarjeta-club__titulo"></h3>
      <p id="vt-sub" class="tarjeta-club__texto"></p>
      <a id="vt-doc" class="tarjeta-club__boton" target="_blank" rel="noopener" hidden>Ver documento</a>
      <span id="vt-boton" class="tarjeta-club__boton"></span>
    </div>
  </article>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const el = (id) => document.getElementById(id);
  const seccion = el('vista-tarjeta').closest('section');
  const img = el('vt-img'), video = el('vt-video'), doc = el('vt-doc');
  let actual = null;
  img.onerror = video.onerror = (e) => { e.target.hidden = true; el('vt-aviso').hidden = false; };

  const pintar = (form) => {
    const valor = (n) => (form.elements[n]?.value || '').trim();
    const donde = valor('seccion') || form.querySelector('.admin-badge')?.textContent.trim() || '';
    el('vt-estado').textContent = `Vista previa ${donde}: sin guardar`;
    el('vt-titulo').textContent = valor('titulo') || 'Título de la tarjeta';
    el('vt-sub').textContent = valor('subtitulo');
    el('vt-boton').textContent = valor('cta_texto');
    el('vt-boton').hidden = !(valor('cta_texto') && valor('cta_url'));

    const archivo = form.elements.archivo?.files[0];
    const enlace = valor('imagen_url') || form.dataset.imagen || '';
    const clave = archivo ? archivo.name + archivo.size + archivo.lastModified : enlace;
    if (clave === actual) return;
    actual = clave;

    const url = archivo ? URL.createObjectURL(archivo) : enlace;
    const nombre = (archivo ? archivo.name : enlace).split('?')[0];
    const esVideo = /\.(mp4|webm)$/i.test(nombre);
    const esDoc = /\.(pdf|docx|xlsx|pptx)$/i.test(nombre);
    el('vt-aviso').hidden = true;
    img.hidden = !url || esVideo || esDoc;
    video.hidden = !url || !esVideo;
    doc.hidden = !url || !esDoc;
    if (!img.hidden) img.src = url;
    if (!video.hidden) video.src = url;
    if (!doc.hidden) doc.href = url;
  };

  const formularios = seccion.querySelectorAll('form');
  formularios.forEach((f) => ['input', 'change', 'focusin'].forEach((ev) => f.addEventListener(ev, () => pintar(f))));
  pintar(formularios[0]);
});
</script>
