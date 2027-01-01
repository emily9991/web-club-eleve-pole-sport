<?php
use App\Http\Controllers\Auth\RegistroUsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AtletaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\GaleriaController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/atletas', [AtletaController::class, 'index'])->name('atletas');
Route::get('/atletas/{atleta:slug}', [AtletaController::class, 'show'])->name('atleta');
Route::get('/eventos', EventoController::class)->name('eventos');
Route::get('/galeria', GaleriaController::class)->name('galeria');
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contacto.enviar');

Route::view('/menu', 'menu')->name('menu');

Route::view('/acceso', 'acceso')->name('acceso');

Route::get('/eventos/{evento:slug}', [EventoController::class, 'show'])->name('evento');
Route::view('/disciplinas', 'disciplinas')->name('disciplinas');
Route::view('/como-afiliarte', 'como-afiliarte')->name('afiliarte');
Route::view('/menores', 'menores')->name('menores');

if (app()->isLocal()) {
    Route::get('/ajustar/{atleta:slug}', fn (\App\Models\Atleta $atleta) => view('ajustar-foto', compact('atleta')));
    Route::post('/ajustar/{atleta:slug}', function (\Illuminate\Http\Request $r, \App\Models\Atleta $atleta) {
        $d = $r->validate(['x' => 'required|integer|between:0,100', 'y' => 'required|integer|between:0,100']);
        $atleta->forceFill(['foto_posicion' => "{$d['x']}% {$d['y']}%"])->save();
        return back()->with('ok', 'Guardado ✓');
    });
}

Route::get('/historias/{slug}', function (string $slug) {
    $h = config('historias')[$slug] ?? abort(404);
    $fotos = \App\Models\GaleriaFoto::where('album', $h['album'])->orderBy('id')->get();

    return view('historia', compact('h', 'fotos'));
})->name('historia');

Route::view('/privacidad', 'privacidad')->name('privacidad');
Route::view('/terminos-y-condiciones', 'terminos')->name('terminos');
Route::view('/quienes-somos', 'quienes-somos')->name('quienes-somos');

Route::post('/menores-de-edad/enviar', function (Illuminate\Http\Request $request) {
    $data = $request->validate([
        'documento_firmado' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,txt', 'max:5120'],
    ]);
    $data['documento_firmado']->store('autorizaciones-menores');
    return back()->with('estado_menores', 'Constancia recibida. Gracias por enviar la autorización firmada.');
})->name('menores.enviar');
Route::view('/acceso/usuario', 'acceso')->name('acceso.usuario');
Route::view('/acceso/administrativo', 'acceso')->name('acceso.admin');

Route::view('/vault/terminos', 'vault-terminos')->name('vault.terminos');
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email', 'max:150'],
        'password' => ['required', 'string'],
    ]);

    if (! Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'No pudimos iniciar sesión: revisa tu correo o contraseña.',
            ]);
    }

    $request->session()->regenerate();

    return redirect()->intended(route('panel.usuario'));
})->middleware('throttle:login')->name('login.store');

Route::get('/registro', [RegistroUsuarioController::class, 'create'])->name('register');
Route::post('/registro', [RegistroUsuarioController::class, 'store'])->name('register.store');

