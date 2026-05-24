<?php

namespace SerenityTechnologies\AdminDashboardGuard\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminPassphrase extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  string  $passphrase  The plain-text passphrase to include in the email.
     * @param string $subject  Optional custom email subject.
     */
    public function __construct(
        public readonly string $passphrase,
        public string          $subject = 'Admin Dashboard Access Passphrase',
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subject);
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin-dashboard-guard::emails.admin-passphrase',
        );
    }
}
