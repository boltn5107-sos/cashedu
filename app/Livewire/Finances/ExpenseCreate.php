<?php

namespace App\Livewire\Finances;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Livewire\Component;

class ExpenseCreate extends Component
{
    public int    $amount      = 0;
    public string $category_id = '';
    public string $label       = '';
    public string $spent_at    = '';
    public string $notes       = '';

    public function mount(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        $this->spent_at = now()->toDateString();
    }

    protected function rules(): array
    {
        $schoolId = auth()->user()->school_id;

        return [
            'amount'      => 'required|integer|min:1',
            'category_id' => "required|exists:expense_categories,id,school_id,{$schoolId}",
            'label'       => 'required|string|max:200',
            'spent_at'    => 'required|date',
        ];
    }

    protected $messages = [
        'amount.required'      => 'Le montant est obligatoire.',
        'amount.min'           => 'Le montant doit être supérieur à 0.',
        'category_id.required' => 'La catégorie est obligatoire.',
        'category_id.exists'   => 'Catégorie invalide.',
        'label.required'       => 'Le libellé est obligatoire.',
    ];

    public function save(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        $this->validate();

        Expense::create([
            'school_id'           => auth()->user()->school_id,
            'expense_category_id' => $this->category_id,
            'label'               => $this->label,
            'amount'              => $this->amount,
            'spent_at'            => $this->spent_at,
            'notes'               => $this->notes ?: null,
            'recorded_by'         => auth()->id(),
        ]);

        session()->flash('success', 'Dépense enregistrée.');
        $this->redirect(route('finances.index'), navigate: true);
    }

    public function render()
    {
        $categories = ExpenseCategory::where('school_id', auth()->user()->school_id)
            ->orderBy('name')
            ->get();

        return view('livewire.finances.expense-create', compact('categories'))
            ->layout('layouts.app', ['title' => 'Nouvelle dépense']);
    }
}
