@extends('layouts.app')

@section('titulo', 'Términos y condiciones | Club Elevé')
@section('descripcion', 'Términos y condiciones alineados con el Estatuto del Club Deportivo Elevé Pole Club y la normativa deportiva aplicable.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Términos y condiciones</h1>
  <p class="menu-pagina__intro">
    Condiciones generales de uso de este sitio web y de referencia estatutaria para <strong>Club Deportivo Elevé Pole Club</strong> (Bogotá D.C., Colombia).
  </p>

  <article class="legal-bloque">
    <h2>1. Identificación y marco normativo</h2>
    <p>
      El Club es un organismo deportivo de derecho privado, sin ánimo de lucro, con domicilio en Bogotá D.C., regido por la Ley 181 de 1995, el Decreto Ley 1228 de 1995 y su Estatuto (aprobado el 22 de diciembre de 2024). Contacto oficial:
      <a href="mailto:{{ config('club.correo', 'elevepoleclub@gmail.com') }}">{{ config('club.correo', 'elevepoleclub@gmail.com') }}</a>.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>2. Afiliación, salud y antidopaje</h2>
    <p>
      La admisión de afiliados deportistas está sujeta a validación del Órgano de Administración y a requisitos estatutarios como certificado médico de aptitud físico-deportiva, afiliación a seguridad social y compromiso de sujeción a las normas antidopaje y reglamentos deportivos aplicables.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>3. Menores de edad</h2>
    <p>
      Las solicitudes de admisión, participación o autorización de transferencia de deportistas menores de 18 años deben contar con la firma y autorización de su padre, madre o representante legal.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>4. Cuotas, no reembolso y mora</h2>
    <p>
      Conforme al régimen económico del Estatuto y al Decreto 2150 de 2017, los aportes y cuotas no son reembolsables ni generan reparto de utilidades o dividendos. El incumplimiento en el pago de compromisos económicos conlleva desafiliación automática, y su cumplimiento restablece la afiliación en los términos estatutarios.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>5. Disciplina, propiedad intelectual y privacidad</h2>
    <p>
      Las faltas disciplinarias se tramitan con debido proceso ante la Comisión Disciplinaria (salvo lo previsto para mora económica). Los contenidos del sitio pertenecen al Club o a sus titulares; consulta <a href="{{ route('privacidad') }}">Privacidad y tratamiento de datos</a> y <a href="{{ route('quienes-somos') }}">Quiénes somos</a>.
    </p>
  </article>
</section>
@endsection
