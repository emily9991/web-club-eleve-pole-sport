@props(['atleta', 'detalle' => false])

<a href="{{ route('atleta', $atleta->slug) }}" class="card-atleta" data-categoria="{{ $atleta->categoria }}" aria-label="Ver perfil de {{ $atleta->nombre }}">
  @if ($atleta->foto_portada)
    <img src="{{ asset('storage/' . $atleta->foto_portada) }}"
         alt="{{ $atleta->nombre }}, atleta de pole sport"
         class="card-atleta__foto" loading="lazy">
  @else
    <div class="card-atleta__foto card-atleta__foto--vacia" role="img"
         aria-label="{{ $atleta->nombre }}, foto pendiente"></div>
  @endif

  @if ($detalle)
    <span class="card-atleta__badge">✓ {{ $atleta->estado }}</span>
    <h3 class="card-atleta__nombre">{{ $atleta->nombre }}</h3>
    <p class="card-atleta__descripcion">{{ $atleta->descripcion }}</p>
  @else
    <h3 class="card-atleta__nombre">{{ $atleta->nombre }}</h3>
    <span class="card-atleta__badge">{{ $atleta->estado }}</span>
  @endif
</a>
