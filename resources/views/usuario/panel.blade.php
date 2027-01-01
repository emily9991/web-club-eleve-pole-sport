@extends('layouts.app')

@section('titulo', 'Mi cuenta | Club Elevé')
@section('descripcion', 'Panel de usuario para atletas, afiliados y representantes legales.')

@section('contenido')
<link href="{{ asset('css/registro.css') }}" rel="stylesheet">
<link href="{{ asset('css/panel-usuario.css') }}" rel="stylesheet">

@php
  $iniciales = collect(explode(' ', trim($user->name ?? 'U')))
    ->filter()
    ->take(2)
    ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
    ->implode('');
  $afiliado = (bool) ($user->es_afiliado ?? false);
  $nickname = $user->nickname ?? null;
  $nivelActual = old('nivel', $user->nivel ?? 'Beginner');
  $fraseActual = old('frase', $user->frase ?? '');
  $trayectoriaActual = old('trayectoria', $user->trayectoria ?? '');
@endphp

@php
  $modulos = \Illuminate\Support\Facades\DB::table('panel_usuario_modulos')->orderBy('orden')->orderBy('id')->get();
  $propios = $modulos->where('habilitado', true)->whereNotIn('clave', ['camino', 'instructor', 'vault', 'agenda', 'configuracion']);
@endphp

<section class="panel-eleve" aria-label="Zona de usuario y atleta">
  <header class="panel-eleve__header-sticky">
    <div>
      <p class="panel-eleve__eyebrow">Zona de usuario &amp; atleta</p>
      <p class="panel-eleve__meta">Gestión, medios y agenda del club</p>
    </div>

    <div class="panel-eleve__header-acciones">
      <span class="panel-eleve__badge {{ $afiliado ? '' : 'panel-eleve__badge--pendiente' }}">
        {{ $afiliado ? 'Activa' : 'Sin afiliación' }}
      </span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="panel-eleve__logout-btn" type="submit">Cerrar sesión</button>
      </form>
    </div>
  </header>

  @if (session('estado_panel'))
    <div class="legal-bloque" role="status">
      <p>{{ session('estado_panel') }}</p>
    </div>
  @endif

  <div class="panel-eleve__grid">
    <aside class="panel-eleve__sidebar" aria-label="Resumen de cuenta">
      <div class="panel-eleve__card">
        <div class="panel-eleve__perfil">
          <div class="panel-eleve__avatar" id="perfil-avatar-visible" aria-hidden="true">{{ $iniciales ?: 'CE' }}</div>
          <div>
            <h1 class="panel-eleve__nombre" id="perfil-nombre-visible">{{ $user->name }}</h1>
            <p class="panel-eleve__meta" id="perfil-nickname-visible">
              {{ $nickname ? '@' . ltrim($nickname, '@') : 'Sin nickname artístico aún' }}
            </p>
            @if (!empty($user->codigo_afiliacion))
              <p class="panel-eleve__meta">ID: <strong>{{ $user->codigo_afiliacion }}</strong></p>
            @endif
          </div>
        </div>

        <nav class="panel-eleve__nav" role="tablist" aria-label="Secciones del perfil">
          <button type="button" class="panel-eleve__tab" role="tab" aria-selected="true" data-tab="camino">
            <span>Mi camino, a mi ritmo</span>
            <span aria-hidden="true">›</span>
          </button>
          <button type="button" class="panel-eleve__tab" role="tab" aria-selected="false" data-tab="instructor">
            <span>Perfil instructor</span>
            <span aria-hidden="true">›</span>
          </button>
          <button type="button" class="panel-eleve__tab" role="tab" aria-selected="false" data-tab="vault">
            <span>Vault de competencia</span>
            <span aria-hidden="true">›</span>
          </button>
          <button type="button" class="panel-eleve__tab" role="tab" aria-selected="false" data-tab="agenda">
            <span>Mi agenda</span>
            <span aria-hidden="true">›</span>
          </button>
          <button type="button" class="panel-eleve__tab" role="tab" aria-selected="false" data-tab="configuracion">
            <span>Configuración</span>
            <span aria-hidden="true">›</span>
          </button>
                  @foreach ($propios as $m)
            <button type="button" class="panel-eleve__tab" role="tab" aria-selected="false" data-tab="{{ $m->clave }}"><span>{{ $m->etiqueta }}</span><span aria-hidden="true">›</span></button>
          @endforeach
        </nav>
