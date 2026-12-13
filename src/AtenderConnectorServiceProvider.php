<?php

namespace AtenderConnector;

use AtenderConnector\Contracts\TokenVerifier;
use AtenderConnector\Http\Controllers\DocumentsController;
use AtenderConnector\Http\Middleware\AuthenticateAtender;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AtenderConnectorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/atender-connector.php', 'atender-connector');

        if (! $this->app->bound(TokenVerifier::class)) {
            $this->app->bind(TokenVerifier::class, ConfigTokenVerifier::class);
        }
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/atender-connector.php' => config_path('atender-connector.php'),
        ], 'atender-connector-config');

        RateLimiter::for('atender-connector', fn (Request $request) => Limit::perMinute((int) config('atender-connector.rate_limit', 60))->by((string) $request->ip()));

        if ($this->app->routesAreCached()) {
            return;
        }

        Route::middleware([...(array) config('atender-connector.middleware', ['api']), 'throttle:atender-connector', AuthenticateAtender::class])
            ->prefix(trim((string) config('atender-connector.prefix', 'atender-connector'), '/').'/v1')
            ->name('atender-connector.')
            ->group(function (): void {
                Route::get('ping', [DocumentsController::class, 'ping'])->name('ping');
                Route::get('documents', [DocumentsController::class, 'index'])->name('documents');
            });
    }
}
