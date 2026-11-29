<section class="cuadro-honor" aria-labelledby="cuadro-honor-titulo">
  <h2 id="cuadro-honor-titulo" class="cuadro-honor__titulo">Cuadro de honor</h2>
  <ol class="cuadro-honor__lista">
    @forelse ($atletas as $atleta)
      <li class="cuadro-honor__item">
        <a class="cuadro-honor__enlace" href="{{ route('atleta', $atleta) }}"
           aria-label="Ver perfil de {{ $atleta->nombre }}">
          @if ($atleta->foto_portada)
            <img class="cuadro-honor__foto" src="{{ asset('storage/' . $atleta->foto_portada) }}"
                 alt="{{ $atleta->nombre }}, atleta de pole sport" width="72" height="72" loading="lazy">
          @else
            <span class="cuadro-honor__foto cuadro-honor__foto--vacia" role="img"
                  aria-label="{{ $atleta->nombre }}, foto pendiente"></span>
          @endif
          <span class="cuadro-honor__datos">
            <span class="cuadro-honor__posicion">Puesto {{ $loop->iteration }}</span>
            <span class="cuadro-honor__nombre">{{ $atleta->nombre }}</span>
            <span class="cuadro-honor__logro">{{ $atleta->logro }}</span>
          </span>
          @if ($atleta->puntaje)
            <span class="cuadro-honor__puntaje">{{ number_format($atleta->puntaje, 2, ',', '.') }} <small>pts</small></span>
          @endif
        </a>
      </li>
    @empty
      <li class="cuadro-honor__vacio">Pronto publicaremos a nuestras atletas destacadas.</li>
    @endforelse
  </ol>
  <a href="{{ route('atletas') }}" class="cuadro-honor__ver-todas">Ver todas las atletas</a>
</section>
