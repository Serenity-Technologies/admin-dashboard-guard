<?php

namespace SerenityTechnologies\AdminDashboardGuard\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SerenityTechnologies\AdminDashboardGuard\Mail\AdminPassphrase;

class GeneratePassphrases extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin-guard:generate-passphrases
                            {--bcc=  : An optional BCC email address for every passphrase notification}
                            {--length=32 : Length of each generated passphrase}
                            {--delay=1 : Hours before passphrases are automatically removed}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate and email one-time passphrases for every admin account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $delay  = (int) $this->option('delay');
        $length = max(16, (int) $this->option('length'));
        $bcc    = $this->option('bcc');

        $modelClass = $this->resolveModel();
        $admins     = $modelClass::all();

        if ($admins->isEmpty()) {
            $this->warn('No admin accounts found.');

            return self::SUCCESS;
        }

        $passphraseColumn = config('admin-dashboard-guard.passphrase_column', 'passphrase');

        foreach ($admins as $admin) {
            $passphrase = Str::random($length);

            $admin->{$passphraseColumn} = Hash::make($passphrase);
            $admin->save();

            $mailer = Mail::to($admin);

            if ($bcc) {
                $mailer->bcc($bcc);
            }

            $mailer->send(new AdminPassphrase($passphrase));

            Artisan::queue('admin-guard:remove-passphrase', [
                'email' => $admin->email,
            ])->delay(now()->addHours($delay));

            $this->info("Admin : {$admin->name} ({$admin->email})");
            $this->line("Passphrase : <comment>{$passphrase}</comment>");
            $this->line("Auto-removes in <comment>{$delay}</comment> hour(s).");
            $this->line(str_repeat('-', 40));
        }

        $this->info('Passphrases generated for all admin accounts.');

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