</div>
    </aside>

    <div class="panel-eleve__main">
      @foreach ($propios as $m)
        @php $ext = strtolower(pathinfo(parse_url($m->media_url ?? '', PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)); @endphp
        <div class="panel-eleve__card panel-eleve__tabpanel" data-panel="{{ $m->clave }}" hidden>
          <h2 class="panel-eleve__subtitulo">{{ $m->etiqueta }}</h2>
          @if ($m->texto)<p class="panel-eleve__meta" style="white-space:pre-line;">{{ $m->texto }}</p>@endif
          @if ($m->media_url)
            @if (in_array($ext, ['pdf', 'docx']))
              <p><a class="btn-club btn-club--enlace" href="{{ $m->media_url }}" target="_blank" rel="noopener">Ver documento</a></p>
            @elseif (in_array($ext, ['mp4', 'webm']) || $m->media_tipo === 'video')
              <video src="{{ $m->media_url }}" controls preload="metadata" style="max-width:100%;border-radius:12px;"></video>
            @else
              <img src="{{ $m->media_url }}" alt="" loading="lazy" style="max-width:100%;border-radius:12px;">
            @endif
          @endif
          @if ($m->enlace)<p><a class="btn-club btn-club--primario" href="{{ $m->enlace }}" target="_blank" rel="noopener noreferrer">{{ $m->enlace_texto ?: 'Abrir enlace' }}</a></p>@endif
          @if (! $m->texto && ! $m->media_url && ! $m->enlace)<p class="panel-eleve__meta">Contenido próximamente.</p>@endif
        </div>
      @endforeach
      <div class="panel-eleve__card panel-eleve__tabpanel" data-panel="camino">
        <p class="panel-eleve__eyebrow">Mi camino, a mi ritmo</p>
        <h2 class="panel-eleve__subtitulo">Mi nivel como atleta</h2>
        <p class="panel-eleve__meta">Elige el nivel que mejor describa tu momento actual.</p>

        <div class="panel-eleve__grid-2" style="margin-top:0.9rem;" role="group" aria-label="Seleccionar nivel">
          @foreach (['Beginner', 'Intermedio', 'Avanzado', 'Élite'] as $nivel)
            <button
              type="button"
              class="panel-eleve__pill-btn {{ $nivelActual === $nivel ? 'panel-eleve__pill-btn--activo' : '' }}"
              data-nivel="{{ $nivel }}"
            >
              {{ $nivel }}
            </button>
          @endforeach
        </div>

        <div class="panel-eleve__campo">
          <label class="panel-eleve__label" for="frase-representativa">Frase que me representa</label>
          <input
            id="frase-representativa"
            class="panel-eleve__input"
            type="text"
            maxlength="150"
            value="{{ $fraseActual }}"
            placeholder="Ej. Precisión, control y fluidez en cada giro"
          >
          <div class="panel-eleve__ayuda">
            <span>Máximo 150 caracteres</span>
            <span id="contador-frase">0/150</span>
          </div>
        </div>

        <div class="panel-eleve__campo">
          <label class="panel-eleve__label" for="trayectoria-perfil">Introducción y trayectoria (atleta, instructor o ambas)</label>
          <textarea
            id="trayectoria-perfil"
            class="panel-eleve__textarea"
            maxlength="1000"
            placeholder="Cuéntale al club tu proceso deportivo, certificaciones, competencias o experiencia docente..."
          >{{ $trayectoriaActual }}</textarea>
          <div class="panel-eleve__ayuda">
            <span>Máximo 1000 caracteres</span>
            <span id="contador-trayectoria">0/1000</span>
          </div>
        </div>

        <label class="panel-eleve__check" style="margin-top:0.9rem;">
          <input type="checkbox" disabled>
          <span>Mostrar mi nivel al público (pendiente de guardar en perfil)</span>
        </label>
      </div>

      <div class="panel-eleve__card panel-eleve__tabpanel" data-panel="instructor" hidden>
        <p class="panel-eleve__eyebrow">Perfil instructor</p>
        <h2 class="panel-eleve__subtitulo">Áreas en las que enseño</h2>
        <p class="panel-eleve__meta">Información que se reflejará en las tarjetas según el perfil del usuario.</p>
        <div class="panel-eleve__checks">
          @foreach (['Pole Sport', 'Lyra', 'Telas', 'Péndulo'] as $area)
            <label class="panel-eleve__check">
              <input type="checkbox" disabled>
              <span>{{ $area }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <div class="panel-eleve__card panel-eleve__tabpanel" data-panel="vault" hidden>
        <div class="panel-eleve__top" style="margin-bottom:0.75rem;">
          <div>
            <p class="panel-eleve__eyebrow">Vault de competencia</p>
            <h2 class="panel-eleve__subtitulo">Subida de medios: fotos y videos</h2>
          </div>
          <span class="panel-eleve__badge">Habilitado</span>
        </div>

        <form class="panel-eleve__vault" method="POST" action="{{ route('panel.vault.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="panel-eleve__campo" style="margin-top:0;text-align:left;">
            <label class="panel-eleve__label" for="vault-archivo">Selecciona foto o video de rutina</label>
            <input
              id="vault-archivo"
              name="archivo"
              class="panel-eleve__input"
              type="file"
              accept=".jpg,.jpeg,.png,.webp,.mp4,image/jpeg,image/png,image/webp,video/mp4"
              required
            >
            <div class="panel-eleve__ayuda">
              <span>Formatos: JPG, PNG, WEBP, MP4</span>
              <span id="vault-archivo-nombre">Sin archivo seleccionado</span>
            </div>
          </div>

          <div class="panel-eleve__campo" style="text-align:left;">
            <label class="panel-eleve__label" for="vault-titulo">Título o referencia (opcional)</label>
            <input
              id="vault-titulo"
              name="titulo"
              class="panel-eleve__input"
              type="text"
              maxlength="120"
              placeholder="Ej. Secuencia giro base - Sede Salitre"
            >
          </div>

          <div id="vault-preview" class="panel-eleve__meta" style="margin-top:0.85rem;"></div>

          <label class="panel-eleve__check" style="margin-top:0.9rem;text-align:left;">
            <input type="checkbox" name="acepta_terminos_vault" value="1" required>
            <span>
              Acepto subir este contenido a internet bajo habeas data (Ley 1581 de 2012), que el club adquiere los derechos definidos y que el retiro requiere solicitud formal a elevepoleclub@gmail.com.
              <a href="{{ route('vault.terminos') }}" target="_blank" rel="noopener">Ver términos</a>.
            </span>
          </label>

          <div style="margin-top:1rem;">
            <button class="btn-club btn-club--primario" type="submit">Subir al vault</button>
          </div>
        </form>
      </div>

      <div class="panel-eleve__card panel-eleve__tabpanel" data-panel="agenda" hidden>
        <div class="panel-eleve__top">
          <div>
            <p class="panel-eleve__eyebrow">Mi agenda</p>
            <h2 class="panel-eleve__subtitulo">Eventos y torneos</h2>
          </div>
          <a class="btn-club btn-club--enlace" href="{{ url('/eventos') }}">Ver eventos</a>
        </div>
        <p class="panel-eleve__meta" style="margin-top:0.75rem;">
          Aún no hay inscripciones registradas en tu cuenta.
        </p>
      </div>

            <div class="panel-eleve__card panel-eleve__tabpanel" data-panel="configuracion" hidden>
        <p class="panel-eleve__eyebrow">Configuración</p>
        <h2 class="panel-eleve__subtitulo">Cuenta e identidad pública</h2>
        <p class="panel-eleve__meta">
          El correo se mantiene privado para acceso; en tu tarjeta visible se mostrará tu nickname.
        </p>

        @if ($errors->any())
          <div class="legal-bloque" role="alert" style="margin-top:0.75rem;">
            <p>{{ $errors->first() }}</p>
          </div>
        @endif

        <form method="POST" action="{{ route('panel.cuenta.update') }}">
          @csrf
          @method('PATCH')

          <div class="panel-eleve__campo">
            <label class="panel-eleve__label" for="config-nickname">Nickname (atleta / artista)</label>
            <input id="config-nickname" name="nickname" class="panel-eleve__input" type="text" maxlength="40" value="{{ old('nickname', $nickname ?? '') }}" placeholder="Ej. @emily.eleve">
          </div>

          <div class="panel-eleve__campo">
            <label class="panel-eleve__label" for="config-nombre">Nombre completo</label>
            <input id="config-nombre" name="name" class="panel-eleve__input" type="text" required value="{{ old('name', $user->name) }}">
          </div>

          <div class="panel-eleve__campo">
            <label class="panel-eleve__label" for="config-email">Correo electrónico</label>
            <input id="config-email" name="email" class="panel-eleve__input" type="email" required value="{{ old('email', $user->email) }}">
          </div>

          <hr style="border:0;border-top:1px solid var(--borde, #244844);margin:1.1rem 0;">
          <p class="panel-eleve__eyebrow">Cambiar contraseña (opcional)</p>

          <div class="panel-eleve__campo">
            <label class="panel-eleve__label" for="config-current-password">Contraseña actual</label>
            <input id="config-current-password" name="current_password" class="panel-eleve__input" type="password" autocomplete="current-password">
          </div>

          <div class="panel-eleve__campo">
            <label class="panel-eleve__label" for="config-password">Nueva contraseña</label>
            <input id="config-password" name="password" class="panel-eleve__input" type="password" autocomplete="new-password">
          </div>

          <div class="panel-eleve__campo">
            <label class="panel-eleve__label" for="config-password-confirmation">Confirmar nueva contraseña</label>
            <input id="config-password-confirmation" name="password_confirmation" class="panel-eleve__input" type="password" autocomplete="new-password">
          </div>

          <div style="margin-top:1.1rem;">
            <button class="btn-club btn-club--primario" type="submit">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  const lista = @json($modulos->map(fn ($m) => ['clave' => $m->clave, 'ver' => (bool) $m->habilitado])->values());
  const nav = document.querySelector('.panel-eleve__nav');
  lista.forEach((m) => {
    const tab = nav.querySelector(`[data-tab="${m.clave}"]`);
    if (!tab) return;
    if (m.ver) { nav.appendChild(tab); return; }
    tab.remove();
    document.querySelector(`[data-panel="${m.clave}"]`)?.remove();
  });
  const primera = nav.querySelector('[data-tab]');
  nav.querySelectorAll('[data-tab]').forEach((b) => b.setAttribute('aria-selected', b === primera ? 'true' : 'false'));
  document.querySelectorAll('[data-panel]').forEach((p) => { p.hidden = p.dataset.panel !== primera?.dataset.tab; });
})();
</script>

