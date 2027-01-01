<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class LimiteLogin
{
    public static function registrar(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $correo = strtolower((string) $request->input('email'));
            $ip = $request->ip();

            $bloquear = function () use ($correo, $ip) {
                if (Cache::add('alerta-login:'.sha1($correo), true, 600)) {
                    $aviso = "Detectamos varios intentos de ingreso a tu cuenta ($correo). IP: $ip. Fecha: ".now().". Si no fuiste tú, comunícate con el club.";
                    Log::warning($aviso);
                    try {
                        if (User::where('email', $correo)->exists()) {
                            Mail::raw($aviso, fn ($m) => $m->to($correo)->subject('Alerta de seguridad: intentos de ingreso'));
                        }
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }

                return back()->withInput(['email' => $correo])->withErrors([
                    'email' => 'Bloqueamos temporalmente los intentos de ingreso a esta cuenta desde esta conexión. Si la cuenta existe, avisaremos a su titular. Espera un minuto.',
                ]);
            };

            return [
                Limit::perMinute(5)->by('cuenta:'.$correo.'|'.$ip)->response($bloquear),
                Limit::perMinute(20)->by('ip:'.$ip)->response($bloquear),
            ];
        });
    }
}
