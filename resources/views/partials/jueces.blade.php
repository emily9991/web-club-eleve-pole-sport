@php($jueces = \App\Models\Atleta::whereJsonContains('roles', 'Jueza')->orderBy('nombre')->get())

@if ($jueces->isNotEmpty())
  <section class="jueces" aria-labelledby="jueces-titulo">
    <h2 id="jueces-titulo">Jueces</h2>
    <div class="jueces__lista">
      @foreach ($jueces as $juez)
        <a class="jueces__tarjeta" href="{{ route('atleta', $juez) }}">
          @if ($juez->foto_juez)
            <img src="{{ \App\Support\Media::url($juez->foto_juez) }}" alt="" loading="lazy">
          @endif
          <span class="jueces__nombre">{{ $juez->nombre }}</span>
          <span class="jueces__rol">Jueza · Ver perfil →</span>
        </a>
      @endforeach
    </div>
  </section>
@endif