Route::middleware('auth')->group(function () {
    Route::get('/mi-cuenta', function () {
        return view('usuario.panel', ['user' => Auth::user()]);
    })->name('panel.usuario');

    Route::patch('/mi-cuenta', function (Illuminate\Http\Request $request) {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'nickname' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $nick = isset($data['nickname']) ? ltrim(trim($data['nickname']), '@') : null;

        $user->forceFill([
            'name' => trim($data['name']),
            'nickname' => $nick ?: null,
            'email' => trim($data['email']),
        ]);

        if (!empty($data['password'])) {
            $user->forceFill([
                'password' => Illuminate\Support\Facades\Hash::make($data['password']),
            ]);
        }

        $user->save();

        return redirect()->route('panel.usuario', ['tab' => 'configuracion'])->with('estado_panel', 'Cambios de cuenta guardados correctamente.');
    })->name('panel.cuenta.update');

    Route::post('/mi-cuenta/vault', function (Illuminate\Http\Request $request) {
        $data = $request->validate([
            'archivo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4', 'max:256000'],
            'titulo'  => ['nullable', 'string', 'max:120'],
            'acepta_terminos_vault' => ['accepted'],
        ]);

        $user = $request->user();
        $rutaArchivo = $data['archivo']->store('vault-competencia/' . $user->id);

        return back()
            ->with('estado_panel', 'Archivo guardado en tu Vault de competencia: ' . basename($rutaArchivo));
    })->name('panel.vault.store');

    Route::post('/logout', function (Request $request) {
        $destino = $request->user()->admin_role ? 'admin.login' : 'login';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route($destino);
    })->name('logout');
});

Route::get('/acceso/registro-llave', function () {
    return view('admin.registro-llave');
})->name('admin.llave.registro');

