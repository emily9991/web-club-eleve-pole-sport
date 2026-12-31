<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear cuenta administrativa con llave | Club Elevé</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="/css/variables.css">
<link rel="stylesheet" href="/css/componentes.css">
<link rel="stylesheet" href="/css/registro.css">

<link rel="stylesheet" href="/css/estilos.css">
<style>
  .llave-page {
    min-height: 100vh;
    background: #041211;
    color: #e6f7f5;
    padding: 2rem 1.25rem;
  }
  .llave-card {
    max-width: 720px;
    margin: 0 auto;
    background: #081e1c;
    border: 1px solid rgba(79, 209, 197, 0.22);
    border-radius: 22px;
    padding: 2rem;
  }
  .llave-card input,
  .llave-card select,
  .llave-card textarea {
    width: 100%;
    padding: 0.85rem 1rem;
    border-radius: 14px;
    background: #071918 !important;
    color: #e6f7f5 !important;
    border: 1px solid rgba(79, 209, 197, 0.28) !important;
    box-sizing: border-box;
  }
  .llave-card input::placeholder {
    color: rgba(230, 247, 245, 0.55);
  }
  .llave-card button[type="submit"] {
    width: 100%;
    margin-top: 1rem;
    padding: 0.9rem 1.5rem;
    border-radius: 999px !important;
    background: #f59e0b !important;
    color: #061413 !important;
    font-weight: 700;
    border: none !important;
    cursor: pointer;
  }
</style>


<style>
  .registro-aislado .registro-aislado__input,
  .llave-card input,
  .llave-card select,
  .llave-card textarea {
    width: 100%;
    padding: 0.85rem 1rem;
    border-radius: 14px;
    background: var(--bg-card, #102725) !important;
    color: var(--texto, #e8fbfc) !important;
    border: 1px solid var(--borde-input, rgba(92, 225, 230, 0.32)) !important;
    box-sizing: border-box;
  }
  .llave-card button[type="submit"].btn-club--primario {
    width: 100%;
    margin-top: 0.75rem;
  }
</style>


<style id="eleve-llave-inputs-fix">
  body.llave-page form label {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
    color: #e8fbfc;
    font-weight: 600;
    margin-bottom: 0.95rem;
  }
  body.llave-page form input,
  body.llave-page form input[type="text"],
  body.llave-page form input[type="email"],
  body.llave-page form input[type="password"],
  body.llave-page form select,
  body.llave-page form textarea {
    appearance: none !important;
    -webkit-appearance: none !important;
    width: 100% !important;
    display: block !important;
    padding: 0.85rem 1.05rem !important;
    border-radius: 14px !important;
    background-color: #071918 !important;
    background: #071918 !important;
    color: #e8fbfc !important;
    border: 1px solid rgba(92, 225, 230, 0.35) !important;
    box-sizing: border-box !important;
    outline: none !important;
  }
  body.llave-page form input::placeholder {
    color: rgba(232, 251, 252, 0.5) !important;
  }
  body.llave-page form input:focus {
    border-color: #ff9900 !important;
    box-shadow: 0 0 0 2px rgba(255, 153, 0, 0.22) !important;
  }
</style>

</head>
<body style="font-family:system-ui,sans-serif;background:#081716;color:#eef6f5;padding:2rem;" class="llave-page">
  <main style="max-width:520px;margin:0 auto;background:#0e2422;padding:1.5rem;border-radius:12px;">
    <h1 style="margin-top:0;">Crear cuenta administrativa</h1>
    <p style="opacity:.85;">Ingresa la llave/credencial generada por el Super Admin para activar tu cuenta.</p>

    @if ($errors->any())
      <div style="background:#4a171e;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.llave.store') }}" style="display:grid;gap:.75rem;">
      @csrf
      <label>Llave o credencial de invitación
        <input name="llave" value="{{ old('llave') }}" required placeholder="ELV-..."  class="registro-aislado__input">
      </label>
      <label>Nombre completo
        <input name="name" value="{{ old('name') }}" required  class="registro-aislado__input">
      </label>
      <label>Correo electrónico
        <input type="email" name="email" value="{{ old('email') }}" required  class="registro-aislado__input">
      </label>
      <label>Documento de identidad (CC)
        <input name="documento_identidad" value="{{ old('documento_identidad') }}"  class="registro-aislado__input">
      </label>
      <label>Contraseña
        <input type="password" name="password" required  class="registro-aislado__input">
      </label>
      <label>Confirmar contraseña
        <input type="password" name="password_confirmation" required  class="registro-aislado__input">
      </label>
      <button type="submit" class="btn-club btn-club--primario" style="padding:.75rem;cursor:pointer;">Crear cuenta administrativa</button>
    </form>
      <div style="margin-top:1.1rem;display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a href="/admin/login" class="btn-club btn-club--enlace">← Volver a Acceso administrativo</a>
      </div>

  </main>
</body>
</html>
