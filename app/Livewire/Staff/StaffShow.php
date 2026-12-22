<?php

namespace App\Livewire\Staff;

use App\Mail\SalaryPaidMail;
use App\Models\SalaryPayment;
use App\Models\Staff;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class StaffShow extends Component
{
    public Staff $staff;

    // Formulaire paiement salaire
    public bool   $showPayForm       = false;
    public int    $netPaid           = 0;
    public int    $advanceDeducted   = 0;
    public int    $otherDeductions   = 0;
    public string $deductionReason   = '';
    public string $payMethod         = 'especes';

    public function mount(Staff $staff): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        abort_if($staff->school_id !== auth()->user()->school_id, 403);
        $this->staff  = $staff->load(['salaryPayments' => fn($q) => $q->orderByDesc('paid_at')->limit(12)]);
        $this->netPaid = $staff->base_salary;
    }

    public function openPayForm(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        $this->netPaid         = $this->staff->base_salary;
        $this->advanceDeducted = 0;
        $this->otherDeductions = 0;
        $this->deductionReason = '';
        $this->payMethod       = 'especes';
        $this->showPayForm     = true;
    }

    public function updatedAdvanceDeducted(): void { $this->recalcNet(); }
    public function updatedOtherDeductions(): void { $this->recalcNet(); }

    private function recalcNet(): void
    {
        $this->netPaid = max(0, $this->staff->base_salary - $this->advanceDeducted - $this->otherDeductions);
    }

    public function saveSalary(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        $schoolId = auth()->user()->school_id;

        $this->validate([
            'netPaid'         => 'required|integer|min:1',
            'advanceDeducted' => 'integer|min:0',
            'otherDeductions' => 'integer|min:0',
            'payMethod'       => 'required|in:especes,virement,mobile_money',
        ]);

        $period = now()->format('Y-m');

        $exists = SalaryPayment::where('staff_id', $this->staff->id)
            ->where('period', $period)
            ->exists();

        if ($exists) {
            $this->addError('netPaid', 'Un paiement existe déjà pour ce mois.');
            return;
        }

        $salaryPayment = SalaryPayment::create([
            'staff_id'         => $this->staff->id,
            'school_id'        => $schoolId,
            'period'           => $period,
            'base_salary'      => $this->staff->base_salary,
            'advance_deducted' => $this->advanceDeducted,
            'other_deductions' => $this->otherDeductions,
            'deduction_reason' => $this->deductionReason ?: null,
            'net_paid'         => $this->netPaid,
            'payment_method'   => $this->payMethod,
            'paid_at'          => now()->toDateString(),
            'recorded_by'      => auth()->id(),
        ]);

        $this->staff->load(['salaryPayments' => fn($q) => $q->orderByDesc('paid_at')->limit(12)]);
        $this->showPayForm = false;
        session()->flash('success', 'Salaire enregistré — ' . $salaryPayment->receipt_ref);

        // Envoyer confirmation par e-mail au directeur connecté
        try {
            $salaryPayment->load('staff.school');
            Mail::to(auth()->user()->email)->send(new SalaryPaidMail($salaryPayment));
        } catch (\Throwable) {
            // Echec mail silencieux
        }
    }

    public function render()
    {
        $period      = now()->format('Y-m');
        $monthStatus = $this->staff->currentMonthStatus($period);

        return view('livewire.staff.staff-show', compact('period', 'monthStatus'))
            ->layout('layouts.app', ['title' => $this->staff->full_name]);
    }
}