Route::post('/acceso/registro-llave', function (Illuminate\Http\Request $request) {
    $data = $request->validate([
        'llave' => ['required', 'string', 'max:64'],
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:150', 'unique:users,email'],
        'documento_identidad' => ['nullable', 'string', 'max:30'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $raw = strtoupper(trim($data['llave']));
    $hash = hash('sha256', $raw);

    $keyRow = Illuminate\Support\Facades\DB::table('admin_invite_keys')
        ->where('token_hash', $hash)
        ->whereNull('usado_en')
        ->whereNull('revocada_en')
        ->first();

    if (!$keyRow || ($keyRow->expira_en && now()->greaterThan($keyRow->expira_en))) {
        return back()->withInput()->withErrors(['llave' => 'La llave/credencial no es válida, ya fue usada o expiró.']);
    }

    if ($keyRow->email_restringido && strcasecmp($keyRow->email_restringido, $data['email']) !== 0) {
        return back()->withInput()->withErrors(['email' => 'Esta llave está restringida a otro correo.']);
    }

    $user = App\Models\User::forceCreate([
        'name' => trim($data['name']),
        'email' => trim($data['email']),
        'password' => Illuminate\Support\Facades\Hash::make($data['password']),
        'admin_role' => $keyRow->rol_asignado,
        'invited_by_user_id' => $keyRow->creado_por,
    ]);

    if (Illuminate\Support\Facades\Schema::hasColumn('users', 'documento_identidad') && !empty($data['documento_identidad'])) {
        $user->forceFill(['documento_identidad' => trim($data['documento_identidad'])])->save();
    }

    Illuminate\Support\Facades\DB::table('admin_invite_keys')
        ->where('id', $keyRow->id)
        ->update(['usado_por' => $user->id, 'usado_en' => now(), 'updated_at' => now()]);

    Illuminate\Support\Facades\Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('admin.panel')->with('estado_admin', 'Cuenta administrativa creada con rol ' . $user->admin_role . '.');
})->name('admin.llave.store');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', function (Illuminate\Http\Request $request) {
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.panel'), 403);

        $tarjetas = Illuminate\Support\Facades\DB::table('secciones_tarjetas')
            ->orderBy('seccion')->orderBy('orden')->orderBy('id')->get();
        $modulos = Illuminate\Support\Facades\DB::table('panel_usuario_modulos')
            ->orderBy('orden')->orderBy('id')->get();
        $usuarios = App\Models\User::orderByDesc('id')->limit(50)->get();
        $llaves = Illuminate\Support\Facades\DB::table('admin_invite_keys')
            ->orderByDesc('id')->limit(30)->get();
        $logsReset = Illuminate\Support\Facades\DB::table('admin_password_reset_logs')
            ->orderByDesc('id')->limit(20)->get();

        return view('admin.panel', compact('tarjetas', 'modulos', 'usuarios', 'llaves', 'logsReset'));
    })->name('admin.panel');

    Route::post('/tarjetas', function (Illuminate\Http\Request $request) {
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.tarjetas.gestionar'), 403);
        $data = $request->validate([
            'seccion' => ['required', 'in:inicio,atletas,eventos,galeria'],
            'titulo' => ['required', 'string', 'max:140'],
            'subtitulo' => ['nullable', 'string', 'max:255'],
            'imagen_url' => ['nullable', 'string', 'max:255'],
            'cta_texto' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'orden' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
        Illuminate\Support\Facades\DB::table('secciones_tarjetas')->insert([
            'seccion' => $data['seccion'],
            'titulo' => $data['titulo'],
            'subtitulo' => $data['subtitulo'] ?? null,
            'imagen_url' => $data['imagen_url'] ?? null,
            'cta_texto' => $data['cta_texto'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'orden' => $data['orden'] ?? 0,
            'activa' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('admin.panel', ['tab' => 'tarjetas'])->with('estado_admin', 'Tarjeta creada.');
    })->middleware(\App\Http\Middleware\SubirArchivoTarjeta::class)->name('admin.tarjetas.store');

    Route::patch('/tarjetas/{id}', function (Illuminate\Http\Request $request, int $id) {
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.tarjetas.gestionar'), 403);
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:140'],
            'subtitulo' => ['nullable', 'string', 'max:255'],
            'cta_texto' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'orden' => ['nullable', 'integer', 'min:0', 'max:999'],
            'activa' => ['nullable', 'boolean'],
        ]);
        Illuminate\Support\Facades\DB::table('secciones_tarjetas')->where('id', $id)->update([
            'titulo' => $data['titulo'],
            'subtitulo' => $data['subtitulo'] ?? null,
            'cta_texto' => $data['cta_texto'] ?? null,
            'cta_url' => $data['cta_url'] ?? null,
            'orden' => $data['orden'] ?? 0,
            'activa' => $request->boolean('activa'),
            'updated_at' => now(),
        ]);
        return redirect()->route('admin.panel', ['tab' => 'tarjetas'])->with('estado_admin', 'Tarjeta actualizada.');
    })->middleware(\App\Http\Middleware\SubirArchivoTarjeta::class)->name('admin.tarjetas.update');

        Route::post('/panel-usuario/modulos', function (Illuminate\Http\Request $request) {
        abort_unless($request->user()?->admin_role === 'super_admin', 403);
        $data = $request->validate([
            'clave' => ['required', 'alpha_dash', 'max:40', 'unique:panel_usuario_modulos,clave'],
            'etiqueta' => ['required', 'string', 'max:80'],
            'orden' => ['nullable', 'integer', 'min:0', 'max:999'],
            'texto' => ['nullable', 'string', 'max:3000'],
            'media_url' => ['nullable', 'url:http,https', 'max:255'],
            'media_tipo' => ['nullable', 'in:imagen,video'],
            'enlace' => ['nullable', 'url:http,https', 'max:255'],
            'enlace_texto' => ['nullable', 'string', 'max:60'],
            'archivo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm,pdf,docx', 'max:51200'],
        ]);
        Illuminate\Support\Facades\DB::table('panel_usuario_modulos')->insert([
            'clave' => strtolower(trim($data['clave'])),
            'etiqueta' => trim($data['etiqueta']),
            'orden' => $data['orden'] ?? 10,
            'habilitado' => true,
            'texto' => $data['texto'] ?? null,
            'media_url' => $request->hasFile('archivo') ? '/storage/'.$request->file('archivo')->store('modulos', 'public') : ($data['media_url'] ?? null),
            'media_tipo' => $data['media_tipo'] ?? null,
            'enlace' => $data['enlace'] ?? null,
            'enlace_texto' => $data['enlace_texto'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('admin.panel', ['tab' => 'modulos'])
            ->with('estado_admin', 'Módulo creado para /mi-cuenta.');
    })->name('admin.modulos.store');

Route::patch('/panel-usuario/modulos', function (Illuminate\Http\Request $request) {
        abort_unless($request->user()?->admin_role === 'super_admin', 403);
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.panel-usuario.configurar'), 403);
        $habilitados = $request->input('habilitados', []);
        $ordenes = $request->input('ordenes', []);
        foreach ($ordenes as $clave => $orden) {
            Illuminate\Support\Facades\DB::table('panel_usuario_modulos')
                ->where('clave', $clave)
                ->update([
                    'orden' => (int) $orden,
                    'habilitado' => in_array($clave, $habilitados, true),
                    'updated_at' => now(),
                ]);
        }
        return redirect()->route('admin.panel', ['tab' => 'modulos'])->with('estado_admin', 'Módulos de /mi-cuenta guardados.');
    })->name('admin.modulos.update');

    Route::post('/usuarios/{id}/recuperacion-password', function (Illuminate\Http\Request $request, int $id) {
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.usuarios.reset'), 403);
        $usuario = App\Models\User::findOrFail($id);
        $status = Illuminate\Support\Facades\Password::broker()->sendResetLink(['email' => $usuario->email]);

        Illuminate\Support\Facades\DB::table('admin_password_reset_logs')->insert([
            'admin_id' => $request->user()->id,
            'user_id' => $usuario->id,
            'email' => $usuario->email,
            'enviado_en' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.panel', ['tab' => 'usuarios'])
            ->with('estado_admin', 'Enlace de recuperación enviado a ' . $usuario->email . ' (' . $status . ').');
    })->name('admin.usuarios.reset');

    Route::post('/llaves', function (Illuminate\Http\Request $request) {
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.llaves.gestionar'), 403);
        $data = $request->validate([
            'rol_asignado' => ['required', 'in:co_admin,operador'],
            'email_restringido' => ['nullable', 'email', 'max:150'],
            'dias_vigencia' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        $rawKey = 'ELV-' . strtoupper(Illuminate\Support\Str::random(18));
        Illuminate\Support\Facades\DB::table('admin_invite_keys')->insert([
            'token_hash' => hash('sha256', $rawKey),
            'prefijo_visible' => substr($rawKey, 0, 9),
            'rol_asignado' => $data['rol_asignado'],
            'email_restringido' => $data['email_restringido'] ?? null,
            'creado_por' => $request->user()->id,
            'expira_en' => now()->addDays((int) ($data['dias_vigencia'] ?? 7)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.panel', ['tab' => 'llaves'])
            ->with('llave_generada', $rawKey)
            ->with('estado_admin', 'Llave de un solo uso generada (cópiala ahora, no se volverá a mostrar).');
    })->name('admin.llaves.store');

    Route::post('/llaves/{id}/revocar', function (Illuminate\Http\Request $request, int $id) {
        abort_unless(Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.llaves.gestionar'), 403);
        Illuminate\Support\Facades\DB::table('admin_invite_keys')
            ->where('id', $id)->whereNull('usado_en')
            ->update(['revocada_en' => now(), 'updated_at' => now()]);
        return redirect()->route('admin.panel', ['tab' => 'llaves'])->with('estado_admin', 'Llave revocada.');
    })->name('admin.llaves.revoke');
});

Route::get('/admin/login', function (Illuminate\Http\Request $request) {
    if ($request->user() && Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.panel')) {
        return redirect()->route('admin.panel');
    }
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (!Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
        return back()->withInput()->withErrors(['email' => 'Correo o contraseña incorrectos.']);
    }

    $request->session()->regenerate();

    if (!Illuminate\Support\Facades\Gate::forUser($request->user())->allows('admin.panel')) {
        return redirect()->route('panel.usuario')->with('estado_panel', 'Tu cuenta no tiene rol administrativo.');
    }

    return redirect()->route('admin.panel');
})->middleware('throttle:login')->name('admin.login.store');
require __DIR__.'/eventos-admin.php';
require __DIR__.'/modulos-admin.php';
