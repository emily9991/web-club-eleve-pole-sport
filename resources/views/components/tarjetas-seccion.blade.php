@if ($tarjetas->isNotEmpty())
  @once
    @push('estilos')
      <link rel="stylesheet" href="{{ asset('css/tarjeta-club.css') }}">
    @endpush
  @endonce
  <section class="tarjetas-club" aria-label="Novedades del club">
    @foreach ($tarjetas as $tarjeta)
      <x-tarjeta-club :tarjeta="$tarjeta" />
    @endforeach
  </section>
@endif
