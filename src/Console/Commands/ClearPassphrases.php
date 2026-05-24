<?php

namespace SerenityTechnologies\AdminDashboardGuard\Console\Commands;

use Illuminate\Console\Command;
use SerenityTechnologies\AdminDashboardGuard\Concerns\ResolveModelTrait;

class ClearPassphrases extends Command
{
    use ResolveModelTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin-guard:clear-passphrases
                            {--force : Skip the confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear (revoke) passphrases for all admin accounts';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! $this->option('force') &&
            ! $this->confirm('This will revoke passphrases for ALL admins. Continue?')) {
            $this->line('Aborted.');

            return self::SUCCESS;
        }

        $modelClass = $this->resolveModel();
        $passphraseColumn = config('admin-dashboard-guard.passphrase_column', 'passphrase');

        $count = $modelClass::whereNotNull($passphraseColumn)
            ->update([$passphraseColumn => null]);

        $this->info("Passphrases cleared for {$count} admin account(s).");

        return self::SUCCESS;
    }

    /**
     * Resolve the model class from config.
     */
    private function resolveModel(): string
    {
        $model = config('admin-dashboard-guard.model');

        if (! $model) {
            $this->error(
                '[admin-dashboard-guard] No model configured. ' .
                'Set ADMIN_DASHBOARD_MODEL in your .env or publish config/admin-dashboard-guard.php.'
            );
            exit(self::FAILURE);
        }

        return $model;
    }
}
