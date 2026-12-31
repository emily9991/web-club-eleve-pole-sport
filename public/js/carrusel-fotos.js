document.querySelectorAll('.carrusel-fotos').forEach((c) => {
  const pista = c.querySelector('.carrusel-fotos__pista');
  const items = [...pista.children];
  const caja = c.querySelector('.carrusel-fotos__puntos');
  const visor = c.querySelector('dialog');
  const grande = visor.querySelector('img');
  let actual = 0;

  const puntos = items.map((_, i) => {
    const p = document.createElement('button');
    p.type = 'button';
    p.textContent = '●';
    p.setAttribute('aria-label', 'Ver foto ' + (i + 1));
    p.onclick = () => pista.scrollTo({ left: i * pista.clientWidth, behavior: 'smooth' });
    caja.append(p);
    return p;
  });

  const marcar = () => {
    const i = Math.round(pista.scrollLeft / pista.clientWidth);
    puntos.forEach((p, n) => p.setAttribute('aria-current', n === i));
  };
  pista.addEventListener('scroll', marcar);
  marcar();

  const mostrar = (i) => {
    actual = (i + items.length) % items.length;
    const img = items[actual].querySelector('img');
    grande.src = img.src;
    grande.alt = img.alt;
  };
  items.forEach((item, i) => item.onclick = () => { mostrar(i); visor.showModal(); });
  visor.querySelectorAll('[data-paso]').forEach((b) => b.onclick = () => mostrar(actual + Number(b.dataset.paso)));
  visor.querySelector('[data-cerrar]').onclick = () => visor.close();
});
