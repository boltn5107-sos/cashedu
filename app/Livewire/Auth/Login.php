<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected $rules = [
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ];

    protected $messages = [
        'email.required'    => 'L\'adresse e-mail est obligatoire.',
        'email.email'       => 'Adresse e-mail invalide.',
        'password.required' => 'Le mot de passe est obligatoire.',
    ];

    public function login(): void
    {
        $this->validate();

        $key = Str::lower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('email', "Trop de tentatives. Réessayez dans {$seconds} secondes.");
            return;
        }

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($key, 300);
            $this->addError('email', 'Email ou mot de passe incorrect.');
            return;
        }

        RateLimiter::clear($key);
        session()->regenerate();

        $destination = auth()->user()->email === config('app.admin_email')
            ? route('admin.dashboard')
            : route('dashboard');

        $this->redirect($destination, navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layouts.guest');
    }
}
