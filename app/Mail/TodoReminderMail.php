<?php

namespace App\Mail;

use App\Models\Todo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TodoReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Todo $todo) 
    {
        //
    }

    public function Envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengingat Kegiatan: Deadline Kegiatan Kamu Besok!',
        );
    }

    /**
     * Get the message envelope.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.todo-reminder',
        );
    }

}
