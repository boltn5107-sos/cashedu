<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function show(Payment $payment)
    {
        abort_if($payment->school_id !== auth()->user()->school_id, 403);

        $payment->load([
            'school',
            'enrollment.student',
            'enrollment.classRoom',
            'enrollment.payments',
            'enrollment.classRoom.feeStructures',
            'recorder',
        ]);

        $pdf = Pdf::loadView('pdf.receipt', compact('payment'))
            ->setPaper('a5', 'portrait');

        $filename = 'recu-' . $payment->receipt_number . '.pdf';

        return $pdf->stream($filename);
    }
}
