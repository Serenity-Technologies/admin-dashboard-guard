<?php

namespace SerenityTechnologies\AdminDashboardGuard\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use RuntimeException;
use SerenityTechnologies\AdminDashboardGuard\Concerns\ResolveModelTrait;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAdminForDashboard
{
    use ResolveModelTrait;

    /**
     * The callback used to authorize the admin.
     *
     * @var (Closure(mixed, Request, string): bool)|null
     */
    protected static ?Closure $authCallback = null;

    /**
     * Register a custom callback to authorize the admin.
     *
     * @param  Closure(mixed, Request, string): bool  $callback
     */
    public static function checkUsing(Closure $callback): void
    {
        static::$authCallback = $callback;
    }

    /**
     * Get the registered auth callback.
     *
     * @return (Closure(mixed, Request, string): bool)|null
     */
    public static function getAuthCallback(): ?Closure
    {
        return static::$authCallback;
    }

    /**
     * Handle an incoming request.
     *
     * @param  string  $tool  The key matching an entry in config('admin-dashboard-guard.protected_pages').
     *
     * @throws RuntimeException
     */
    public function handle(Request $request, Closure $next, string $tool = 'horizon'): Response
    {
        $modelClass = $this->resolveModel();

        $cfg = config("admin-dashboard-guard.protected_pages.{$tool}", []);

        $prefix = $cfg['session_prefix'] ?? $tool;
        $sessionTtl = $cfg['session_ttl'] ?? 60;
        $passphraseTtl = $cfg['passphrase_ttl'] ?? 10;
        $toolPath = $cfg['path'] ?? $tool;
        $stealthMode = $cfg['stealth_mode'] ?? config('admin-dashboard-guard.stealth_mode', false);

        $guard = config('admin-dashboard-guard.guard', 'admin');
        $passphraseColumn = config('admin-dashboard-guard.passphrase_column', 'passphrase');
        $passwordColumn = config('admin-dashboard-guard.password_column', 'password');

        $authKey = "{$prefix}_authenticated_admin_id";
        $authExpKey = "{$prefix}_session_expires_at";
        $phraseKey = "{$prefix}_passphrase_verified_admin_id";
        $phraseExpKey = "{$prefix}_passphrase_verified_at";

        // ── 1. Valid fully-authenticated session ─────────────────────────────
        if ($request->session()->exists($authKey) &&
            $request->session()->get($authExpKey) > now()->timestamp) {

            $adminId = $request->session()->get($authKey);
            $admin = $modelClass::find((string) $adminId);

            if ($admin && $this->authorizeAdmin($admin, $request, $tool)) {
                // login() regenerates the session, so we must re-set the
                // custom keys after it — otherwise they're flushed.
                Auth::guard($guard)->login($admin);

                // Re-establish our custom auth tracking keys.
                $request->session()->put($authKey, (string) $admin->getKey());
                $request->session()->put($authExpKey, now()->addMinutes($sessionTtl)->timestamp);

                return $next($request);
            }
        }

        // Expire stale full-auth session
        if ($request->session()->exists($authKey)) {
            $request->session()->forget([$authKey, $authExpKey]);
        }

        // ── 2. Passphrase submitted (GET query-string) ────────────────────────
        $urlKey = config('admin-dashboard-guard.url_key', 'passphrase');
        $passphrase = $request->input($urlKey);

        if ($passphrase) {
            $admin = $modelClass::whereNotNull($passphraseColumn)
                ->get()
                ->first(fn ($a) => Hash::check($passphrase, $a->{$passphraseColumn}));

            if ($admin && $this->authorizeAdmin($admin, $request, $tool)) {
                $request->session()->put($phraseKey, $admin->getKey());
                $request->session()->put($phraseExpKey, now()->addMinutes($passphraseTtl)->timestamp);
                $request->session()->save();

                return redirect()->to(route("{$tool}.password"));
            }

            // Bad passphrase — in stealth mode pretend the page doesn't exist.
            if ($stealthMode) {
                app()->abort(404);
            }

            return app()->abort(401);
        }

        // ── 3. Password step (GET or POST to /{tool-path}/password) ───────────
        if ($request->is("{$toolPath}/password")) {
            if (Session::exists($phraseKey) &&
                $request->session()->get($phraseExpKey) > now()->timestamp) {

                $admin = $modelClass::find($request->session()->get($phraseKey));

                if (! $admin || ! $this->authorizeAdmin($admin, $request, $tool)) {
                    return app()->abort(404);
                }

                if ($request->isMethod('post')) {
                    $password = $request->input('password');

                    if ($password && Hash::check($password, $admin->{$passwordColumn})) {
                        if ($this->authorizeAdmin($admin, $request, $tool)) {
                            $request->session()->forget([$phraseKey, $phraseExpKey]);

                            Auth::guard($guard)->login($admin);

                            // login() regenerates the session, so set custom keys AFTER it.
                            $request->session()->put($authKey, (string) $admin->getKey());
                            $request->session()->put($authExpKey, now()->addMinutes($sessionTtl)->timestamp);

                            return redirect()->to('/'.$toolPath);
                        }
                    }

                    return response()->view('admin-dashboard-guard::password-login', [
                        'error' => 'Invalid password.',
                        'admin' => $admin,
                        'toolName' => ucfirst($tool),
                        'toolPath' => $toolPath,
                        'themeColor' => $this->themeColor($tool, $cfg),
                    ], 401);
                }

                // GET — show the password form
                return response()->view('admin-dashboard-guard::password-login', [
                    'admin' => $admin,
                    'toolName' => ucfirst($tool),
                    'toolPath' => $toolPath,
                    'themeColor' => $this->themeColor($tool, $cfg),
                ]);
            }

            // Passphrase window expired or not yet verified
            return app()->abort(401);
        }

        // ── 4. Optional Sanctum bearer-token fallback ────────────────────────
        if (config('admin-dashboard-guard.sanctum_support', true) &&
            class_exists(Laravel\Sanctum\PersonalAccessToken::class)) {

            $token = $request->bearerToken();

            if ($token) {
                $accessToken = Laravel\Sanctum\PersonalAccessToken::findToken($token);

                if ($accessToken && ! $accessToken->expires_at?->isPast()) {
                    $tokenable = $accessToken->tokenable;

                    if ($tokenable instanceof $modelClass && $this->authorizeAdmin($tokenable, $request, $tool)) {
                        Auth::guard($guard)->setUser($tokenable);

                        return $next($request);
                    }
                }
            }
        }

        // ── 5. No credentials ─────────────────────────────────────────────────
        //
        // Stealth mode: return 404 so the existence of the auth wall is not
        // revealed. The only entry point is supplying the passphrase via the
        // URL query string: GET /{tool-path}?passphrase=<secret>
        if ($stealthMode) {
            app()->abort(404);
        }

        // Normal mode: show the passphrase entry form.
        return response()->view('admin-dashboard-guard::passphrase-login', [
            'toolName' => ucfirst($tool),
            'toolPath' => $toolPath,
            'themeColor' => $this->themeColor($tool, $cfg),
        ], 401);
    }

    /**
     * Resolve the theme colour for a given tool.
     * Checks the per-page config first, then falls back to the legacy
     * 'theme_colors' map, then 'blue'.
     */
    private function themeColor(string $tool, array $cfg = []): string
    {
        if (! empty($cfg['theme_color'])) {
            return $cfg['theme_color'];
        }

        // Legacy fallback for apps that still use the old 'theme_colors' key.
        $colors = config('admin-dashboard-guard.theme_colors', []);

        return $colors[$tool] ?? 'blue';
    }
}
