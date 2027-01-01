<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel Administrativo | Club Elevé</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif
  <style>
    :root {
      --fondo: #061413; color-scheme: dark;
      --tarjeta: #0b201e;
      --borde: #1f4440;
      --texto: #eef6f5;
      --muted: #C3D6D3;
      --ambar: #98E8C1;
      --ambar-hover: #BDF3D8;
      --teal: #4fd1c5;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, sans-serif;
      background: radial-gradient(circle at top, #0d2a27 0%, var(--fondo) 60%);
      color: var(--texto);
      min-height: 100vh;
      padding: 2rem 1.25rem 3.5rem;
    }
    .admin-wrap { max-width: 1080px; margin: 0 auto; }
    .admin-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
    }
    .admin-rol { margin: 0; color: var(--muted); font-size: 0.88rem; }
    .admin-titulo { margin: 0.2rem 0 0; font-size: clamp(1.75rem, 3.2vw, 2.35rem); font-weight: 800; }
    .admin-sec {
      margin-top: 1.35rem;
      background: linear-gradient(180deg, rgba(16, 44, 41, 0.9), var(--tarjeta));
      border: 1px solid var(--borde);
      border-radius: 20px;
      padding: 1.5rem;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.32);
    }
    .admin-sec h2 { margin: 0 0 1rem; font-size: 1.28rem; }
    .admin-grid-form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
      gap: 0.65rem;
      margin-bottom: 1.15rem;
      align-items: center;
    }
    .admin-fila {
      display: flex;
      gap: 0.55rem;
      flex-wrap: wrap;
      align-items: center;
      padding: 0.6rem 0;
      border-bottom: 1px solid rgba(31, 68, 64, 0.65);
    }
    .admin-fila:last-child { border-bottom: 0; }
    .admin-input, .admin-select {
      width: 100%;
      padding: 0.72rem 0.9rem;
      border-radius: 12px;
      border: 1px solid var(--borde);
      background: rgba(4, 15, 14, 0.88);
      color: var(--texto);
      font-size: 0.95rem;
      transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .admin-fila .admin-input { width: auto; flex: 1 1 150px; }
    .admin-input--num { width: 84px !important; flex: 0 0 84px !important; }
    .admin-input:focus, .admin-select:focus {
      outline: none;
      border-color: var(--ambar);
      box-shadow: 0 0 0 3px rgba(152, 232, 193, 0.2);
    }
    .admin-mod-fila {
      display: flex;
      gap: 0.85rem;
      align-items: center;
      margin-bottom: 0.6rem;
      flex-wrap: wrap;
    }
    .admin-check {
      display: inline-flex;
      align-items: center;
      gap: 0.55rem;
      min-width: 260px;
      cursor: pointer;
      font-weight: 600;
    }
    .admin-check input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: var(--ambar);
      cursor: pointer;
    }
    .btn-club {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      padding: 0.72rem 1.2rem;
      border-radius: 999px;
      font-weight: 700;
      font-size: 0.92rem;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid transparent;
      white-space: nowrap;
      transition: transform 0.15s ease, background-color 0.18s ease, border-color 0.18s ease;
    }
    .btn-club:active { transform: scale(0.98); }
    .btn-club--primario { background: var(--ambar); color: #061413; }
    .btn-club--primario:hover { background: var(--ambar-hover); }
    .btn-club--enlace {
      background: rgba(15, 44, 41, 0.78);
      color: var(--teal);
      border-color: #2b645e;
    }
    .btn-club--enlace:hover { border-color: var(--ambar); color: var(--texto); }
    .btn-club--accion {
      background: rgba(152, 232, 193, 0.14);
      color: #C9F7DF;
      border-color: rgba(152, 232, 193, 0.45);
    }
    .btn-club--accion:hover { background: var(--ambar); color: #061413; }
    .admin-alerta {
      background: rgba(18, 51, 48, 0.9);
      border: 1px solid #2b645e;
      padding: 0.85rem 1.1rem;
      border-radius: 14px;
      margin-bottom: 1rem;
    }
    .admin-llave-box {
      background: rgba(16, 61, 45, 0.85);
      border: 1px solid var(--ambar);
      padding: 0.9rem 1.1rem;
      border-radius: 14px;
      margin-bottom: 1rem;
    }
    .admin-badge {
      display: inline-block;
      padding: 0.22rem 0.65rem;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 700;
      background: rgba(79, 209, 197, 0.14);
      color: var(--teal);
      border: 1px solid rgba(79, 209, 197, 0.35);
    }
    .admin-mod-layout {
      display: grid;
      grid-template-columns: minmax(320px, 1.15fr) minmax(280px, 0.85fr);
      gap: 1.25rem;
      align-items: start;
    }
    @media (max-width: 860px) {
      .admin-mod-layout { grid-template-columns: 1fr; }
    }
    .admin-preview {
      background: rgba(4, 15, 14, 0.72);
      border: 1px solid var(--borde);
      border-radius: 16px;
      padding: 1.15rem;
    }
    .admin-preview__titulo {
      margin: 0 0 0.25rem;
      font-size: 1.02rem;
      color: var(--teal);
    }
    .admin-preview__sub {
      margin: 0 0 0.9rem;
      font-size: 0.84rem;
      color: var(--muted);
    }
    .admin-preview__tabs {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
      margin-bottom: 0.95rem;
    }
    .admin-preview__tab {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.58rem 0.8rem;
      border-radius: 12px;
      border: 1px solid rgba(31, 68, 64, 0.85);
      background: rgba(16, 44, 41, 0.65);
      font-size: 0.9rem;
    }
    .admin-preview__tab--borrador {
      border-style: dashed;
      border-color: var(--ambar);
      background: rgba(152, 232, 193, 0.12);
    }
    .admin-preview__tab--off { opacity: 0.45; text-decoration: line-through; }
    .admin-preview__card {
      border-radius: 14px;
      border: 1px dashed rgba(152, 232, 193, 0.55);
      background: rgba(11, 32, 30, 0.85);
      padding: 0.9rem;
    }
    .admin-preview__card h3 { margin: 0 0 0.35rem; font-size: 0.98rem; }
    .admin-preview__card p { margin: 0; font-size: 0.84rem; color: var(--muted); }
    .admin-mod-tabs {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1rem;
      flex-wrap: wrap;
    }
    .admin-mod-tab {
      padding: 0.55rem 1rem;
      border-radius: 999px;
      border: 1px solid var(--borde);
      background: rgba(6, 20, 19, 0.75);
      color: var(--muted);
      font-weight: 700;
      font-size: 0.88rem;
      cursor: pointer;
    }
    .admin-mod-tab.is-active {
      background: var(--ambar);
      color: #061413;
      border-color: var(--ambar);
    }
    .admin-builder-box {
      border: 1px solid rgba(31, 68, 64, 0.85);
      background: rgba(6, 20, 19, 0.65);
      border-radius: 16px;
      padding: 1rem;
      margin-bottom: 0.9rem;
      display: grid;
      gap: 0.65rem;
    }
    .admin-builder-box__titulo {
      margin: 0;
      font-size: 0.92rem;
      color: var(--teal);
      font-weight: 700;
    }
    .admin-bloques-preset {
      display: flex;
      gap: 0.45rem;
      flex-wrap: wrap;
    }
    .admin-bloque-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 0.75rem;
      border-radius: 12px;
      border: 1px dashed rgba(79, 209, 197, 0.45);
      background: rgba(16, 44, 41, 0.55);
      font-size: 0.84rem;
    }
  </style>
</head>
<body>
  <main class="admin-wrap">
    <header class="admin-header">
      <div>
        <p class="admin-rol">Rol: <span class="admin-badge">{{ auth()->user()->admin_role }}</span></p>
        <h1 class="admin-titulo">Panel Administrativo — Club Elevé</h1>
      </div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-club btn-club--enlace" type="submit">Cerrar sesión</button></form>
    </header>

    @if (session('estado_admin'))
      <div class="admin-alerta" role="status">{{ session('estado_admin') }}</div>
    @endif
    @if (session('llave_generada'))
      <div class="admin-llave-box">
        Llave generada (única vez): <code>{{ session('llave_generada') }}</code>
      </div>
    @endif

    <section class="admin-sec">
      @include('admin.partials.eventos')
    </section>

    @can('admin.panel-usuario.configurar')
    <section class="admin-sec" id="sec-modulos">
      <h2>2. Módulos visibles en /mi-cuenta</h2>

      <div class="admin-mod-layout">
        <div>
          <div class="admin-mod-tabs" role="tablist">
            <button type="button" class="admin-mod-tab is-active" data-mod-vista="ver">Ver módulos</button>
            <button type="button" class="admin-mod-tab" data-mod-vista="crear">Crear módulo</button>
          </div>

          <div id="vista-ver-modulos">
            <style>
              #form-crear-modulo input[type="file"] { width:100%; min-width:0; font-size:.75rem; padding:.5rem; }
              #form-crear-modulo input[type="file"]::file-selector-button { font-size:.75rem; padding:.3rem .7rem; margin-right:.4rem; }
              #form-crear-modulo label:has(input[type="file"]) { grid-column:1 / -1; }
            </style>
            <form method="POST" action="{{ route('admin.modulos.eliminar') }}" id="form-borrar-modulo">@csrf @method('DELETE')</form>
            <form method="POST" action="{{ route('admin.modulos.update') }}" id="form-modulos-existentes">
              @csrf @method('PATCH')
              @foreach ($modulos as $m)
                <div class="admin-mod-fila" data-modulo-row data-clave="{{ $m->clave }}" data-etiqueta="{{ $m->etiqueta }}">
                  <label class="admin-check">
                    <input type="checkbox" name="habilitados[]" value="{{ $m->clave }}" @checked($m->habilitado)>
                    <span>{{ $m->etiqueta }} ({{ $m->clave }})</span>
                  </label>
                  <input class="admin-input admin-input--num" type="number" name="ordenes[{{ $m->clave }}]" value="{{ $m->orden }}">
                  @unless (in_array($m->clave, ['camino', 'instructor', 'vault', 'agenda', 'configuracion']))
                    <button class="btn-club btn-club--enlace" type="submit" form="form-borrar-modulo" name="clave" value="{{ $m->clave }}" onclick="return confirm('¿Eliminar este módulo? No se puede deshacer.')">Eliminar</button>
                  @endunless
                </div>
              @endforeach
              <div style="margin-top:0.85rem;">
                <button class="btn-club btn-club--primario" type="submit">Guardar módulos</button>
              </div>
            </form>
          </div>

          <div id="vista-crear-modulo" style="display:none;">
            <form method="POST" action="{{ route('admin.modulos.store') }}" id="form-crear-modulo" enctype="multipart/form-data">
              @csrf
              <div class="admin-builder-box">
                <p class="admin-builder-box__titulo">Identidad y texto del módulo</p>
                <div class="admin-grid-form" style="margin-bottom:0;">
                  <input class="admin-input" id="nuevo-mod-etiqueta" name="etiqueta" placeholder="Nombre del módulo (ej. Nutrición)" required>
                  <input class="admin-input" id="nuevo-mod-clave" name="clave" placeholder="Clave (ej. nutricion)" pattern="[a-zA-Z0-9_-]+" oninput="this.value=this.value.toLowerCase().replace(/[^a-z0-9_-]+/g,'-')" required>
                  <label>Orden (menor sale primero) <input class="admin-input" id="nuevo-mod-orden" name="orden" type="number" value="6" min="0"></label>
                </div>
                <textarea class="admin-input" id="nuevo-mod-texto" name="texto" rows="3" placeholder="Texto que explique de qué trata este módulo en /mi-cuenta..."></textarea>
              </div>

              <div class="admin-builder-box">
                <p class="admin-builder-box__titulo">Tarjeta multimedia (imagen o video) y formulario predefinido</p>
                <div class="admin-grid-form" style="margin-bottom:0;">
                  <select class="admin-select" id="nuevo-mod-media-tipo" name="media_tipo">
                    <option value="imagen">Tarjeta con imagen</option>
                    <option value="video">Tarjeta con video</option>
                  </select>
                  <label>Foto, video o documento (máx. 50 MB) <input class="admin-input" type="file" name="archivo" accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.pdf,.docx" onchange="modArchivo(this)"></label>
                  <input type="hidden" id="nuevo-mod-media-url">
                  <script>
                    function modArchivo(i) {
                      const f = i.files[0], medio = f && /^(image|video)/.test(f.type);
                      const url = document.getElementById('nuevo-mod-media-url');
                      const tipo = document.getElementById('nuevo-mod-media-tipo');
                      document.getElementById('mod-archivo-vista').textContent = f && !medio ? 'Documento: ' + f.name : '';
                      tipo.value = f && f.type.startsWith('video') ? 'video' : 'imagen';
                      url.value = medio ? URL.createObjectURL(f) : '';
                      url.dispatchEvent(new Event('input'));
                    }
                  </script>
                  
                  <input class="admin-input" type="url" name="enlace" placeholder="Enlace (https://…)">
                  <input class="admin-input" name="enlace_texto" placeholder="Texto del enlace" maxlength="60">
                  <div id="mod-archivo-vista"></div>
                  <select class="admin-select" id="nuevo-mod-btn-estilo">
                    <option value="btn-club--primario">Botón: Primario (menta)</option>
                    <option value="btn-club--enlace">Botón: Enlace (turquesa)</option>
                    <option value="btn-club--accion">Botón: Acción (suave)</option>
                  </select>
                </div>

                <div class="admin-bloques-preset">
                  <button type="button" class="btn-club btn-club--enlace" data-add-bloque="Tarjeta multimedia (imagen/video)">+ Tarjeta media</button>
                  <button type="button" class="btn-club btn-club--enlace" data-add-bloque="Formulario de registro">++ Formulario</button>
                  <button type="button" class="btn-club btn-club--accion" data-add-bloque="Botón de acción predefinido">+ Botón predefinido</button>
                </div>

                <div id="lista-bloques-borrador" style="display:grid;gap:0.4rem;"></div>
              </div>

                            <div class="admin-builder-box" id="builder-campos-form">
                <p class="admin-builder-box__titulo">Campos del formulario del módulo</p>
                <div class="admin-grid-form" style="margin-bottom:0;">
                  <input class="admin-input" id="campo-form-label" placeholder="Etiqueta del campo (ej. Teléfono)">
                  <select class="admin-select" id="campo-form-tipo">
                    <option value="text">Texto corto</option>
                    <option value="email">Correo electrónico</option>
                    <option value="number">Número</option>
                    <option value="select">Selección / categoría</option>
                    <option value="date">Fecha</option>
                    <option value="file">Archivo / evidencia</option>
                  </select>
                  <button type="button" class="btn-club btn-club--enlace" id="btn-agregar-campo">+ Agregar campo</button>
                </div>
                <div id="lista-campos-form" style="display:grid;gap:0.4rem;"></div>
                <input type="hidden" name="campos_json" id="nuevo-mod-campos-json" value="[]">
              </div>

              <button class="btn-club btn-club--primario" type="submit">Crear módulo</button>
            </form>
          </div>
</div>

        <aside class="admin-preview" aria-label="Previsualización de módulos en Mi cuenta">
          <h3 class="admin-preview__titulo">Previsualización en /mi-cuenta</h3>
          <p class="admin-preview__sub">Combina módulos existentes y el borrador que vas a crear.</p>

          <div class="admin-preview__tabs" id="preview-modulos-lista"></div>

          <div class="admin-preview__card" id="preview-modulo-detalle">
            <h3 id="preview-detalle-titulo">Módulo a crear: borrador</h3>
            <p id="preview-detalle-desc">Escribe una clave y etiqueta para ver qué contendrá este módulo en el panel del afiliado.</p>
          </div>
        </aside>
      </div>
    </section>
    @endcan


    @can('admin.usuarios.reset')
    <section class="admin-sec">
      <h2>3. Usuarios y recuperación asistida</h2>
      @foreach ($usuarios as $u)
        <div class="admin-fila" style="justify-content:space-between;">
          <span>
            <strong>{{ $u->name }}</strong> — {{ $u->email }}
            <span class="admin-badge">{{ $u->admin_role ?? 'usuario' }}</span>
          </span>
          <form method="POST" action="{{ route('admin.usuarios.reset', $u->id) }}" style="display:inline;">
            @csrf
            <button class="btn-club btn-club--accion" type="submit">Enviar enlace de restablecimiento</button>
          </form>
        </div>
      @endforeach
    </section>
    @endcan

    @can('admin.llaves.gestionar')
    <section class="admin-sec">
      <h2>4. Llaves de acceso administrativas (solo super_admin)</h2>
      <form class="admin-grid-form" method="POST" action="{{ route('admin.llaves.store') }}">
        @csrf
        <select class="admin-select" name="rol_asignado" required>
          <option value="co_admin">co_admin (responsabilidad compartida)</option>
          <option value="operador">operador (solo tarjetas)</option>
        </select>
        <input class="admin-input" type="email" name="email_restringido" placeholder="Correo restringido (opcional)">
        <input class="admin-input" type="number" name="dias_vigencia" value="7" min="1" max="30">
        <button class="btn-club btn-club--primario" type="submit">Generar llave</button>
      </form>
      @foreach ($llaves as $k)
        <div class="admin-fila" style="justify-content:space-between;">
          <span>
            <strong>{{ $k->prefijo_visible }}…</strong> — rol: {{ $k->rol_asignado }} — vence: {{ $k->expira_en }} —
            <span class="admin-badge">{{ $k->revocada_en ? 'revocada' : ($k->usado_en ? 'usada' : 'activa') }}</span>
          </span>
          @if (!$k->usado_en && !$k->revocada_en)
            <form method="POST" action="{{ route('admin.llaves.revoke', $k->id) }}" style="display:inline;">
              @csrf
              <button class="btn-club btn-club--enlace" type="submit">Revocar</button>
            </form>
          @endif
        </div>
      @endforeach
    </section>
    @endcan
  </main>


<script>
document.addEventListener('DOMContentLoaded', function () {
  const tabs = document.querySelectorAll('[data-mod-vista]');
  const vVer = document.getElementById('vista-ver-modulos');
  const vCrear = document.getElementById('vista-crear-modulo');
  const listaBloques = document.getElementById('lista-bloques-borrador');
  const detTitulo = document.getElementById('preview-detalle-titulo');
  const detDesc = document.getElementById('preview-detalle-desc');
  const etiqInput = document.getElementById('nuevo-mod-etiqueta');
  const claveInput = document.getElementById('nuevo-mod-clave');
  const ordenInput = document.getElementById('nuevo-mod-orden');
  const textoInput = document.getElementById('nuevo-mod-texto');
  const mediaTipo = document.getElementById('nuevo-mod-media-tipo');
  const mediaUrlInput = document.getElementById('nuevo-mod-media-url');
  const btnEstilo = document.getElementById('nuevo-mod-btn-estilo');

  const bloques = ['Tarjeta multimedia (imagen/video)', 'Formulario de registro'];
  const camposForm = [
    { label: 'Nombre o dato principal', tipo: 'text' },
    { label: 'Selección / categoría', tipo: 'select' },
  ];
  const listaCamposEl = document.getElementById('lista-campos-form');
  const campoLabelInp = document.getElementById('campo-form-label');
  const campoTipoSel = document.getElementById('campo-form-tipo');
  const btnAddCampo = document.getElementById('btn-agregar-campo');
  const camposJsonInp = document.getElementById('nuevo-mod-campos-json');

  tabs.forEach((btn) => {
    btn.addEventListener('click', () => {
      tabs.forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      const esCrear = btn.dataset.modVista === 'crear';
      if (vVer) vVer.style.display = esCrear ? 'none' : 'block';
      if (vCrear) vCrear.style.display = esCrear ? 'block' : 'none';
    });
  });

  
  const pintarCampos = () => {
    if (camposJsonInp) camposJsonInp.value = JSON.stringify(camposForm);
    if (!listaCamposEl) return;
    listaCamposEl.innerHTML = camposForm.map((c, idx) =>
      `<div class="admin-bloque-item"><span><strong>${c.label}</strong> <span class="admin-badge">${c.tipo}</span></span><button type="button" class="btn-club btn-club--enlace" style="padding:0.25rem 0.65rem;font-size:0.78rem;" data-rm-campo="${idx}">Quitar</button></div>`
    ).join('');
    listaCamposEl.querySelectorAll('[data-rm-campo]').forEach((btn) => {
      btn.addEventListener('click', () => {
        camposForm.splice(Number(btn.dataset.rmCampo), 1);
        pintarCampos();
        syncBorrador();
      });
    });
  };

  btnAddCampo?.addEventListener('click', () => {
    const label = (campoLabelInp?.value || '').trim();
    const tipo = campoTipoSel?.value || 'text';
    if (!label) return;
    camposForm.push({ label, tipo });
    campoLabelInp.value = '';
    pintarCampos();
    syncBorrador();
  });

  campoLabelInp?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      btnAddCampo?.click();
    }
  });

  const pintarBloques = () => {
    if (!listaBloques) return;
    listaBloques.innerHTML = bloques.map((nombre, i) =>
      `<div class="admin-bloque-item"><span>${nombre}</span><button type="button" class="btn-club btn-club--enlace" style="padding:0.25rem 0.65rem;font-size:0.78rem;" data-rm-bloque="${i}">Quitar</button></div>`
    ).join('');
    listaBloques.querySelectorAll('[data-rm-bloque]').forEach((b) => {
      b.addEventListener('click', () => { bloques.splice(Number(b.dataset.rmBloque), 1); pintarBloques(); syncBorrador(); });
    });
  };

  document.querySelectorAll('[data-add-bloque]').forEach((b) => {
    b.addEventListener('click', () => { bloques.push(b.dataset.addBloque); pintarBloques(); syncBorrador(); });
  });

  const syncBorrador = () => {
    if (!detTitulo || !detDesc) return;
    const nombre = (etiqInput?.value || '').trim() || 'Módulo a crear';
    const clave = (claveInput?.value || '').trim() || 'nueva-clave';
    const orden = ordenInput?.value || '6';
    const texto = (textoInput?.value || '').trim() || 'Escribe un texto que explique este módulo en /mi-cuenta.';
    const tipoM = mediaTipo?.value === 'video' ? 'video' : 'imagen';
    const mediaUrl = (mediaUrlInput?.value || '').trim();
    const estiloBtn = btnEstilo?.value || 'btn-club--primario';
    const tieneMediaBloque = bloques.some((b) => b.toLowerCase().includes('media'));

    let mediaHtml = '';
    if (tieneMediaBloque && mediaUrl) {
      const safeUrl = mediaUrl.replace(/"/g, '&quot;');
      mediaHtml = tipoM === 'video'
        ? `<div style="margin-top:0.65rem;"><video src="${safeUrl}" controls preload="metadata" style="width:100%;max-height:190px;border-radius:12px;border:1px solid var(--borde);background:#040f0e;"></video></div>`
        : `<div style="margin-top:0.65rem;"><img src="${safeUrl}" alt="Vista previa ${nombre}" style="width:100%;max-height:190px;object-fit:cover;border-radius:12px;border:1px solid var(--borde);" onerror="this.replaceWith(Object.assign(document.createElement('div'),{textContent:'No se pudo cargar la imagen (revisa enlace directo o CORS).',style:'padding:0.65rem;border-radius:12px;border:1px dashed #f87171;color:#fecaca;font-size:0.82rem;'}))"></div>`;
    } else if (tieneMediaBloque) {
      mediaHtml = `<div style="margin-top:0.65rem;padding:0.65rem;border-radius:12px;border:1px dashed var(--borde);color:var(--muted);font-size:0.82rem;">Pega una URL de ${tipoM} para verla aquí.</div>`;
    }

    const tieneFormulario = bloques.some((b) => b.toLowerCase().includes('formulario'));
    const formHtml = tieneFormulario
      ? `<div style="margin-top:0.75rem;padding:0.8rem;border-radius:12px;border:1px solid var(--borde);background:rgba(4,15,14,0.72);display:grid;gap:0.45rem;">
           <div style="font-size:0.78rem;font-weight:700;color:var(--teal);text-transform:uppercase;letter-spacing:0.04em;">Formulario de registro (vista previa)</div>
           <div style="padding:0.48rem 0.65rem;border-radius:9px;border:1px solid rgba(31,68,64,0.85);background:#071918;color:var(--muted);font-size:0.8rem;">Nombre o dato principal</div>
           <div style="padding:0.48rem 0.65rem;border-radius:9px;border:1px solid rgba(31,68,64,0.85);background:#071918;color:var(--muted);font-size:0.8rem;">Selección / categoría</div>
           <span class="btn-club ${estiloBtn}" style="padding:0.42rem 1.05rem;font-size:0.82rem;border-radius:999px;pointer-events:none;justify-self:start;">Enviar formulario</span>
         </div>`
      : '';

    detTitulo.textContent = `${nombre} (#${orden} · ${clave})`;
    detDesc.innerHTML = `${texto}${mediaHtml}${formHtml}<div style="margin-top:0.65rem;display:flex;gap:0.45rem;flex-wrap:wrap;align-items:center;"><span class="admin-badge">Bloque ${tipoM}</span><span class="admin-badge">${bloques.length} bloques</span><span class="btn-club ${estiloBtn}" style="padding:0.35rem 0.85rem;font-size:0.8rem;pointer-events:none;">Acción lista</span></div>`;
  };

  [etiqInput, claveInput, ordenInput, textoInput, mediaTipo, mediaUrlInput, btnEstilo].forEach((el) => {
    el && el.addEventListener('input', syncBorrador);
    el && el.addEventListener('change', syncBorrador);
  });

  pintarBloques();
  syncBorrador();
});
</script>


</body>
</html>
