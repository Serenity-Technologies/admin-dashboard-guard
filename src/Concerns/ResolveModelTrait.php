<?php

namespace SerenityTechnologies\AdminDashboardGuard\Concerns;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use RuntimeException;
use SerenityTechnologies\AdminDashboardGuard\Http\Middleware\AuthenticateAdminForDashboard;

trait ResolveModelTrait
{
    /**
     * Resolve the configured model class. Throws if not set.
     */
    protected function resolveModel(): string
    {
        $model = config('admin-dashboard-guard.model');
        $message = '[admin-dashboard-guard] No model configured. '.
            'Set ADMIN_DASHBOARD_MODEL in your .env or publish config/admin-dashboard-guard.php.';

        if (! $model) {
            if ($this instanceof Command) {
                $this->error($message);
                exit(self::FAILURE);
            }
            throw new RuntimeException($message);
        }

        return $model;
    }

    /**
     * Authorize the admin model using config-defined classes or a statically-registered callback.
     */
    protected function authorizeAdmin(mixed $admin, Request $request, string $tool): bool
    {
        if (! $admin) {
            return false;
        }

        // 1. Check statically registered callback first
        $callback = AuthenticateAdminForDashboard::getAuthCallback();
        if ($callback) {
            if (! call_user_func($callback, $admin, $request, $tool)) {
                return false;
            }
        }

        // 2. Check page-specific config condition class
        $cfg = config("admin-dashboard-guard.protected_pages.{$tool}", []);
        $pageConditionClass = $cfg['condition'] ?? null;
        if ($pageConditionClass) {
            $pageCondition = app($pageConditionClass);
            if (is_callable($pageCondition)) {
                if (! $pageCondition($admin, $request, $tool)) {
                    return false;
                }
            }
        }

        // 3. Check global config condition class
        $globalConditionClass = config('admin-dashboard-guard.condition');
        if ($globalConditionClass) {
            $globalCondition = app($globalConditionClass);
            if (is_callable($globalCondition)) {
                if (! $globalCondition($admin, $request, $tool)) {
                    return false;
                }
            }
        }

        return true;
    }
}
