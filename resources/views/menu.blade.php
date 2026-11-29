@extends('layouts.app')

@section('titulo', 'Menú | Club Elevé')

@section('contenido')
<section class="menu-pagina">
  <h1>Menú</h1>
  <ul class="menu-pagina__lista">
    <li><a href="{{ route('contacto') }}">Contactos</a></li>
    <li><span>Cómo afiliarte <small>(próximamente)</small></span></li>
    <li><span>Menores de edad <small>(próximamente)</small></span></li>
    <li><span>Términos y condiciones <small>(próximamente)</small></span></li>
  </ul>
</section>
@endsection
