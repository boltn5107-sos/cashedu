<?php

namespace App\Livewire;

use App\Models\Enrollment;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Staff;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $school   = auth()->user()->school;
        $year     = $school?->activeYear();
        $now      = now();
        $month    = $now->month;
        $yearNum  = $now->year;

        // Recettes du mois
        $collected = Payment::where('school_id', $school?->id)
            ->whereYear('paid_at', $yearNum)
            ->whereMonth('paid_at', $month)
            ->sum('amount');

        // Dépenses du mois
        $expenses = Expense::where('school_id', $school?->id)
            ->whereYear('spent_at', $yearNum)
            ->whereMonth('spent_at', $month)
            ->sum('amount');

        // Total attendu (somme des frais annuels de tous les élèves inscrits)
        $expected = 0;
        if ($year) {
            $enrollments = Enrollment::where('academic_year_id', $year->id)
                ->with('classRoom.feeStructures')
                ->get();
            foreach ($enrollments as $enrollment) {
                foreach ($enrollment->classRoom->feeStructures as $fee) {
                    $expected += match ($fee->frequency) {
                        'mensuel'     => $fee->amount * 10,
                        'trimestriel' => $fee->amount * 3,
                        default       => $fee->amount,
                    };
                }
            }
        }

        // Total payé sur l'année
        $totalPaid = Payment::where('school_id', $school?->id)
            ->whereYear('paid_at', $yearNum)
            ->sum('amount');

        $remaining = max(0, $expected - $totalPaid);
        $percent   = $expected > 0 ? min(100, round(($totalPaid / $expected) * 100)) : 0;

        // Élèves en retard (ont un solde positif)
        $lateCount = 0;
        $lateAmount = 0;
        if ($year) {
            foreach (Enrollment::where('academic_year_id', $year->id)
                ->with(['classRoom.feeStructures', 'payments'])->get() as $e) {
                $balance = $e->balance();
                if ($balance > 0) {
                    $lateCount++;
                    $lateAmount += $balance;
                }
            }
        }

        // Salaires à payer ce mois
        $period = $now->format('Y-m');
        $staffToPay = Staff::where('school_id', $school?->id)
            ->where('status', 'actif')
            ->get()
            ->filter(fn($s) => $s->currentMonthStatus($period) !== 'paye')
            ->count();

        $staffRemaining = Staff::where('school_id', $school?->id)
            ->where('status', 'actif')
            ->get()
            ->sum(function ($s) use ($period) {
                $payment = $s->salaryPayments()->where('period', $period)->first();
                return $payment ? max(0, $s->base_salary - $payment->advance_deducted - $payment->other_deductions - $payment->net_paid) : $s->base_salary;
            });

        return view('livewire.dashboard', compact(
            'school', 'collected', 'expenses', 'expected',
            'totalPaid', 'remaining', 'percent',
            'lateCount', 'lateAmount', 'staffToPay', 'staffRemaining'
        ))->layout('layouts.app', ['title' => 'Accueil']);
    }
}
