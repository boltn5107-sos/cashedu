<?php

namespace App\Livewire\Staff;

use App\Models\Staff;
use Livewire\Component;

class StaffForm extends Component
{
    public ?Staff $staff = null;

    public string $first_name  = '';
    public string $last_name   = '';
    public string $role        = 'Enseignant';
    public string $subject     = '';
    public string $phone       = '';
    public int    $base_salary = 0;
    public string $status      = 'actif';

    public const ROLES = [
        'Enseignant', 'Directeur', 'Secrétaire',
        'Comptable', 'Surveillant', 'Entretien', 'Autre',
    ];

    public function mount(?Staff $staff = null): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);

        if ($staff?->exists) {
            abort_if($staff->school_id !== auth()->user()->school_id, 403);
            $this->staff      = $staff;
            $this->first_name = $staff->first_name;
            $this->last_name  = $staff->last_name;
            $this->role       = $staff->role;
            $this->subject    = $staff->subject ?? '';
            $this->phone      = $staff->phone ?? '';
            $this->base_salary = $staff->base_salary;
            $this->status     = $staff->status;
        }
    }

    public function save(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);

        $this->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'role'        => 'required|string|max:50',
            'subject'     => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:30',
            'base_salary' => 'required|integer|min:0',
            'status'      => 'required|in:actif,inactif',
        ], [
            'first_name.required'  => 'Le prénom est obligatoire.',
            'last_name.required'   => 'Le nom est obligatoire.',
            'role.required'        => 'Le poste est obligatoire.',
            'base_salary.required' => 'Le salaire de base est obligatoire.',
            'base_salary.min'      => 'Le salaire doit être ≥ 0.',
        ]);

        $data = [
            'first_name'  => $this->first_name,
            'last_name'   => $this->last_name,
            'role'        => $this->role,
            'subject'     => $this->subject ?: null,
            'phone'       => $this->phone ?: null,
            'base_salary' => $this->base_salary,
            'status'      => $this->status,
        ];

        if ($this->staff?->exists) {
            $this->staff->update($data);
            $staff = $this->staff;
        } else {
            $staff = Staff::create(array_merge($data, [
                'school_id' => auth()->user()->school_id,
            ]));
        }

        $this->redirect(route('staff.show', $staff), navigate: true);
    }

    public function delete(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        abort_if(!$this->staff?->exists, 404);
        abort_if($this->staff->school_id !== auth()->user()->school_id, 403);

        $this->staff->salaryPayments()->delete();
        $this->staff->delete();

        $this->redirect(route('staff.index'), navigate: true);
    }

    public function render()
    {
        $title = $this->staff?->exists
            ? 'Modifier ' . $this->staff->full_name
            : 'Ajouter un membre';

        return view('livewire.staff.staff-form')
            ->layout('layouts.app', ['title' => $title]);
    }
}
