@extends('layouts.app')

@section('titulo', 'Quiénes somos | Club Elevé')
@section('descripcion', 'Conoce la historia, misión, visión y enfoque deportivo de Club Deportivo Elevé Pole Club en Colombia.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Quiénes somos</h1>
  <p class="menu-pagina__intro">
    Somos <strong>Club Deportivo Elevé Pole Club</strong>, una comunidad dedicada al desarrollo del pole sport, pole art y disciplinas aéreas en Colombia.
  </p>

  <article class="legal-bloque">
    <h2>Nuestra identidad</h2>
    <p>
      Impulsamos la formación técnica, la expresión artística y el alto rendimiento de nuestros atletas, promoviendo espacios seguros, inclusivos y competitivos.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>Disciplinas y formación</h2>
    <p>
      Trabajamos modalidades como <a href="{{ route('disciplinas') }}">Pole Sport, Pole Art, Telas aéreas, Péndulo y Aro aéreo</a>, con acompañamiento progresivo y preparación alineada con estándares de competencia.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>Comunidad y eventos</h2>
    <p>
      Participamos en festivales, exhibiciones y competencias nacionales, fortaleciendo el trabajo en equipo de nuestras deportistas y cuerpos técnicos.
    </p>
  </article>

  <article class="legal-bloque">
    <h2>Afiliación y contacto</h2>
    <p>
      ¿Quieres sumarte al club? Revisa los pasos en <a href="{{ route('afiliarte') }}">Cómo afiliarte</a> o escríbenos a
      <a href="mailto:{{ config('club.correo', 'elevepoleclub@gmail.com') }}">{{ config('club.correo', 'elevepoleclub@gmail.com') }}</a>
      desde <a href="{{ route('contacto') }}">Contactos</a>.
    </p>
  </article>
</section>
@endsection
