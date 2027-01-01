@props(['evento'])

<div class="card-evento">
  <div class="card-evento__etiquetas">
    @if ($evento->inscripciones_abiertas)
      <span class="card-evento__badge card-evento__badge--info">✓ Inscripciones abiertas</span>
    @elseif ($evento->tipo !== 'Invitación')
      <span class="card-evento__badge card-evento__badge--cerrado">Inscripciones por confirmar</span>
    @else
      <span class="card-evento__badge card-evento__badge--info">✓ Participación libre</span>
    @endif
    <span class="card-evento__tipo">{{ $evento->tipo }}</span>
  </div>

  @if ($evento->afiche)
    <img src="{{ \App\Support\Media::url($evento->afiche) }}" alt="Afiche de {{ $evento->nombre }}" style="max-width:100%;border-radius:12px;" loading="lazy">
  @endif
  <h3 class="card-evento__nombre">{{ $evento->nombre }}</h3>
  <p class="card-evento__descripcion">{{ $evento->descripcion }}</p>

  <div class="card-evento__meta">
    <span class="card-evento__fecha">
      <span aria-hidden="true">📅</span>
      <span class="visually-hidden">Fecha:</span>
      {{ $evento->fecha_texto }}
    </span>
    <span class="card-evento__lugar">
      <span aria-hidden="true">📍</span>
      <span class="visually-hidden">Lugar:</span>
      {{ $evento->lugar }}
    </span>
  </div>

  @if ($evento->enlace_externo)
    <a class="card-evento__enlace" href="{{ $evento->enlace_externo }}" target="_blank" rel="noopener noreferrer">{{ $evento->enlace_texto ?: 'Más información' }}</a>
  @endif
  @if ($evento->slug)
    <a class="card-evento__enlace" href="{{ route('evento', $evento) }}"
       aria-label="Ver convocatoria de {{ $evento->nombre }}">Ver convocatoria</a>
  @endif
</div>
