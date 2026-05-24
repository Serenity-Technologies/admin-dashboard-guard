<?php

namespace SerenityTechnologies\AdminDashboardGuard\Concerns;

use Illuminate\Console\Command;
use RuntimeException;

trait ResolveModelTrait
{
    /**
     * Resolve the configured model class. Throws if not set.
     */
    protected function resolveModel(): string
    {
        $model = config('admin-dashboard-guard.model');
        $message = '[admin-dashboard-guard] No model configured. ' .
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
}