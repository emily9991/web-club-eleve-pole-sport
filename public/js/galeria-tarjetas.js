document.querySelectorAll('.galeria__tarjeta').forEach((tarjeta) => {
  const pista = tarjeta.querySelector('.galeria__pista');
  const contador = tarjeta.querySelector('.galeria__contador');
  if (!contador) return;
  const total = pista.children.length;
  const mover = (paso) => {
    const actual = Math.round(pista.scrollLeft / pista.clientWidth);
    pista.scrollTo({ left: ((actual + paso + total) % total) * pista.clientWidth });
  };
  tarjeta.querySelector('.galeria__flecha--izq').addEventListener('click', () => mover(-1));
  tarjeta.querySelector('.galeria__flecha--der').addEventListener('click', () => mover(1));
  pista.addEventListener('scroll', () => {
    contador.textContent = `${Math.round(pista.scrollLeft / pista.clientWidth) + 1} / ${total}`;
  });
});
