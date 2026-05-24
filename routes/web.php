<?php

use Illuminate\Support\Facades\Route;
use SerenityTechnologies\AdminDashboardGuard\Http\Controllers\DashboardAuthController;

/*
|--------------------------------------------------------------------------
| Admin Dashboard Guard Routes
|--------------------------------------------------------------------------
|
| Routes are generated dynamically from the 'protected_pages' config key,
| so any page you add there automatically gets the password-entry routes
| registered without touching this file.
|
| The 'web' middleware group is applied explicitly so that the session
| store (StartSession) is always available, regardless of how the host
| application's global middleware is structured.
|
*/

Route::middleware('web')->group(function () {
    foreach (config('admin-dashboard-guard.protected_pages', []) as $tool => $page) {
        $toolPath = $page['path'] ?? $tool;

        Route::get("{$toolPath}/password", [DashboardAuthController::class, 'showPasswordForm'])
            ->defaults('tool', $tool)
            ->name("{$tool}.password");

        Route::post("{$toolPath}/password", [DashboardAuthController::class, 'verifyPassword'])
            ->defaults('tool', $tool)
            ->name("{$tool}.verify-password");
    }
});
