<?php

namespace App\Livewire\Finances;

use App\Models\Expense;
use App\Models\Payment;
use Livewire\Component;

class FinanceIndex extends Component
{
    public string $period = 'month'; // month, trimester, year

    public function render()
    {
        abort_if(!auth()->user()->canEncaissement(), 403);
        $school = auth()->user()->school;
        abort_if(!$school, 403, 'Accès réservé aux comptes liés à une école.');
        $now    = now();

        [$startDate, $endDate] = match ($this->period) {
            'trimester' => [
                $now->copy()->startOfQuarter(),
                $now->copy()->endOfQuarter(),
            ],
            'year' => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
            ],
            default => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ],
        };

        $collected = Payment::where('school_id', $school->id)
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->sum('amount');

        $totalExpenses = Expense::where('school_id', $school->id)
            ->whereBetween('spent_at', [$startDate, $endDate])
            ->sum('amount');

        $balance = $collected - $totalExpenses;

        // Graphique 6 derniers mois
        $chartData = collect(range(5, 0))->map(function ($i) use ($school) {
            $month = now()->subMonths($i);
            return [
                'label'     => $month->locale('fr')->isoFormat('MMM'),
                'collected' => Payment::where('school_id', $school->id)
                    ->whereYear('paid_at', $month->year)
                    ->whereMonth('paid_at', $month->month)
                    ->sum('amount'),
                'expenses'  => Expense::where('school_id', $school->id)
                    ->whereYear('spent_at', $month->year)
                    ->whereMonth('spent_at', $month->month)
                    ->sum('amount'),
            ];
        });

        $recentPayments = Payment::where('school_id', $school->id)
            ->with('enrollment.student')
            ->orderByDesc('paid_at')
            ->limit(10)
            ->get();

        $recentExpenses = Expense::where('school_id', $school->id)
            ->with('category')
            ->orderByDesc('spent_at')
            ->limit(10)
            ->get();

        return view('livewire.finances.finance-index', compact(
            'collected', 'totalExpenses', 'balance', 'chartData',
            'recentPayments', 'recentExpenses'
        ))->layout('layouts.app', ['title' => 'Finances']);
    }
}
