@props(['atleta', 'detalle' => false])
@php $categoria = config('club.categorias.' . $atleta->categoria, $atleta->categoria); @endphp

<a href="{{ route('atleta', $atleta->slug) }}" class="card-atleta" data-categoria="{{ $atleta->categoria }}" aria-label="Ver perfil de {{ $atleta->nombre }}">
  @if ($detalle)
    <div class="card-atleta__media">
      @if ($atleta->foto_portada)
        <img src="{{ \App\Support\Media::url($atleta->foto_portada) }}" style="object-position: {{ $atleta->foto_posicion ?? '50% 50%' }}"
             alt="{{ $atleta->nombre }}, atleta de pole sport"
             class="card-atleta__foto" loading="lazy">
      @else
        <div class="card-atleta__foto card-atleta__foto--vacia" role="img"
             aria-label="{{ $atleta->nombre }}, foto pendiente"></div>
      @endif

      @if ($atleta->posicion)
        <span class="card-atleta__posicion"><span class="visually-hidden">Puesto </span>#{{ $atleta->posicion }}</span>
      @endif

      <div class="card-atleta__pie-imagen">
        <span class="card-atleta__categoria"><span class="card-atleta__punto" aria-hidden="true"></span>{{ $categoria }}</span>
        @if ($atleta->medalla)
          <span class="card-atleta__medalla">{{ $atleta->medalla }}</span>
        @endif
      </div>
    </div>

    <div class="card-atleta__cuerpo">
      <h3 class="card-atleta__nombre">{{ $atleta->nombre }}</h3>
      <p class="card-atleta__descripcion">{{ $atleta->descripcion }}</p>
      @if ($atleta->cita)
        <p class="card-atleta__cita">“{{ $atleta->cita }}”</p>
      @endif
      <div class="card-atleta__datos">
        <span class="card-atleta__puntaje-label">Puntaje
          @if ($atleta->puntaje)<strong>{{ number_format($atleta->puntaje, 2, ',', '.') }} pts</strong>@endif
        </span>
        <span class="card-atleta__estado">✓ {{ $atleta->estado }}</span>
      </div>
      <span class="card-atleta__ver">Ver perfil →</span>
    </div>
  @else
    @if ($atleta->foto_portada)
      <img src="{{ \App\Support\Media::url($atleta->foto_portada) }}" style="object-position: {{ $atleta->foto_posicion ?? '50% 50%' }}"
           alt="{{ $atleta->nombre }}, atleta de pole sport"
           class="card-atleta__foto" loading="lazy">
    @else
      <div class="card-atleta__foto card-atleta__foto--vacia" role="img"
           aria-label="{{ $atleta->nombre }}, foto pendiente"></div>
    @endif
    <h3 class="card-atleta__nombre">{{ $atleta->nombre }}</h3>
    <span class="card-atleta__badge">{{ $atleta->estado }}</span>
  @endif
</a>
