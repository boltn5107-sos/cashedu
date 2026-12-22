<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment) {}

    public function envelope(): Envelope
    {
        $school  = $this->payment->school;
        $student = $this->payment->enrollment->student;

        return new Envelope(
            subject: "Reçu de paiement – {$school->name}",
            replyTo: $school->email ? [$school->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-receipt');
    }
}
