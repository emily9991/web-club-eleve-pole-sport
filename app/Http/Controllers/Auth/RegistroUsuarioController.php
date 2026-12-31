<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\BienvenidaClubEleve;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegistroUsuarioController extends Controller
{
    public function create()
    {
        return view('auth.registro');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'es_afiliado' => ['nullable', 'boolean'],
            'codigo_afiliacion' => ['nullable', 'string', 'max:80'],
            'acepta_privacidad' => ['accepted'],
        ]);

        $esAfiliado = $request->boolean('es_afiliado');

        $user = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'es_afiliado' => $esAfiliado,
            'codigo_afiliacion' => $esAfiliado ? ($datos['codigo_afiliacion'] ?? null) : null,
            'privacidad_aceptada_en' => now(),
        ]);

        Auth::login($user);

        try {
            Mail::to($user->email)->send(new BienvenidaClubEleve($user));
        } catch (\Throwable $e) {
            report($e);
        }
        $request->session()->regenerate();

        return redirect()->route('panel.usuario')
            ->with('estado_panel', '¡Cuenta creada! Bienvenido a Club Deportivo Elevé Pole Club.');
    }
}
