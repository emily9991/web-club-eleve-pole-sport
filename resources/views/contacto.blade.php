@extends('layouts.app')

@section('titulo', 'Contacto | Club Elevé')

@section('contenido')
  <section class="contacto">
    <h1 class="contacto__titulo">Contacto</h1>

    @if (session('exito'))
      <div class="contacto__exito" role="status">
        <span aria-hidden="true">✓</span> ¡Gracias! Recibimos tu mensaje.
      </div>
    @endif

    @if ($errors->any())
      <div class="contacto__errores" role="alert">
        <p>Por favor corrige lo siguiente:</p>
        <ul>
          @foreach ($errors->all() as $error)
            <li><span aria-hidden="true">✗</span> {{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form class="contacto__form" method="post" action="{{ route('contacto.enviar') }}" novalidate>
      @csrf

      <div class="contacto__campo">
        <label for="nombre" class="contacto__label">Nombre</label>
        <input type="text" id="nombre" name="nombre" class="contacto__input"
               value="{{ old('nombre') }}" autocomplete="name" required>
      </div>

      <div class="contacto__campo">
        <label for="email" class="contacto__label">Correo electrónico</label>
        <input type="email" id="email" name="email" class="contacto__input"
               value="{{ old('email') }}" autocomplete="email" required>
      </div>

      <div class="contacto__campo">
        <label for="telefono" class="contacto__label">Teléfono (opcional)</label>
        <input type="tel" id="telefono" name="telefono" class="contacto__input"
               value="{{ old('telefono') }}" autocomplete="tel">
      </div>

      <div class="contacto__campo">
        <label for="mensaje" class="contacto__label">Mensaje</label>
        <textarea id="mensaje" name="mensaje" class="contacto__input contacto__input--area"
                  rows="5" required>{{ old('mensaje') }}</textarea>
      </div>

      <div style="position:absolute;left:-9999px;" aria-hidden="true">
        <label for="sitio_web">No llenar este campo</label>
        <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
      </div>

      <button type="submit" class="contacto__boton">Enviar mensaje</button>
    </form>
  </section>
@endsection

@push('scripts')
  <script src="{{ asset('js/validaciones.js') }}"></script>
@endpush

@push('estilos')
  <link href="{{ asset('css/contacto.css') }}" rel="stylesheet">
@endpush
