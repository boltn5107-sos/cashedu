<?php

namespace App\Livewire\Staff;

use App\Models\Staff;
use Livewire\Component;

class StaffList extends Component
{
    public string $search = '';
    public string $filter = ''; // '', 'Enseignant', 'Admin.'

    public function render()
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        $school = auth()->user()->school;
        abort_if(!$school, 403, 'Accès réservé aux comptes liés à une école.');
        $period = now()->format('Y-m');

        $staffList = Staff::where('school_id', $school->id)
            ->when($this->search, fn($q) =>
                $q->where(fn($q2) =>
                    $q2->where('first_name', 'ilike', "%{$this->search}%")
                       ->orWhere('last_name',  'ilike', "%{$this->search}%")
                       ->orWhere('role',       'ilike', "%{$this->search}%")
                )
            )
            ->when($this->filter === 'Enseignant', fn($q) => $q->where('role', 'Enseignant'))
            ->when($this->filter === 'Admin.', fn($q) => $q->whereIn('role', ['Secrétaire', 'Comptable', 'Surveillant', 'Entretien']))
            ->with(['salaryPayments' => fn($q) => $q->where('period', $period)])
            ->orderBy('last_name')
            ->get()
            ->map(function ($staff) use ($period) {
                $staff->month_status = $staff->currentMonthStatus($period);
                return $staff;
            });

        $totalSalary   = $staffList->sum('base_salary');
        $totalPaid     = $staffList->filter(fn($s) => $s->month_status === 'paye')->sum('base_salary');

        return view('livewire.staff.staff-list', compact('staffList', 'period', 'totalSalary', 'totalPaid'))
            ->layout('layouts.app', ['title' => 'Personnel']);
    }
}
