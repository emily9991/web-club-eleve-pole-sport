@extends('layouts.app')

@section('titulo', 'Menores de edad | Club Elevé')
@section('descripcion', 'Requisitos de autorización para atletas menores de edad en Club Elevé.')

@section('contenido')
<section class="menu-pagina">
  <h1 class="menu-pagina__titulo">Registro de menores de edad</h1>

  <h2>Autorización de un adulto responsable</h2>
  <p>Para registrarse en la plataforma, una persona menor de edad deberá descargar el formulario de autorización y contar con la autorización expresa de su madre, padre o representante legal mayor de edad.</p>

  <h2>¿Qué debe incluir?</h2>
  <ul>
    <li>Nombre completo del adulto responsable.</li>
    <li>Firma digital del adulto responsable.</li>
    <li>Número de su propia cédula de identidad.</li>
    <li>Número de celular del adulto responsable.</li>
    <li>Datos del atleta menor de edad: nombre completo, fecha de nacimiento y documento de identidad, si corresponde.</li>
  </ul>

  <p><a href="{{ route('menu') }}">Volver al menú</a></p>
</section>
@endsection
