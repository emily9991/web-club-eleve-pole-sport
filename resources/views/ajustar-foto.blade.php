<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Ajustar foto</title>
<style>body{font-family:sans-serif;max-width:700px;margin:20px auto}img{width:100%;object-fit:cover;display:block;margin-bottom:12px}input{width:100%}</style></head>
<body>
@php([$x, $y] = explode(' ', str_replace('%', '', $atleta->foto_posicion ?? '50% 50%')))
<h1>{{ $atleta->nombre }}</h1>
<form method="post">
  @csrf
  <label>Izquierda ↔ derecha <input type="range" name="x" min="0" max="100" value="{{ $x }}"></label>
  <label>Arriba ↕ abajo <input type="range" name="y" min="0" max="100" value="{{ $y }}"></label>
  <button>Guardar</button> {{ session('ok') }}
</form>
<p>Perfil</p>
<img src="{{ \App\Support\Media::url($atleta->foto_portada) }}" alt="" style="aspect-ratio:2.4">
<p>Tarjeta</p>
<img src="{{ \App\Support\Media::url($atleta->foto_portada) }}" alt="" style="aspect-ratio:1.12;max-width:360px">
<script>
const f = document.querySelector('form');
const ver = () => document.querySelectorAll('img').forEach(i => i.style.objectPosition = f.x.value + '% ' + f.y.value + '%');
f.addEventListener('input', ver); ver();
</script>
</body></html>
