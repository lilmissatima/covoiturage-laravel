<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Le chemin vers la page d'accueil après connexion.
     */
    public const HOME = '/home';

    /**
     * Définir les routes de l'application.
     */
    public function boot()
    {
        $this->routes(function () {

            // ROUTES API (pour JavaScript)
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // ROUTES WEB (pour les pages Laravel)
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

        });
    }
}
