<?php

namespace App\Livewire\Payments;

use App\Mail\PaymentReceiptMail;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class PaymentCreate extends Component
{
    public ?Student $student = null;
    public ?Enrollment $enrollment = null;

    public string $search   = '';
    public int    $amount   = 0;
    public string $method   = 'especes';
    public string $label    = '';
    public bool   $showConfirm = false;

    public ?Payment $createdPayment = null;

    public function mount(?Student $student = null): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);

        if ($student?->exists) {
            $this->selectStudent($student->id);
        }
    }

    public function getStudentsProperty()
    {
        if (strlen($this->search) < 2) return collect();

        $school = auth()->user()->school;
        $year   = $school->activeYear();

        return Student::where('school_id', $school->id)
            ->where(fn($q) =>
                $q->where('first_name', 'ilike', "%{$this->search}%")
                  ->orWhere('last_name',  'ilike', "%{$this->search}%")
            )
            ->with(['enrollments' => fn($q) => $q->where('academic_year_id', $year?->id)
                ->with(['classRoom', 'payments', 'classRoom.feeStructures'])])
            ->limit(10)
            ->get();
    }

    public function selectStudent(int $id): void
    {
        $school = auth()->user()->school;
        $year   = $school->activeYear();

        $this->student = Student::where('school_id', $school->id)->with([
            'enrollments' => fn($q) => $q->where('academic_year_id', $year?->id)
                ->with(['classRoom.feeStructures', 'payments'])
        ])->findOrFail($id);

        $this->enrollment = $this->student->enrollments->first();
        $this->amount     = $this->enrollment ? max(0, $this->enrollment->balance()) : 0;
        $this->label      = 'Scolarité ' . now()->locale('fr')->isoFormat('MMMM YYYY');
        $this->search     = '';
    }

    public function confirmPayment(): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);
        $this->validate([
            'amount' => 'required|integer|min:1',
            'method' => 'required|in:especes,mobile_money,virement',
            'label'  => 'required|string',
        ]);

        $this->showConfirm = true;
    }

    public function savePayment(): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);
        if (!$this->enrollment) return;

        $payment = Payment::create([
            'school_id'      => auth()->user()->school_id,
            'enrollment_id'  => $this->enrollment->id,
            'label'          => $this->label,
            'amount'         => $this->amount,
            'payment_method' => $this->method,
            'paid_at'        => now(),
            'recorded_by'    => auth()->id(),
        ]);

        $this->createdPayment = $payment->load(['enrollment.student', 'school']);
        $this->showConfirm    = false;

        // Envoyer reçu par e-mail si l'adresse du parent est renseignée
        $parentEmail = $this->createdPayment->enrollment->student->parent_email;
        if ($parentEmail) {
            try {
                Mail::to($parentEmail)->send(new PaymentReceiptMail($this->createdPayment));
            } catch (\Throwable) {
                // Echec mail silencieux — le paiement est quand même enregistré
            }
        }
    }

    public function newPayment(): void
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.payments.payment-create')
            ->layout('layouts.app', ['title' => 'Encaisser']);
    }
}
