<section class="cuadro-honor" aria-labelledby="cuadro-honor-titulo">
  <p class="destacadas__kicker">Cuadro de honor</p>
  <h2 id="cuadro-honor-titulo" class="destacadas__titulo">Atletas destacadas</h2>
  <p class="destacadas__subtitulo">Conoce a las atletas del Club Elevé, su disciplina y trayectoria.</p>

  <ol class="cuadro-honor__lista">
    @forelse ($atletas as $atleta)
      @php $categoria = config('club.categorias.' . $atleta->categoria, $atleta->categoria); @endphp
      <li>
        <a class="destacada" href="{{ route('atleta', $atleta) }}"
           aria-label="Ver perfil de {{ $atleta->nombre }}">
          @if ($atleta->foto_portada)
            <img class="destacada__foto" src="{{ \App\Support\Media::url($atleta->foto_portada) }}" style="object-position: {{ $atleta->foto_posicion ?? '50% 50%' }}"
                 alt="{{ $atleta->nombre }}, atleta de pole sport" width="110" height="147" loading="lazy">
          @else
            <span class="destacada__foto destacada__foto--vacia" role="img"
                  aria-label="{{ $atleta->nombre }}, foto pendiente"></span>
          @endif
          <span class="destacada__datos">
            <span class="destacada__categoria">{{ $categoria }}</span>
            <span class="destacada__nombre">{{ $atleta->nombre }}</span>
            @if ($atleta->cita)
              <span class="destacada__cita">“{{ $atleta->cita }}”</span>
            @endif
            @if ($atleta->puntaje)
              <span class="destacada__puntaje">Puntaje: {{ number_format($atleta->puntaje, 2, ',', '.') }} pts</span>
            @endif
          </span>
        </a>
      </li>
    @empty
      <li class="cuadro-honor__vacio">Pronto publicaremos a nuestras atletas destacadas.</li>
    @endforelse
  </ol>

  <a href="{{ route('atletas') }}" class="cuadro-honor__ver-todas">Ver todas las atletas</a>
</section>
