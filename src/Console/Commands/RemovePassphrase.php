<?php

namespace SerenityTechnologies\AdminDashboardGuard\Console\Commands;

use Illuminate\Console\Command;

class RemovePassphrase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin-guard:remove-passphrase
                            {email : The email address of the admin whose passphrase should be removed}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove (revoke) the passphrase for a single admin account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email      = $this->argument('email');
        $modelClass = $this->resolveModel();
        $admin      = $modelClass::where('email', $email)->first();

        if (! $admin) {
            $this->error("No admin found with email: {$email}");

            return self::FAILURE;
        }

        $passphraseColumn = config('admin-dashboard-guard.passphrase_column', 'passphrase');

        $admin->{$passphraseColumn} = null;
        $admin->save();

        $this->info("Passphrase removed for: {$admin->name} ({$admin->email})");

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
