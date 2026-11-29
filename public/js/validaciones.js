const form = document.querySelector('.contacto__form');

form.addEventListener('submit', (e) => {
  const nombre = document.getElementById('nombre');
  const email = document.getElementById('email');
  const tipo = document.getElementById('tipo_consulta');
  const mensaje = document.getElementById('mensaje');
  const consentimiento = document.getElementById('consentimiento');
  let valido = true;

  [nombre, email, tipo, mensaje, consentimiento].forEach(campo => campo.setCustomValidity(''));

  if (!nombre.value.trim()) {
    nombre.setCustomValidity('El nombre es obligatorio.');
    valido = false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
    email.setCustomValidity('Ingresa un correo electrónico válido.');
    valido = false;
  }
  if (!tipo.value) {
    tipo.setCustomValidity('Elige el tipo de consulta.');
    valido = false;
  }
  if (mensaje.value.trim().length < 10) {
    mensaje.setCustomValidity('El mensaje es muy corto (mínimo 10 caracteres).');
    valido = false;
  }
  if (!consentimiento.checked) {
    consentimiento.setCustomValidity('Debes aceptar el tratamiento de tus datos personales.');
    valido = false;
  }

  if (!valido) {
    e.preventDefault();
    form.reportValidity();
  }
});
