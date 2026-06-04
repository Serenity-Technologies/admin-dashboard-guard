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
}
