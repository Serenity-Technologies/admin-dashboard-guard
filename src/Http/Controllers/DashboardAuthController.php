<?php

namespace SerenityTechnologies\AdminDashboardGuard\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use SerenityTechnologies\AdminDashboardGuard\Concerns\ResolveModelTrait;

class DashboardAuthController extends Controller
{
    use ResolveModelTrait;
    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Resolve the configured model class. Throws if not set.
     */
    private function model(): string
    {
        return $this->resolveModel();
    }

    /**
     * Resolve the theme colour for a given tool from its page config.
     */
    private function themeColor(string $tool): string
    {
        $cfg = config("admin-dashboard-guard.protected_pages.{$tool}", []);

        if (! empty($cfg['theme_color'])) {
            return $cfg['theme_color'];
        }

        // Legacy fallback for apps that still use the old top-level 'theme_colors' key.
        $colors = config('admin-dashboard-guard.theme_colors', []);

        return $colors[$tool] ?? 'blue';
    }

    /**
     * Resolve the URL path for a given tool from its page config.
     */
    private function toolPath(string $tool): string
    {
        return config("admin-dashboard-guard.protected_pages.{$tool}.path", $tool);
    }

    // ── Actions ───────────────────────────────────────────────────────────────

    /**
     * Show the passphrase entry form.
     *
     * @param  string  $tool  Matches a key in config('admin-dashboard-guard.protected_pages').
     */
    public function showPassphraseForm(string $tool): Response
    {
        return response()->view('admin-dashboard-guard::passphrase-login', [
            'toolName' => ucfirst($tool),
            'toolPath' => $this->toolPath($tool),
            'themeColor' => $this->themeColor($tool),
        ], 401);
    }

    /**
     * Verify the passphrase and redirect to the password form.
     */
    public function verifyPassphrase(Request $request, string $tool): Response|RedirectResponse
    {
        $passphrase = $request->input('passphrase');

        if (! $passphrase) {
            return response('Unauthorized', 401);
        }

        $cfg = config("admin-dashboard-guard.protected_pages.{$tool}", []);
        $prefix = $cfg['session_prefix'] ?? $tool;
        $passphraseTtl = $cfg['passphrase_ttl'] ?? 10;
        $passphraseColumn = config('admin-dashboard-guard.passphrase_column', 'passphrase');
        $modelClass = $this->model();

        $admin = $modelClass::whereNotNull($passphraseColumn)
            ->get()
            ->first(fn ($a) => Hash::check($passphrase, $a->{$passphraseColumn}));

        if ($admin && $this->authorizeAdmin($admin, $request, $tool)) {
            $request->session()->put("{$prefix}_passphrase_verified_admin_id", $admin->getKey());
            $request->session()->put("{$prefix}_passphrase_verified_at", now()->addMinutes($passphraseTtl)->timestamp);
            $request->session()->save();

            return redirect()->route("{$tool}.password");
        }

        return response('Unauthorized', 401);
    }

    /**
     * Show the password entry form.
     */
    public function showPasswordForm(Request $request, string $tool): Response|RedirectResponse
    {
        $cfg = config("admin-dashboard-guard.protected_pages.{$tool}", []);
        $prefix = $cfg['session_prefix'] ?? $tool;

        $phraseKey = "{$prefix}_passphrase_verified_admin_id";
        $phraseExpKey = "{$prefix}_passphrase_verified_at";

        if ($request->session()->has($phraseKey) &&
            $request->session()->get($phraseExpKey) > now()->timestamp) {

            $admin = ($this->model())::find($request->session()->get($phraseKey));

            if (! $admin || ! $this->authorizeAdmin($admin, $request, $tool)) {
                return redirect()->to($this->toolPath($tool));
            }

            return response()->view('admin-dashboard-guard::password-login', [
                'admin' => $admin,
                'toolName' => ucfirst($tool),
                'toolPath' => $this->toolPath($tool),
                'themeColor' => $this->themeColor($tool),
            ]);
        }

        return redirect()->to($this->toolPath($tool));
    }

    /**
     * Verify the password and authenticate the admin for the session.
     */
    public function verifyPassword(Request $request, string $tool): Response|RedirectResponse
    {
        $cfg = config("admin-dashboard-guard.protected_pages.{$tool}", []);
        $prefix = $cfg['session_prefix'] ?? $tool;

        $phraseKey = "{$prefix}_passphrase_verified_admin_id";
        $phraseExpKey = "{$prefix}_passphrase_verified_at";
        $authKey = "{$prefix}_authenticated_admin_id";
        $authExpKey = "{$prefix}_session_expires_at";
        $passwordColumn = config('admin-dashboard-guard.password_column', 'password');

        if ($request->session()->has($phraseKey) &&
            $request->session()->get($phraseExpKey) > now()->timestamp) {

            $modelClass = $this->model();
            $admin = $modelClass::find($request->session()->get($phraseKey));

            if (! $admin || ! $this->authorizeAdmin($admin, $request, $tool)) {
                return redirect()->to($this->toolPath($tool));
            }

            $password = $request->input('password');

            if ($password) {
                if (Hash::check($password, $admin->{$passwordColumn})) {
                    if ($this->authorizeAdmin($admin, $request, $tool)) {
                        $sessionTtl = $cfg['session_ttl'] ?? 60;
                        $guard = config('admin-dashboard-guard.guard', 'admin');

                        $request->session()->forget([$phraseKey, $phraseExpKey]);
                        $request->session()->put($authKey, $admin->getKey());
                        $request->session()->put($authExpKey, now()->addMinutes($sessionTtl)->timestamp);
                        $request->session()->save();

                        Auth::guard($guard)->setUser($admin);

                        return redirect()->to($this->toolPath($tool));
                    }
                }

                return response()->view('admin-dashboard-guard::password-login', [
                    'error' => 'Invalid password.',
                    'admin' => $admin,
                    'toolName' => ucfirst($tool),
                    'toolPath' => $this->toolPath($tool),
                    'themeColor' => $this->themeColor($tool),
                ], 401);
            }
        }

        return redirect()->to($this->toolPath($tool));
    }
}
