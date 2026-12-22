<?php

namespace App\Livewire\Staff;

use App\Models\Staff;
use Livewire\Component;

class StaffShow extends Component
{
    public Staff $staff;

    public function mount(Staff $staff): void
    {
        abort_if($staff->school_id !== auth()->user()->school_id, 403);

        $this->staff = $staff->load(['salaryPayments' => fn($q) => $q->orderByDesc('paid_at')->limit(12)]);
    }

    public function render()
    {
        $period = now()->format('Y-m');
        $monthStatus = $this->staff->currentMonthStatus($period);

        return view('livewire.staff.staff-show', compact('period', 'monthStatus'))
            ->layout('layouts.app', ['title' => $this->staff->full_name]);
    }
}
