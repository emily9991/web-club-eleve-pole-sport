@php($items = [
  ['2025', 'Festival Distrito A', 'Festival de deportes alternativos del IDRD, con enfoque social y de inclusión. La fundación gestionó la participación sin costo de inscripción.', '90 atletas', 'distrito-a-2025'],
  ['2025', 'Primer Nacional APS World League Colombia', 'Certamen clasificatorio de pole sport y disciplinas aéreas con puntaje internacional, avalado por la Pro-Federación Colombiana y POSA.', '130 atletas convocados', 'nacional-aps-2025'],
  ['2026', 'Primer Festival de Verano', 'La fundación gestionó la organización y convocatoria, con participación gratuita. 22 competidores pertenecen al proyecto de tejido social del Castillo de las Artes, barrio Santa Fe.', '155 competidores', null],
  ['2026', 'Segundo Nacional APS World League Colombia', 'Entre 2025 y 2026 han competido 80 atletas nacionales en el circuito APS.', 'Semilleros · Ciclo olímpico', null],
])
<section class="ficha__seccion" aria-labelledby="participaciones-titulo">
  <h2 id="participaciones-titulo">Nuestra participación</h2>
  <p>El club colabora como staff, de la mano de la Fundación Pole Ser.</p>
  @foreach (array_reverse($items) as [$anio, $nombre, $texto, $dato, $album])
    <div class="ficha__seccion--caja" style="margin-bottom:16px">
      <p><strong>{{ $anio }}</strong> · {{ $dato }}</p>
      <h3>{{ $nombre }}</h3>
      <p>{{ $texto }}</p>
      @if ($album)
        <a href="{{ route('galeria', ['categoria' => $album]) }}#galeria-grid"
           aria-label="Ver fotos de {{ $nombre }}"
           style="display:inline-block;padding:10px 18px;border:1px solid var(--color-secundario);border-radius:999px;color:var(--color-secundario);font-weight:600">Ver fotos</a>
      @endif
    </div>
  @endforeach
</section>
