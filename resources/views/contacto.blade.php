@extends('layouts.app')

@section('titulo', 'Contacto | Club Elevé')
@section('descripcion', 'Escríbenos para resolver tus dudas sobre afiliación, eventos y alianzas con Club Elevé, comunidad de pole sport en Colombia.')

@section('contenido')
  <section class="contacto">
    <header class="contacto__hero">
      <h1 class="contacto__titulo">Contacto</h1>
      <p class="contacto__intro">¿Tienes dudas sobre afiliación, eventos o alianzas? Escríbenos.</p>

      @if (config('club.whatsapp'))
        <a class="contacto__whatsapp"
           href="https://wa.me/{{ preg_replace('/\D/', '', config('club.whatsapp')) }}"
           target="_blank" rel="noopener"
           aria-label="Escribir al club por WhatsApp (se abre en otra pestaña)">
          Escribir por WhatsApp
        </a>
      @endif
    </header>

    <section class="contacto__canales" aria-labelledby="canales-titulo">
      <h2 id="canales-titulo" class="contacto__subtitulo">Canales de contacto</h2>
      <ul class="contacto__lista">
        <li>
          Correo:
          <a href="mailto:{{ config('mail.destino_contacto') }}">{{ config('mail.destino_contacto') }}</a>
        </li>
      </ul>
    </section>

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

    <h2 class="contacto__subtitulo">Escríbenos</h2>
    <form class="contacto__form" method="post" action="{{ route('contacto.enviar') }}" novalidate>
      @csrf

      <div class="contacto__campo">
        <label for="nombre" class="contacto__label">Nombre</label>
        <input type="text" id="nombre" name="nombre" class="contacto__input"
               value="{{ old('nombre') }}" autocomplete="name" required
               aria-invalid="{{ $errors->has('nombre') ? 'true' : 'false' }}"
               @error('nombre') aria-describedby="nombre-error" @enderror>
        @error('nombre')
          <p class="contacto__error" id="nombre-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      <div class="contacto__campo">
        <label for="email" class="contacto__label">Correo electrónico</label>
        <input type="email" id="email" name="email" class="contacto__input"
               value="{{ old('email') }}" autocomplete="email" required
               aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
               @error('email') aria-describedby="email-error" @enderror>
        @error('email')
          <p class="contacto__error" id="email-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      <div class="contacto__campo">
        <label for="telefono" class="contacto__label">Teléfono (opcional)</label>
        <input type="tel" id="telefono" name="telefono" class="contacto__input"
               value="{{ old('telefono') }}" autocomplete="tel"
               aria-invalid="{{ $errors->has('telefono') ? 'true' : 'false' }}"
               @error('telefono') aria-describedby="telefono-error" @enderror>
        @error('telefono')
          <p class="contacto__error" id="telefono-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      <div class="contacto__campo">
        <label for="tipo_consulta" class="contacto__label">Tipo de consulta</label>
        <select id="tipo_consulta" name="tipo_consulta" class="contacto__input" required
                aria-invalid="{{ $errors->has('tipo_consulta') ? 'true' : 'false' }}"
                @error('tipo_consulta') aria-describedby="tipo_consulta-error" @enderror>
          <option value="">Selecciona una opción</option>
          @foreach (config('club.tipos_consulta') as $clave => $nombre)
            <option value="{{ $clave }}" @selected(old('tipo_consulta') === $clave)>{{ $nombre }}</option>
          @endforeach
        </select>
        @error('tipo_consulta')
          <p class="contacto__error" id="tipo_consulta-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      @if (config('club.sedes'))
        <div class="contacto__campo">
          <label for="sede" class="contacto__label">Sede (opcional)</label>
          <select id="sede" name="sede" class="contacto__input">
            <option value="">Sin preferencia</option>
            @foreach (config('club.sedes') as $clave => $nombre)
              <option value="{{ $clave }}" @selected(old('sede') === $clave)>{{ $nombre }}</option>
            @endforeach
          </select>
        </div>
      @endif

      <div class="contacto__campo">
        <label for="asunto" class="contacto__label">Asunto (opcional)</label>
        <input type="text" id="asunto" name="asunto" class="contacto__input"
               value="{{ old('asunto') }}" maxlength="150"
               aria-invalid="{{ $errors->has('asunto') ? 'true' : 'false' }}"
               @error('asunto') aria-describedby="asunto-error" @enderror>
        @error('asunto')
          <p class="contacto__error" id="asunto-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      <div class="contacto__campo">
        <label for="mensaje" class="contacto__label">Mensaje</label>
        <textarea id="mensaje" name="mensaje" class="contacto__input contacto__input--area"
                  rows="5" required
                  aria-invalid="{{ $errors->has('mensaje') ? 'true' : 'false' }}"
                  @error('mensaje') aria-describedby="mensaje-error" @enderror>{{ old('mensaje') }}</textarea>
        @error('mensaje')
          <p class="contacto__error" id="mensaje-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      <div class="contacto__campo contacto__campo--check">
        <input type="checkbox" id="consentimiento" name="consentimiento" value="1"
               @checked(old('consentimiento')) required
               aria-invalid="{{ $errors->has('consentimiento') ? 'true' : 'false' }}"
               @error('consentimiento') aria-describedby="consentimiento-error" @enderror>
        <label for="consentimiento" class="contacto__label">
          Autorizo el tratamiento de mis datos personales para que el club responda mi consulta, conforme a la Ley 1581 de 2012.
        </label>
        @error('consentimiento')
          <p class="contacto__error" id="consentimiento-error"><span aria-hidden="true">✗</span> {{ $message }}</p>
        @enderror
      </div>

      <div class="contacto__campo contacto__campo--check">
        <input type="checkbox" id="acepta_avisos" name="acepta_avisos"
               value="1" @checked(old('acepta_avisos'))>
        <label for="acepta_avisos" class="contacto__label">
          (Opcional) Quiero recibir invitaciones a competencias y eventos del club.
        </label>
      </div>
      <p><a href="{{ route('privacidad') }}">Leer la política de privacidad</a></p>

      <div style="position:absolute;left:-9999px;" aria-hidden="true">
        <label for="sitio_web">No llenar este campo</label>
        <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
      </div>

      <button type="submit" class="contacto__boton">Enviar mensaje</button>
    </form>

    @if (config('club.sedes'))
      <section class="contacto__sedes" aria-labelledby="sedes-titulo">
        <h2 id="sedes-titulo" class="contacto__subtitulo">Nuestras sedes</h2>
        <ul class="contacto__lista">
          @foreach (config('club.sedes') as $nombre)
            <li>{{ $nombre }}</li>
          @endforeach
        </ul>
      </section>
    @endif

    <section class="contacto__cta" aria-labelledby="cta-titulo">
      <h2 id="cta-titulo" class="contacto__subtitulo">Mira lo que viene</h2>
      <p>Conoce las próximas convocatorias y eventos del club.</p>
      <a class="contacto__boton" href="{{ route('eventos') }}">Ver eventos</a>
    </section>
  </section>
@endsection

@push('scripts')
  <script src="{{ asset('js/validaciones.js') }}"></script>
@endpush

@push('estilos')
  <link href="{{ asset('css/contacto.css') }}" rel="stylesheet">
@endpush
