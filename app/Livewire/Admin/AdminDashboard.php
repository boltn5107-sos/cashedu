<?php

namespace App\Livewire\Admin;

use App\Models\Payment;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Livewire\Component;

class AdminDashboard extends Component
{
    public string $search = '';

    public function extendSubscription(int $schoolId): void
    {
        $school  = School::findOrFail($schoolId);
        $current = ($school->subscription_expires_at && $school->subscription_expires_at->isFuture())
            ? $school->subscription_expires_at
            : now();

        $school->update([
            'subscription_expires_at' => $current->addYear(),
            'subscription_plan'       => $school->subscription_plan ?? 'pro',
        ]);

        session()->flash('success', "Abonnement de « {$school->name} » prolongé d'un an.");
    }

    public function setPlan(int $schoolId, string $plan): void
    {
        abort_if(!in_array($plan, ['gratuit', 'pro', 'ecole_plus'], true), 422);

        $school = School::findOrFail($schoolId);
        $school->update(['subscription_plan' => $plan]);
        session()->flash('success', "Plan de « {$school->name} » mis à jour.");
    }

    public function deleteSchool(int $schoolId): void
    {
        $school = School::findOrFail($schoolId);
        // Supprimer les utilisateurs orphelins, l'école et tout son contenu en cascade
        $school->users()->update(['school_id' => null]);
        $school->delete();
        session()->flash('success', "École supprimée.");
    }

    public function render()
    {
        $stats = [
            'schools'    => School::count(),
            'students'   => Student::count(),
            'users'      => User::whereNotNull('school_id')->count(),
            'total_fcfa' => Payment::sum('amount'),
        ];

        $query = School::withCount(['students', 'users'])
            ->withSum('payments', 'amount')
            ->with(['users' => fn($q) => $q->whereIn('role', ['directeur'])->limit(1)])
            ->when($this->search, fn($q) =>
                $q->where(fn($q2) =>
                    $q2->where('name',  'ilike', "%{$this->search}%")
                       ->orWhere('city', 'ilike', "%{$this->search}%")
                       ->orWhere('email','ilike', "%{$this->search}%")
                )
            )
            ->latest();

        $schools = $query->get()->map(function ($school) {
            $exp = $school->subscription_expires_at;
            $school->sub_status = match (true) {
                !$exp                          => 'unlimited',
                $exp->isPast()                 => 'expired',
                $exp->diffInDays(now()) <= 30  => 'expiring',
                default                        => 'active',
            };
            return $school;
        });

        $recentSchools = School::latest()->limit(5)->get();

        return view('livewire.admin.dashboard', compact('stats', 'schools', 'recentSchools'))
            ->layout('layouts.admin', ['title' => 'Administration CashEdu']);
    }
}
