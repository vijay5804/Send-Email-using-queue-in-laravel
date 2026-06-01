<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public $mailData)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Test Mail using Queue',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.test',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}