(function () {
  const lightbox = document.getElementById('lightbox');
  if (!lightbox) return;

  const img = lightbox.querySelector('.lightbox__imagen');
  const cerrarBtn = lightbox.querySelector('.lightbox__cerrar');
  let origen = null;

  function abrir(item) {
    origen = item;
    img.src = item.dataset.src;
    img.alt = item.dataset.alt || '';
    lightbox.hidden = false;
    cerrarBtn.focus();
  }

  function cerrar() {
    lightbox.hidden = true;
    img.src = '';
    if (origen) origen.focus();
  }

  document.querySelectorAll('.galeria__item').forEach((item) => {
    item.addEventListener('click', () => abrir(item));
  });

  cerrarBtn.addEventListener('click', cerrar);
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) cerrar();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !lightbox.hidden) cerrar();
  });
})();
