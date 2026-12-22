<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name', 'email', 'password', 'school_id', 'phone', 'role', 'locale',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function isDirecteur(): bool
    {
        return ($this->role ?? 'directeur') === 'directeur';
    }

    public function isCaissier(): bool
    {
        return $this->role === 'caissier';
    }

    public function canManageSchool(): bool
    {
        return $this->isDirecteur();
    }

    public function canEncaissement(): bool
    {
        return in_array($this->role ?? 'directeur', ['directeur', 'caissier']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role ?? 'directeur') {
            'directeur' => 'Directeur',
            'caissier'  => 'Caissier',
            'lecture'   => 'Lecture seule',
            default     => 'Directeur',
        };
    }
}
