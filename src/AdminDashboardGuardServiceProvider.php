<?php

namespace SerenityTechnologies\AdminDashboardGuard;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use SerenityTechnologies\AdminDashboardGuard\Console\Commands\ClearPassphrases;
use SerenityTechnologies\AdminDashboardGuard\Console\Commands\GeneratePassphrase;
use SerenityTechnologies\AdminDashboardGuard\Console\Commands\GeneratePassphrases;
use SerenityTechnologies\AdminDashboardGuard\Console\Commands\RemovePassphrase;
use SerenityTechnologies\AdminDashboardGuard\Http\Middleware\AuthenticateAdminForDashboard;

class AdminDashboardGuardServiceProvider extends ServiceProvider
{
    /**
     * Register any package services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/admin-dashboard-guard.php',
            'admin-dashboard-guard'
        );
    }

    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        // ── Publishing ────────────────────────────────────────────────────────

        $this->publishes([
            __DIR__.'/../config/admin-dashboard-guard.php' => config_path('admin-dashboard-guard.php'),
        ], 'admin-dashboard-guard-config');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/admin-dashboard-guard'),
        ], 'admin-dashboard-guard-views');

        // ── Views ─────────────────────────────────────────────────────────────

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'admin-dashboard-guard');

        // ── Routes ────────────────────────────────────────────────────────────

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        // ── Artisan commands ──────────────────────────────────────────────────

        if ($this->app->runningInConsole()) {
            $this->commands([
                GeneratePassphrase::class,   // admin-guard:generate-passphrase
                GeneratePassphrases::class,  // admin-guard:generate-passphrases
                RemovePassphrase::class,     // admin-guard:remove-passphrase
                ClearPassphrases::class,     // admin-guard:clear-passphrases
            ]);
        }

        // ── Per-page gates & middleware aliases ───────────────────────────────
        //
        // Every entry in 'protected_pages' automatically receives:
        //   • An authorization gate  (e.g. 'viewHorizon', 'viewTelescope')
        //   • A middleware alias     (e.g. 'admin.horizon', 'admin.telescope')
        //
        // Applications can override any gate after the package has booted.

        $this->app->booted(function () {
            $router = $this->app['router'];
            $pages  = config('admin-dashboard-guard.protected_pages', []);

            foreach ($pages as $key => $page) {
                // ── Middleware alias ───────────────────────────────────────────
                $router->aliasMiddleware(
                    'admin.'.$key,
                    AuthenticateAdminForDashboard::class.':'.$key
                );

                // ── Authorization gate ────────────────────────────────────────
                $gateName = $page['gate'] ?? ('view'.ucfirst($key));

                if ($gateName !== null) {
                    Gate::define($gateName, function ($user = null) {
                        return auth(config('admin-dashboard-guard.guard', 'admin'))->check();
                    });
                }
            }
        });
    }
}
