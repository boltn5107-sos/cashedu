<?php

namespace App\Mail;

use App\Models\SalaryPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SalaryPaidMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SalaryPayment $salaryPayment) {}

    public function envelope(): Envelope
    {
        $staff = $this->salaryPayment->staff;

        return new Envelope(
            subject: "Salaire enregistré – {$staff->full_name}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.salary-paid');
    }
}
