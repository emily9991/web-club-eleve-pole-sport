@extends('layouts.app')

@section('titulo', 'Cómo afiliarte | Club Elevé')
@section('descripcion', 'Requisitos y pasos para afiliarte al Club Deportivo Elevé Pole Club.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Cómo afiliarte</h1>
  <p class="menu-pagina__intro">Nos alegra tu interés en hacer parte de nuestra comunidad deportiva.</p>

  <p>En el Club Deportivo Elevé Pole Club promovemos el Pole Sport como una disciplina que fomenta la fuerza, la disciplina, la expresión corporal y el crecimiento deportivo de nuestros atletas. Para que el Comité Ejecutivo pueda evaluar y aprobar tu solicitud de ingreso, estos son los requisitos establecidos en nuestros estatutos.</p>

  <h2>Requisitos de admisión</h2>
  <p>Debes presentar una petición escrita con esta información:</p>
  <ul>
    <li>Nombres y apellidos completos del solicitante.</li>
    <li>Tipo y número de documento de identificación.</li>
    <li>Dirección de residencia.</li>
    <li>Día, mes, año y lugar de nacimiento.</li>
    <li>Deporte que practica.</li>
  </ul>
  <p>Además, el solicitante deberá:</p>
  <ul>
    <li>Manifestar de manera expresa su compromiso de participación deportiva en los programas y actividades del deporte organizado y del Plan Nacional del Deporte.</li>
    <li>Aceptar y someterse a las normas establecidas en la Ley 181 de 1995, el Decreto Ley 1228 de 1995 y demás disposiciones legales, estatutarias y reglamentarias aplicables.</li>
    <li>Presentar su documento de identificación.</li>
    <li>Presentar el certificado de afiliación al sistema de seguridad social.</li>
    <li>Presentar el certificado médico sobre salud en general y aptitud físico-deportiva.</li>
    <li>Si ya estaba afiliado a otro club, presentar la autorización de transferencia expedida por el órgano de administración de ese club.</li>
    <li>Declarar la aceptación de las normas antidopaje del Código Mundial Antidopaje, los estándares internacionales, la Convención Internacional contra el Dopaje en el Deporte y el reglamento antidopaje de la federación deportiva correspondiente.</li>
    <li>Cancelar la cuota de afiliación establecida por la asamblea de afiliados, si es del caso.</li>
  </ul>

  <h2>Mensualidad de sostenimiento</h2>
  <p>El valor de la mensualidad es de $20.000 COP, destinada a apoyar el desarrollo de las actividades del club y generar beneficios para los afiliados. Una vez se firme la resolución correspondiente, se comunicarán las fechas de pago y el procedimiento de recaudo.</p>

  <h2>Cómo completar el proceso</h2>
  <p>Diligencia la Resolución de Afiliación y envíala junto con tu solicitud. Cuando recibamos la documentación completa, el Comité Ejecutivo evaluará tu solicitud y te informaremos el resultado.</p>

  @if (file_exists(public_path('docs/resolucion-afiliacion.pdf')))
    <p><a href="{{ asset('docs/resolucion-afiliacion.pdf') }}" download>Descargar la Resolución de Afiliación (PDF)</a></p>
  @endif

  <h2>¿Tienes dudas?</h2>
  <p>Escríbenos a <a href="mailto:elevepoleclub@gmail.com">elevepoleclub@gmail.com</a>.</p>
</section>
@endsection
