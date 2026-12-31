@extends('layouts.app')

@section('titulo', 'Quiénes somos | Club Elevé')
@section('descripcion', 'Naturaleza jurídica, marco estatutario y enfoque deportivo de Club Deportivo Elevé Pole Club en Bogotá D.C.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Quiénes somos</h1>
  <p class="menu-pagina__intro">
    Somos <strong>Club Deportivo Elevé Pole Club</strong>, un organismo deportivo de derecho privado, sin ánimo de lucro, con domicilio en Bogotá D.C., constituido para fomentar, proteger, apoyar y patrocinar la práctica del Pole Sport, la recreación y el aprovechamiento del tiempo libre.
  </p>

  <article class="legal-bloque">
    <h2>Marco deportivo y gobernanza</h2>
    <p>
      Nos regimos por la Ley 181 de 1995, el Decreto Ley 1228 de 1995 y nuestro Estatuto (aprobado el 22 de diciembre de 2024), operando en coordinación con el reconocimiento deportivo del IDRD y bajo inspección, control y vigilancia del Ministerio del Deporte. El Pole Sports cuenta con vinculación al Sistema Nacional del Deporte mediante la Resolución 000910 del 21 de octubre de 2024.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>Estructura y colores oficiales</h2>
    <p>
      Nuestra estructura funcional contempla Asamblea de Afiliados, Comité Ejecutivo (Órgano de Administración), Revisor Fiscal (Control) y Comisión Disciplinaria (Disciplina). Nuestros colores deportivos oficiales son verde menta, azul turquesa, turquesa claro y anaranjado.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>Disciplinas y afiliación</h2>
    <p>
      Impulsamos modalidades como <a href="{{ route('disciplinas') }}">Pole Sport, Pole Art, Telas aéreas, Péndulo y Aro aéreo</a>, con enfoque de género y buena gobernanza. Revisa <a href="{{ route('afiliarte') }}">Cómo afiliarte</a> o escríbenos a
      <a href="mailto:{{ config('club.correo', 'elevepoleclub@gmail.com') }}">{{ config('club.correo', 'elevepoleclub@gmail.com') }}</a>.
    </p>
  </article>
</section>
@endsection
