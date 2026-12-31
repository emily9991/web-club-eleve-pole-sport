
<style>
  .admin-login-page input[type="email"],
  .admin-login-page input[type="password"],
  .admin-login-page input[type="text"] {
    width: 100%;
    padding: 0.85rem 1rem;
    border-radius: 14px;
    background: #071918 !important;
    color: #e6f7f5 !important;
    border: 1px solid rgba(79, 209, 197, 0.25) !important;
    box-sizing: border-box;
  }
  .admin-login-page button[type="submit"] {
    width: 100%;
    padding: 0.9rem 1.4rem;
    border-radius: 999px !important;
    background: #f59e0b !important;
    color: #061413 !important;
    font-weight: 700;
    border: none !important;
    cursor: pointer;
  }
  .admin-login-page a[href*="llave"],
  .admin-login-page .btn-llave {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.85rem 1.6rem;
    border-radius: 999px !important;
    background: #071b19 !important;
    color: #2dd4bf !important;
    border: 1px solid rgba(45, 212, 191, 0.35) !important;
    font-weight: 700;
    text-decoration: none;
  }
</style>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Acceso administrativo | Club Elevé</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

<style id="eleve-admin-autofill-dark">
  input[type="email"],
  input[type="password"],
  input[type="text"],
  input:-webkit-autofill,
  input:-webkit-autofill:hover,
  input:-webkit-autofill:focus,
  input:-webkit-autofill:active {
    background-color: #071918 !important;
    -webkit-box-shadow: 0 0 0 1000px #071918 inset !important;
    box-shadow: 0 0 0 1000px #071918 inset !important;
    -webkit-text-fill-color: #e8fbfc !important;
    color: #e8fbfc !important;
    caret-color: #e8fbfc !important;
    border-color: rgba(92, 225, 230, 0.35) !important;
    transition: background-color 99999s ease-out 0s;
  }
</style>

</head>
<body class="admin-login-page" style="font-family:system-ui,sans-serif;background:#081716;color:#eef6f5;padding:2rem;">
  <main style="max-width:860px;margin:0 auto;">
    <p style="margin:0;opacity:.75;">Club Deportivo Elevé Pole Club</p>
    <h1 style="margin:.25rem 0 1.25rem;">Acceso administrativo</h1>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
      <section style="background:#0e2422;padding:1.5rem;border-radius:12px;border:1px solid #244844;">
        <h2 style="margin-top:0;">Iniciar sesión admin</h2>
        <p style="opacity:.85;">Ingresa con tu cuenta de Super Admin, Co-Admin u Operador.</p>

        @if ($errors->any())
          <div style="background:#4a171e;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" style="display:grid;gap:.75rem;">
          @csrf
          <label>Correo electrónico
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" style="width:100%;padding:.6rem;">
          </label>
          <label>Contraseña
            <input type="password" name="password" required autocomplete="current-password" style="width:100%;padding:.6rem;">
          </label>
          <button type="submit" style="padding:.75rem;cursor:pointer;">Entrar al panel admin</button>
        </form>
      </section>

      <section style="background:#0e2422;padding:1.5rem;border-radius:12px;border:1px solid #244844;display:flex;flex-direction:column;justify-content:space-between;">
        <div>
          <h2 style="margin-top:0;">Crear cuenta con llave</h2>
          <p style="opacity:.85;">
            ¿Te invitaron al equipo administrativo? Usa la llave o credencial de un solo uso generada por el Super Admin para crear tu cuenta.
          </p>
        </div>
        <div style="margin-top:1rem;">
          <a href="{{ route('admin.llave.registro') }}" style="display:inline-block;padding:.75rem 1rem;background:#f59e0b;color:#081716;font-weight:700;border-radius:8px;text-decoration:none;">
            Crear cuenta con llave
          </a>
        </div>
      </section>
    </div>

    <p style="margin-top:1.5rem;">
      <a href="{{ url('/acceso/administrativo') }}" style="color:#eef6f5;opacity:.8;">← Volver a Acceso</a>
    </p>
  </main>
</body>
</html>
