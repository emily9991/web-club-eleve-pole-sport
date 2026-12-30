<section class="stats stats--tarjeta" aria-label="El club en cifras">
  @foreach ($cifras as $cifra)
    <div class="stats__item">
      <span class="stats__numero">{{ $cifra['numero'] }}</span>
      <span class="stats__label">{{ $cifra['etiqueta'] }}</span>
    </div>
  @endforeach
</section>
