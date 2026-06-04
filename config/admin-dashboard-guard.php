<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Guard Name
    |--------------------------------------------------------------------------
    |
    | The name of the Laravel auth guard used to authenticate the admin.
    | This guard must be defined in your application's config/auth.php.
    |
    */

    'guard' => env('ADMIN_DASHBOARD_GUARD', 'admin'),

    /*
    |--------------------------------------------------------------------------
    | Admin Model
    |--------------------------------------------------------------------------
    |
    | The fully-qualified Eloquent model class used to look up accounts.
    | The model must implement Illuminate\Contracts\Auth\Authenticatable
    | and have the columns referenced by 'passphrase_column' and
    | 'password_column' below.
    |
    | Example: App\Models\Admin::class
    |
    */

    'model' => env('ADMIN_DASHBOARD_MODEL', null),

    /*
    |--------------------------------------------------------------------------
    | Model Column Names
    |--------------------------------------------------------------------------
    |
    | The database column names used to verify credentials.
    |
    |   passphrase_column  – column that stores a Bcrypt-hashed passphrase
    |   password_column    – column that stores the Bcrypt-hashed password
    |
    */

    'passphrase_column' => env('ADMIN_DASHBOARD_PASSPHRASE_COLUMN', 'passphrase'),

    'password_column' => env('ADMIN_DASHBOARD_PASSWORD_COLUMN', 'password'),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Token Support (optional)
    |--------------------------------------------------------------------------
    |
    | When true, the middleware will also accept a valid Laravel Sanctum
    | personal-access token as an alternative to the session-based flow.
    | Requires laravel/sanctum to be installed.
    |
    */

    'sanctum_support' => env('ADMIN_DASHBOARD_SANCTUM', true),

    /*
    |--------------------------------------------------------------------------
    | Stealth Mode (global default)
    |--------------------------------------------------------------------------
    |
    | When true, unauthenticated requests to any protected page receive a
    | 404 "Not Found" response instead of the passphrase entry form.
    | The auth wall is invisible — the only way in is to carry the passphrase
    | directly in the URL query string:
    |
    |   https://yourdomain.com/horizon?passphrase=<secret>
    |
    | This can also be toggled per-page inside 'protected_pages' using the
    | 'stealth_mode' key, which overrides this global default.
    |
    */

    'stealth_mode' => env('ADMIN_DASHBOARD_STEALTH', false),

    'url_key' => env('ADMIN_DASHBOARD_URL_KEY', 'passphrase'),

    /*
    |--------------------------------------------------------------------------
    | Custom Condition Class
    |--------------------------------------------------------------------------
    |
    | An optional invokable/callable class name resolved from the container
    | to perform custom condition checks on the authenticated admin model.
    |
    | The class will receive ($admin, $request, $tool) and must return a boolean.
    |
    | Can also be registered per-page under 'protected_pages'.
    |
    */

    'condition' => env('ADMIN_DASHBOARD_CONDITION', null),

    /*
    |--------------------------------------------------------------------------
    | Protected Pages
    |--------------------------------------------------------------------------
    |
    | Define every admin-restricted page the guard should protect here.
    | Each key is the "tool name" (used as a route name prefix, session
    | namespace, middleware alias, and gate name).
    |
    | Available options per page:
    |
    |   path           – The URL path for the page (defaults to the key name).
    |   gate           – The authorization gate to define (defaults to "view{Ucfirst key}").
    |                    Set to null to skip gate registration for this page.
    |   session_prefix – Namespace for session keys (defaults to the key name).
    |   passphrase_ttl – Minutes the passphrase verification window is valid (default: 10).
    |   session_ttl    – Minutes the full authenticated session is valid (default: 60).
    |   theme_color    – A Tailwind colour name used in the login views (default: 'blue').
    |   stealth_mode   – When true, unauthenticated requests receive 404 instead of the
    |                    passphrase form. Access is only possible by supplying the passphrase
    |                    as a URL query param: /{path}?passphrase=<secret>.
    |                    Overrides the global 'stealth_mode' setting for this page only.
    |   condition      – An optional invokable/callable class name resolved from the container
    |                    to perform custom condition checks on the authenticated admin model.
    |                    Overrides the global 'condition' setting for this page only.
    |
    | Built-in examples (Horizon & Telescope) are provided below.
    | Add or remove entries freely — the package registers everything dynamically.
    |
    */

    'protected_pages' => [

        'horizon' => [
            'path' => 'horizon',
            'gate' => 'viewHorizon',
            'session_prefix' => 'horizon',
            'passphrase_ttl' => 10,
            'session_ttl' => 60,
            'theme_color' => 'purple',
            // 'stealth_mode'   => true,  // override global default for this page
        ],

        'telescope' => [
            'path' => 'telescope',
            'gate' => 'viewTelescope',
            'session_prefix' => 'telescope',
            'passphrase_ttl' => 10,
            'session_ttl' => 60,
            'theme_color' => 'indigo',
            // 'stealth_mode'   => true,
        ],

        // Add any additional admin-restricted pages here, for example:
        //
        // 'pulse' => [
        //     'path'           => 'pulse',
        //     'gate'           => 'viewPulse',
        //     'session_prefix' => 'pulse',
        //     'passphrase_ttl' => 10,
        //     'session_ttl'    => 60,
        //     'theme_color'    => 'rose',
        // ],

    ],

];
