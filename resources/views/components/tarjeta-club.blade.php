@props(['tarjeta'])
@php
  $url = (string) $tarjeta->cta_url;
  $segura = \Illuminate\Support\Str::startsWith($url, ['/', '#', 'https://', 'http://']);
@endphp
<article class="tarjeta-club">
  @if ($tarjeta->imagen_url)
    @php $tipo = strtolower(pathinfo(parse_url($tarjeta->imagen_url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)); @endphp
    @if (in_array($tipo, ['mp4', 'webm']))
      <video class="tarjeta-club__imagen" src="{{ $tarjeta->imagen_url }}" controls preload="metadata"></video>
    @elseif (in_array($tipo, ['pdf', 'docx', 'xlsx', 'pptx']))
      <a class="tarjeta-club__boton" style="margin:1rem 1rem 0;align-self:flex-start;" href="{{ $tarjeta->imagen_url }}" target="_blank" rel="noopener">Ver documento</a>
    @else
      <img class="tarjeta-club__imagen" src="{{ $tarjeta->imagen_url }}" alt="" loading="lazy">
    @endif
  @endif
  <div class="tarjeta-club__cuerpo">
    <h3 class="tarjeta-club__titulo">{{ $tarjeta->titulo }}</h3>
    @if ($tarjeta->subtitulo)
      <p class="tarjeta-club__texto">{{ $tarjeta->subtitulo }}</p>
    @endif
    @if ($tarjeta->cta_texto && $segura)
      <a class="tarjeta-club__boton" href="{{ $url }}">{{ $tarjeta->cta_texto }}</a>
    @endif
  </div>
</article>
