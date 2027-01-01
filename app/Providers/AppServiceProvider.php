<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Support\LimiteLogin::registrar();
        Gate::define('admin.panel', function ($user): bool {
            return in_array($user->admin_role, ['super_admin', 'co_admin', 'operador'], true);
        });

        Gate::define('admin.tarjetas.gestionar', function ($user): bool {
            return in_array($user->admin_role, ['super_admin', 'co_admin', 'operador'], true);
        });

        Gate::define('admin.panel-usuario.configurar', function ($user): bool {
            return $user->admin_role === 'super_admin';
        });

        Gate::define('admin.usuarios.reset', function ($user): bool {
            return in_array($user->admin_role, ['super_admin', 'co_admin'], true);
        });

        Gate::define('admin.llaves.gestionar', function ($user): bool {
            return $user->admin_role === 'super_admin';
        });

        //
    }
}
