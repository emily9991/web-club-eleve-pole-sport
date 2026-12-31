<section class="historia">
  <h2>Lo que hemos hecho</h2>
  @foreach (collect(config('historias'))->sortByDesc('orden') as $slug => $h)
    <a class="historia__tarjeta" href="{{ route('historia', $slug) }}">
      <strong>{{ $h['titulo'] }}</strong>
      <span>{{ $h['fecha'] }}</span>
      <span>Ver fotos y detalles →</span>
    </a>
  @endforeach
</section>