<script>
(function () {
  const tabs = document.querySelectorAll('.panel-eleve__tab');
  const panels = document.querySelectorAll('.panel-eleve__tabpanel');
  if (tabs.length && panels.length) {
    const activar = (key) => {
      tabs.forEach((tab) => {
        tab.setAttribute('aria-selected', tab.dataset.tab === key ? 'true' : 'false');
      });
      let destino = null;
      panels.forEach((panel) => {
        const visible = panel.dataset.panel === key;
        panel.hidden = !visible;
        if (visible) destino = panel;
      });
      if (destino && window.matchMedia('(max-width: 860px)').matches) {
        destino.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    };
    tabs.forEach((tab) => tab.addEventListener('click', () => activar(tab.dataset.tab)));
  }

  const nivelBtns = document.querySelectorAll('[data-nivel]');
  nivelBtns.forEach((btn) => {
    btn.addEventListener('click', () => { sessionStorage.setItem('eleve_panel_tab', btn.dataset.tab || '');
      nivelBtns.forEach((b) => b.classList.remove('panel-eleve__pill-btn--activo'));
      btn.classList.add('panel-eleve__pill-btn--activo');
    });
  });

  const bindContador = (inputId, counterId, max) => {
    const el = document.getElementById(inputId);
    const out = document.getElementById(counterId);
    if (!el || !out) return;
    const sync = () => { out.textContent = `${el.value.length}/${max}`; };
    el.addEventListener('input', sync);
    sync();
  };
  bindContador('frase-representativa', 'contador-frase', 150);
  bindContador('trayectoria-perfil', 'contador-trayectoria', 1000);

  const vaultInput = document.getElementById('vault-archivo');
  const vaultNombre = document.getElementById('vault-archivo-nombre');
  const vaultPreview = document.getElementById('vault-preview');
  if (vaultInput && vaultNombre && vaultPreview) {
    vaultInput.addEventListener('change', () => {
      const file = vaultInput.files && vaultInput.files[0];
      vaultPreview.innerHTML = '';
      if (!file) {
        vaultNombre.textContent = 'Sin archivo seleccionado';
        return;
      }
      vaultNombre.textContent = `${file.name} (${(file.size / (1024 * 1024)).toFixed(1)} MB)`;
      const url = URL.createObjectURL(file);
      if (file.type.startsWith('image/')) {
        const img = document.createElement('img');
        img.src = url;
        img.alt = 'Vista previa de rutina';
        img.style.maxWidth = '100%';
        img.style.maxHeight = '220px';
        img.style.borderRadius = '10px';
        vaultPreview.appendChild(img);
      } else if (file.type.startsWith('video/')) {
        const vid = document.createElement('video');
        vid.src = url;
        vid.controls = true;
        vid.style.maxWidth = '100%';
        vid.style.maxHeight = '220px';
        vid.style.borderRadius = '10px';
        vaultPreview.appendChild(vid);
      }
    });
  }

  const nickInput = document.getElementById('config-nickname');
  const nickVisible = document.getElementById('perfil-nickname-visible');
  if (nickInput && nickVisible) {
    nickInput.addEventListener('input', () => {
      const limpio = nickInput.value.trim().replace(/^@+/, '');
      nickVisible.textContent = limpio ? '@' + limpio : 'Sin nickname artístico aún';
    });
  }
})();
</script>
@endsection

<script>
/* Persistir pestaña activa en /mi-cuenta */
document.addEventListener('DOMContentLoaded', () => {
  const tabs = Array.from(document.querySelectorAll('[data-tab]'));
  const panels = Array.from(document.querySelectorAll('[data-panel]'));
  if (!tabs.length || !panels.length) return;

  const activateTab = (tabName) => {
    if (!tabName) return;
    const targetBtn = tabs.find(t => t.dataset.tab === tabName);
    if (!targetBtn) return;

    tabs.forEach(t => {
      const active = t === targetBtn;
      t.classList.toggle('is-active', active);
      t.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    panels.forEach(panel => {
      panel.hidden = panel.dataset.panel !== tabName;
    });
    sessionStorage.setItem('eleve_panel_tab', tabName);
  };

  tabs.forEach(btn => {
    btn.addEventListener('click', () => {
      sessionStorage.setItem('eleve_panel_tab', btn.dataset.tab || '');
    });
  });

  const params = new URLSearchParams(window.location.search);
  const hasErrors = {{ $errors->any() ? 'true' : 'false' }};
  const initialTab =
    params.get('tab') ||
    window.location.hash.replace(/^#/, '') ||
    (hasErrors ? 'configuracion' : '') ||
    sessionStorage.getItem('eleve_panel_tab');

  if (initialTab) {
    setTimeout(() => activateTab(initialTab), 0);
  }
});
</script>
