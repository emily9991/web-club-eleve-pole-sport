@php
  $lista = \App\Models\Evento::orderByDesc('fecha_inicio')->orderByDesc('id')->get()->filter(fn ($i) => $i->puedeGestionar(auth()->user()));
  $e = $lista->firstWhere('id', (int) request('editar'));
@endphp
<h2>1. Eventos</h2>
@foreach ($errors->all() as $error) <p role="alert">✗ {{ $error }}</p> @endforeach
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.eventos.guardar', $e?->id) }}" style="display:grid;gap:.75rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
  @csrf
  @foreach (['nombre' => 'Nombre *', 'descripcion' => 'Descripción corta *', 'lugar' => 'Lugar *', 'enlace_inscripcion' => 'Enlace de inscripción', 'enlace_externo' => 'Enlace externo (https://…)', 'enlace_texto' => 'Texto del enlace externo'] as $c => $n)
    <label>{{ $n }} <input class="admin-input" name="{{ $c }}" value="{{ old($c, $e?->$c) }}"></label>
  @endforeach
  <label>Tipo * <select class="admin-input" name="tipo">
    @foreach (['Competencia', 'Invitación', 'Nacional', 'Mundial'] as $t) <option @selected(old('tipo', $e?->tipo) === $t)>{{ $t }}</option> @endforeach
  </select></label>
  <label>Fecha de inicio * <input class="admin-input" type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $e?->fecha_inicio?->format('Y-m-d')) }}"></label>
  <label>Fecha final <input class="admin-input" type="date" name="fecha_fin" value="{{ old('fecha_fin', $e?->fecha_fin?->format('Y-m-d')) }}"></label>
  @foreach (['convocatoria' => 'Convocatoria', 'requisitos' => 'Requisitos', 'reglamento' => 'Reglamento'] as $c => $n)
    <label>{{ $n }} <textarea class="admin-input" name="{{ $c }}" rows="3">{{ old($c, $e?->$c) }}</textarea></label>
  @endforeach
  <label>Afiche <input class="admin-input" type="file" name="afiche" accept="image/jpeg,image/png,image/webp"></label>
  <label>Fotos para la galería (máx. 10) <input class="admin-input" type="file" name="fotos[]" multiple accept="image/jpeg,image/png,image/webp"></label>
  <label><input type="checkbox" name="inscripciones_abiertas" value="1" @checked(old('inscripciones_abiertas', $e?->inscripciones_abiertas))> Inscripciones abiertas</label>
  <button class="btn-club btn-club--accion" type="submit" name="accion" value="guardar">Guardar cambios</button>
  <button class="btn-club btn-club--primario" type="submit" name="accion" value="publicar">Guardar y publicar</button>
</form>
@include('admin.partials.vista-evento')
@if ($lista->isNotEmpty())
  <h3 style="margin-top:1.5rem;">{{ auth()->user()->admin_role === 'super_admin' ? 'Todos los eventos' : 'Mis eventos' }}</h3>
@endif
@foreach ($lista as $item)
  <div style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;margin-top:.75rem;">
    <span>{{ $item->fecha_texto }} · <strong>{{ $item->nombre }}</strong> · {{ $item->publicado ? 'Visible en el sitio' : 'No visible' }}</span>
    @if ($item->slug) <a class="btn-club btn-club--enlace" href="{{ route('evento', $item) }}" target="_blank">Vista previa</a> @endif
    <a class="btn-club btn-club--enlace" href="{{ route('admin.panel', ['tab' => 'tarjetas', 'editar' => $item->id]) }}">Editar</a>
    <form method="POST" action="{{ route('admin.eventos.publicar', $item->id) }}">@csrf
      <button class="btn-club btn-club--accion">{{ $item->publicado ? 'Ocultar' : 'Publicar / mostrar' }}</button></form>
    <form method="POST" action="{{ route('admin.eventos.eliminar', $item->id) }}" onsubmit="return confirm('¿Eliminar este evento? No se puede deshacer.')">@csrf @method('DELETE')
      <button class="btn-club btn-club--enlace">Eliminar</button></form>
  </div>
@endforeach
