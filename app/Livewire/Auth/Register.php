<?php

namespace App\Livewire\Auth;

use App\Models\AcademicYear;
use App\Models\ExpenseCategory;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public string $name        = '';
    public string $email       = '';
    public string $password    = '';
    public string $inviteCode  = '';
    public bool   $joiningSchool = false;

    // École (uniquement si création)
    public string $school_name  = '';
    public string $school_city  = '';
    public string $school_phone = '';

    public function updatedJoiningSchool(): void
    {
        $this->reset(['school_name', 'school_city', 'school_phone', 'inviteCode']);
    }

    public function register(): void
    {
        if ($this->joiningSchool) {
            $this->joinExistingSchool();
        } else {
            $this->createNewSchool();
        }
    }

    private function createNewSchool(): void
    {
        $this->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'school_name'  => 'required|string|max:150',
            'school_city'  => 'required|string|max:100',
            'school_phone' => 'nullable|string|max:20',
        ], [
            'name.required'        => __('auth.name') . ' ' . 'est obligatoire.',
            'email.required'       => 'L\'e-mail est obligatoire.',
            'email.unique'         => 'Cet e-mail est déjà utilisé.',
            'password.min'         => 'Le mot de passe doit contenir au moins 6 caractères.',
            'school_name.required' => 'Le nom de l\'école est obligatoire.',
            'school_city.required' => 'La ville est obligatoire.',
        ]);

        $school = School::create([
            'name'  => $this->school_name,
            'city'  => $this->school_city,
            'phone' => $this->school_phone ?: null,
        ]);

        $user = User::create([
            'name'      => $this->name,
            'email'     => $this->email,
            'password'  => Hash::make($this->password),
            'school_id' => $school->id,
            'role'      => 'directeur',
        ]);

        $year = now()->month >= 9 ? now()->year : now()->year - 1;
        AcademicYear::create([
            'school_id' => $school->id,
            'label'     => $year . '-' . ($year + 1),
            'starts_at' => $year . '-09-01',
            'ends_at'   => ($year + 1) . '-07-31',
            'is_active' => true,
        ]);

        foreach (['Salaires', 'Fournitures', 'Transport', 'Eau et électricité', 'Maintenance', 'Autres'] as $cat) {
            ExpenseCategory::create(['school_id' => $school->id, 'name' => $cat, 'is_default' => true]);
        }

        Auth::login($user);
        session()->regenerate();
        $this->redirect(route('dashboard'), navigate: true);
    }

    private function joinExistingSchool(): void
    {
        $this->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'inviteCode' => 'required|string',
        ], [
            'name.required'       => 'Le nom est obligatoire.',
            'email.required'      => 'L\'e-mail est obligatoire.',
            'email.unique'        => 'Cet e-mail est déjà utilisé.',
            'password.min'        => 'Le mot de passe doit contenir au moins 6 caractères.',
            'inviteCode.required' => 'Le code d\'invitation est obligatoire.',
        ]);

        $school = School::where('invite_code', strtoupper(trim($this->inviteCode)))->first();

        if (!$school) {
            $this->addError('inviteCode', 'Code d\'invitation invalide ou expiré.');
            return;
        }

        $user = User::create([
            'name'      => $this->name,
            'email'     => $this->email,
            'password'  => Hash::make($this->password),
            'school_id' => $school->id,
            'role'      => 'caissier',
        ]);

        Auth::login($user);
        session()->regenerate();
        $this->redirect(route('dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('layouts.guest');
    }
}
