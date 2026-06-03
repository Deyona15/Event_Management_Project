<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $replyMessage;
    public $clientName;

    public function __construct($clientName, $replyMessage)
    {
        $this->clientName = $clientName;
        $this->replyMessage = $replyMessage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Response to your Event Inquiry',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry_reply',
        );
    }
}