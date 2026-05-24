<?php

namespace SerenityTechnologies\AdminDashboardGuard\Console\Commands;

use Illuminate\Console\Command;
use SerenityTechnologies\AdminDashboardGuard\Concerns\ResolveModelTrait;

class RemovePassphrase extends Command
{
    use ResolveModelTrait;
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
}
