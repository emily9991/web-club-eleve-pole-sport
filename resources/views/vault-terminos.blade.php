@extends('layouts.app')

@section('titulo', 'Términos del Vault de competencia | Club Elevé')
@section('descripcion', 'Condiciones de carga de fotos y videos, habeas data y solicitud de retiro.')

@section('contenido')
<section class="menu-pagina" style="max-width:820px;margin:0 auto 6rem;">
  <h1 class="menu-pagina__titulo">Términos del Vault de competencia</h1>
  <p class="menu-pagina__intro">
    Al subir fotos o videos al Vault de competencia de <strong>Club Deportivo Elevé Pole Club</strong>, aceptas las siguientes condiciones.
  </p>

  <div class="legal-bloque">
    <h2>1. Carga en internet y alcance</h2>
    <p>
      Reconoces que los archivos cargados se transmiten y almacenan en infraestructura digital conectada a internet para revisión técnica, archivo deportivo y gestión del club.
    </p>
  </div>

  <div class="legal-bloque">
    <h2>2. Derechos sobre el contenido</h2>
    <p>
      Declaras ser titular o contar con autorización expresa de las personas que aparecen (incluidos terceros y representantes legales en casos de menores). Mediante la aceptación, otorgas al club una licencia de uso o cesión (no exclusiva o exclusiva, según el acuerdo o convocatoria aplicable) para fines deportivos, archivo, evaluación técnica y difusión institucional.
    </p>
  </div>

  <div class="legal-bloque">
    <h2>3. Habeas data y protección de datos</h2>
    <p>
      El tratamiento de datos personales e imagen se rige por la Ley 1581 de 2012 (Colombia) y la <a href="{{ url('/privacidad') }}">Política de privacidad y tratamiento de datos</a>.
    </p>
  </div>

  <div class="legal-bloque">
    <h2>4. Solicitud de retiro o eliminación</h2>
    <p>
      Puedes solicitar la revisión o baja de un archivo mediante comunicación expresa enviada a
      <a href="mailto:elevepoleclub@gmail.com">elevepoleclub@gmail.com</a> indicando:
    </p>
    <ul>
      <li>Nombre completo y correo/nickname de la cuenta.</li>
      <li>Nombre, fecha o referencia del archivo a retirar.</li>
      <li>Documento de identidad (o acreditación de representante legal si aplica).</li>
    </ul>
  </div>

  <div style="margin-top:1.5rem;">
    <a class="btn-club btn-club--secundario" href="{{ route('panel.usuario') }}">Volver a Mi cuenta</a>
  </div>
</section>
@endsection
