<?php

namespace App\Mail;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BalanceReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enrollment $enrollment) {}

    public function envelope(): Envelope
    {
        $school = $this->enrollment->student->school;

        return new Envelope(
            subject: "Rappel de frais scolaires – {$school->name}",
            replyTo: $school->email ? [$school->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.balance-reminder');
    }
}
