<section class="stats" aria-label="El club en cifras">
  @foreach (config('club.indicadores') as $indicador)
    <div class="stats__item">
      <span class="stats__numero">{{ $indicador['numero'] }}</span>
      <span class="stats__label">{{ $indicador['etiqueta'] }}</span>
    </div>
  @endforeach
</section>
