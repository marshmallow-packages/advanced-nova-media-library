<?php

namespace Marshmallow\AdvancedNovaMediaLibrary;

use Illuminate\Support\Facades\Route;
use Laravel\Nova\Nova;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Http\Middleware\Authenticate;
use Laravel\Nova\Http\Middleware\Authorize;
use Illuminate\Support\ServiceProvider;

class AdvancedNovaMediaLibraryServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/config/nova-media-library.php' => config_path('nova-media-library.php'),
        ], 'nova-media-library');

        Nova::serving(function (ServingNova $event) {
            Nova::script('media-lib-images-field', __DIR__ . '/../dist/js/field.js');
        });
    }


    public function register()
    {
        $this->registerRoutes();
    }

    protected function registerRoutes()
    {
        if ($this->app->routesAreCached()) return;

        // The `nova` group holds no authentication since Nova 4. Authenticate
        // and Authorize (the `viewNova` gate) are added explicitly, so the
        // routes do not depend on the `nova.api_middleware` config of a project.
        Route::middleware(['nova', Authenticate::class, Authorize::class])
            ->namespace('Marshmallow\AdvancedNovaMediaLibrary\Http\Controllers')
            ->prefix('nova-vendor/marshmallow/advanced-nova-media-library')
            ->group(__DIR__ . '/../routes/api.php');
    }
}
