<?php

namespace App\Livewire;

use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Staff;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $school  = auth()->user()->school;
        $year    = $school?->activeYear();
        $now     = now();
        $period  = $now->format('Y-m');

        // Recettes & dépenses du mois — 2 requêtes agrégées, pas de boucle
        $collected = Payment::where('school_id', $school?->id)
            ->whereYear('paid_at', $now->year)->whereMonth('paid_at', $now->month)
            ->sum('amount');

        $expenses = Expense::where('school_id', $school?->id)
            ->whereYear('spent_at', $now->year)->whereMonth('spent_at', $now->month)
            ->sum('amount');

        $totalPaid = Payment::where('school_id', $school?->id)
            ->whereYear('paid_at', $now->year)
            ->sum('amount');

        // Un seul chargement des inscriptions avec toutes les relations nécessaires
        $expected   = 0;
        $lateCount  = 0;
        $lateAmount = 0;

        if ($year) {
            $enrollments = Enrollment::where('academic_year_id', $year->id)
                ->with(['classRoom.feeStructures', 'payments'])
                ->get();

            foreach ($enrollments as $e) {
                foreach ($e->classRoom->feeStructures as $fee) {
                    $expected += match ($fee->frequency) {
                        'mensuel'     => $fee->amount * 10,
                        'trimestriel' => $fee->amount * 3,
                        default       => $fee->amount,
                    };
                }
                $balance = $e->balance();
                if ($balance > 0) {
                    $lateCount++;
                    $lateAmount += $balance;
                }
            }
        }

        $remaining = max(0, $expected - $totalPaid);
        $percent   = $expected > 0 ? min(100, round(($totalPaid / $expected) * 100)) : 0;

        // Personnel : un seul chargement avec les paiements du mois pré-chargés
        $staffList = Staff::where('school_id', $school?->id)
            ->where('status', 'actif')
            ->with(['salaryPayments' => fn($q) => $q->where('period', $period)])
            ->get();

        $staffToPay = $staffList->filter(function ($s) use ($period) {
            $p = $s->salaryPayments->first();
            if (!$p) return true;
            return $p->net_paid < $s->base_salary;
        })->count();

        $staffRemaining = $staffList->sum(function ($s) {
            $p = $s->salaryPayments->first();
            return $p ? max(0, $s->base_salary - $p->net_paid) : $s->base_salary;
        });

        $hasClasses = !$school || ClassRoom::where('school_id', $school->id)->exists();

        return view('livewire.dashboard', compact(
            'collected', 'expenses', 'expected',
            'totalPaid', 'remaining', 'percent',
            'lateCount', 'lateAmount', 'staffToPay', 'staffRemaining',
            'hasClasses'
        ))->layout('layouts.app', ['title' => 'Accueil']);
    }
}
