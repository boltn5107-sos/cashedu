<?php

namespace App\Livewire\Admin;

use App\Models\Payment;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Livewire\Component;

class AdminDashboard extends Component
{
    public function render()
    {
        $stats = [
            'schools'      => School::count(),
            'students'     => Student::count(),
            'users'        => User::count(),
            'total_fcfa'   => Payment::sum('amount'),
        ];

        $schools = School::withCount(['students', 'users', 'payments'])
            ->with('users')
            ->latest()
            ->get();

        return view('livewire.admin.dashboard', compact('stats', 'schools'))
            ->layout('layouts.admin', ['title' => 'Administration CashEdu']);
    }
}
