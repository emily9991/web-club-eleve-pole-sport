@extends('layouts.app')

@section('titulo', 'Acceso | Club Elevé')

@section('contenido')
<section class="menu-pagina">
  <h1>Acceso</h1>
  <p>El acceso para atletas y personal del club estará disponible próximamente.</p>
  <p><a href="{{ route('inicio') }}">Volver al inicio</a></p>
</section>
@endsection
