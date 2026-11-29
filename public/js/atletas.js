document.addEventListener('DOMContentLoaded', () => {
  const botones = document.querySelectorAll('.atletas__filtro');
  const tarjetas = document.querySelectorAll('.card-atleta');
  const buscador = document.getElementById('atletas-buscar');
  const estado = document.getElementById('atletas-estado');
  const sinResultados = document.getElementById('atletas-sin-resultados');

  let categoria = 'todos';

  const normalizar = (t) =>
    t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

  function aplicar() {
    const texto = normalizar(buscador ? buscador.value : '');
    let visibles = 0;

    tarjetas.forEach((tarjeta) => {
      const nombre = normalizar(tarjeta.querySelector('.card-atleta__nombre').textContent);
      const okCategoria = categoria === 'todos' || tarjeta.dataset.categoria === categoria;
      const okTexto = nombre.includes(texto);
      const mostrar = okCategoria && okTexto;
      tarjeta.hidden = !mostrar;
      if (mostrar) visibles++;
    });

    if (sinResultados) sinResultados.hidden = visibles !== 0;
    estado.textContent = visibles + (visibles === 1 ? ' atleta mostrada' : ' atletas mostradas');
  }

  botones.forEach((boton) => {
    boton.addEventListener('click', () => {
      categoria = boton.dataset.categoria;
      botones.forEach((b) => {
        const activo = b === boton;
        b.classList.toggle('atletas__filtro--activo', activo);
        b.setAttribute('aria-pressed', activo ? 'true' : 'false');
      });
      aplicar();
    });
  });

  if (buscador) buscador.addEventListener('input', aplicar);
});
