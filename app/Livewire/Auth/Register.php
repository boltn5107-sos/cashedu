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
    // Compte utilisateur
    public string $name     = '';
    public string $email    = '';
    public string $password = '';

    // École
    public string $school_name = '';
    public string $school_city = '';
    public string $school_phone = '';

    protected $rules = [
        'name'         => 'required|string|max:100',
        'email'        => 'required|email|unique:users,email',
        'password'     => 'required|min:6',
        'school_name'  => 'required|string|max:150',
        'school_city'  => 'required|string|max:100',
        'school_phone' => 'nullable|string|max:20',
    ];

    protected $messages = [
        'name.required'        => 'Votre nom est obligatoire.',
        'email.required'       => 'L\'e-mail est obligatoire.',
        'email.unique'         => 'Cet e-mail est déjà utilisé.',
        'password.min'         => 'Le mot de passe doit contenir au moins 6 caractères.',
        'school_name.required' => 'Le nom de l\'école est obligatoire.',
        'school_city.required' => 'La ville est obligatoire.',
    ];

    public function register(): void
    {
        $this->validate();

        // Créer l'école
        $school = School::create([
            'name'  => $this->school_name,
            'city'  => $this->school_city,
            'phone' => $this->school_phone,
        ]);

        // Créer l'utilisateur directeur
        $user = User::create([
            'name'      => $this->name,
            'email'     => $this->email,
            'password'  => Hash::make($this->password),
            'school_id' => $school->id,
            'role'      => 'directeur',
        ]);

        // Créer l'année scolaire courante
        $year = now()->month >= 9 ? now()->year : now()->year - 1;
        AcademicYear::create([
            'school_id'  => $school->id,
            'label'      => $year . '-' . ($year + 1),
            'starts_at'  => $year . '-09-01',
            'ends_at'    => ($year + 1) . '-07-31',
            'is_active'  => true,
        ]);

        // Créer les catégories de dépenses par défaut
        $categories = ['Salaires', 'Fournitures', 'Transport', 'Eau et électricité', 'Maintenance', 'Autres'];
        foreach ($categories as $cat) {
            ExpenseCategory::create([
                'school_id'  => $school->id,
                'name'       => $cat,
                'is_default' => true,
            ]);
        }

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
