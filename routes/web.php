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
})->name('login.store');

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
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});
