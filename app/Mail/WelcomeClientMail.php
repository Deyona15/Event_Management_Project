<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeClientMail extends Mailable
{
    use Queueable, SerializesModels;

    // These public variables will be available automatically in your email view
    public $user;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Get the message envelope (The Subject Line).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to EventMS - Your Login Details',
        );
    }

    /**
     * Get the message content definition (The View File).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome_client', // Make sure this file exists in resources/views/emails/
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}