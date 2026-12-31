@extends('layouts.app')

@section('titulo', 'Menores de edad | Club Elevé')
@section('descripcion', 'Requisitos de autorización, uso de imagen y referencia normativa sobre habeas data de menores en Club Deportivo Elevé Pole Club.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Menores de edad</h1>
  <p class="menu-pagina__intro">
    Lineamientos de afiliación, publicación de imagen y protección de datos personales (habeas data) para niños, niñas y adolescentes vinculados a <strong>Club Deportivo Elevé Pole Club</strong>.
  </p>

  <article class="legal-bloque">
    <h2>1. Autorización previa y afiliación</h2>
    <p>
      De acuerdo con el Estatuto del club y el principio de prevalencia de los derechos de la niñez y la adolescencia, las solicitudes de admisión, participación o transferencia de deportistas menores de 18 años requieren la firma y autorización previa, expresa e informada de su padre, madre o representante legal.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>2. Qué se pide para publicar a un menor en internet (Colombia)</h2>
    <p>
      Bajo la Ley 1581 de 2012 y los criterios de habeas data aplicables en Colombia, las fotografías y videos identificables constituyen datos personales. Antes de difundir contenido en el sitio web, galerías o canales oficiales, el club exige:
    </p>
    <ul>
      <li>Identificación del menor (nombre y edad) y del representante legal (nombre, documento, parentesco y canal de contacto).</li>
      <li>Finalidad específica (difusión deportiva, eventos o galerías), alcance de identificación y vigencia del consentimiento.</li>
      <li>Carácter facultativo de responder sobre datos sensibles o de menores y respaldo verificable de la autorización.</li>
      <li>Minimización de exposición: evitar publicar documentos, direcciones, teléfonos o geolocalización innecesaria.</li>
    </ul>
  </article>

  <article class="legal-bloque">
    <h2>3. Referencia internacional sobre menores y habeas data</h2>
    <p>
      Como marco de referencia en privacidad digital, distintas jurisdicciones refuerzan la protección reforzada y el consentimiento parental:
    </p>
    <ul>
      <li><strong>Unión Europea (RGPD, Art. 8):</strong> regla general de 16 años para consentir servicios digitales (con margen estatal hasta 13 años); por debajo se requiere autorización verificable de quien ejerza patria potestad o tutela.</li>
      <li><strong>Estados Unidos (COPPA):</strong> exige consentimiento parental verificable antes de recopilar o divulgar información personal de menores de 13 años en servicios en línea dirigidos a ellos.</li>
      <li><strong>América Latina (referencia comparativa, p. ej. LGPD):</strong> exige interés superior del menor y consentimiento específico e informado de padres o tutores legales conforme a cada ley nacional.</li>
    </ul>
  </article>

  <article class="legal-bloque">
    <h2>4. Formatos editables para llenar, firmar y enviar</h2>
    <p>
      Descarga el PDF editable correspondiente, complétalo, fírmalo y haz clic en <strong>Enviar</strong> para remitir la constancia al club:
    </p>
    <ul>
      <li>
        <a href="{{ asset('docs/autorizacion-menores-colombia.pdf') }}" download>
          Autorización de menores — Normas de Colombia (PDF editable)
        </a>
      </li>
      <li>
        <a href="{{ asset('docs/anexo-internacional-menores.pdf') }}" download>
          Anexo internacional de consentimiento parental (PDF editable)
        </a>
      </li>
    </ul>

    @if (session('estado_menores'))
      <p role="status">{{ session('estado_menores') }}</p>
    @endif

    @if ($errors->any())
      <ul role="alert">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form class="menores-form" action="{{ route('menores.enviar') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="menores-archivo">
        <label class="btn-club btn-club--secundario" for="documento_firmado">Seleccionar archivo</label>
        <input class="menores-archivo__input" id="documento_firmado" name="documento_firmado" type="file" accept=".pdf,.jpg,.jpeg,.png" required>
        <span class="menores-archivo__nombre" id="nombre-archivo-menores">Ningún archivo seleccionado</span>
      </div>

      <div class="menores-acciones">
        <button class="btn-club btn-club--primario" type="submit">Enviar</button>
        <a class="btn-club btn-club--enlace" href="mailto:{{ config('club.correo', 'elevepoleclub@gmail.com') }}?subject=Autorizaci%C3%B3n%20menor%20de%20edad%20firmada">
          Enviar por correo
        </a>
      </div>
    </form>
  </article>

  <article class="legal-bloque">
    <h2>5. Revocatoria, retiro de imagen y contacto</h2>
    <p>
      El representante legal puede solicitar en cualquier momento la rectificación, actualización, revocatoria o retiro de fotografías o videos escribiendo a
      <a href="mailto:{{ config('club.correo', 'elevepoleclub@gmail.com') }}">{{ config('club.correo', 'elevepoleclub@gmail.com') }}</a>,
      desde <a href="{{ route('contacto') }}">Contactos</a>, o revisando <a href="{{ route('privacidad') }}">Privacidad y tratamiento de datos</a> y <a href="{{ route('terminos') }}">Términos y condiciones</a>.
    </p>
  </article>
</section>

<script>
  (function () {
    const input = document.getElementById('documento_firmado');
    const label = document.getElementById('nombre-archivo-menores');
    if (!input || !label) return;
    input.addEventListener('change', function () {
      label.textContent = input.files && input.files.length
        ? input.files[0].name
        : 'Ningún archivo seleccionado';
    });
  })();
</script>
@endsection
