<?php

namespace SerenityTechnologies\AdminDashboardGuard\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SerenityTechnologies\AdminDashboardGuard\Mail\AdminPassphrase;

class GeneratePassphrase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin-guard:generate-passphrase
                            {email : The email address of the admin account}
                            {--bcc=  : An optional BCC email address for the passphrase notification}
                            {--length=32 : Length of the generated passphrase}
                            {--delay=1 : Hours before the passphrase is automatically removed}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a one-time passphrase for a single admin account and email it';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email  = $this->argument('email');
        $delay  = (int) $this->option('delay');
        $length = max(16, (int) $this->option('length'));
        $bcc    = $this->option('bcc');

        $modelClass = $this->resolveModel();
        $admin      = $modelClass::where('email', $email)->first();

        if (! $admin) {
            $this->error("No admin found with email: {$email}");

            return self::FAILURE;
        }

        $passphrase = Str::random($length);

        $admin->{config('admin-dashboard-guard.passphrase_column', 'passphrase')} = Hash::make($passphrase);
        $admin->save();

        $mailer = Mail::to($admin);

        if ($bcc) {
            $mailer->bcc($bcc);
        }

        $mailer->send(new AdminPassphrase($passphrase));

        // Schedule auto-removal
        Artisan::queue('admin-guard:remove-passphrase', [
            'email' => $email,
        ])->delay(now()->addHours($delay));

        $this->info("Passphrase generated for: {$admin->name} ({$admin->email})");
        $this->line("Passphrase : <comment>{$passphrase}</comment>");
        $this->line("Auto-removes in <comment>{$delay}</comment> hour(s).");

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
