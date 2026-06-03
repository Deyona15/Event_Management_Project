<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Account Approved - Event MS',
        );
    }

    public function content(): Content
{
    return new Content(
        view: 'emails.account_approved',
        with: [
            'user' => $this->user, // Pass the whole object
        ],
    );
}

    public function attachments(): array
    {
        return [];
    }
}