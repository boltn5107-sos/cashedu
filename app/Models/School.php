<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'name', 'city', 'address', 'phone', 'email', 'logo',
        'invite_code', 'subscription_plan', 'subscription_expires_at',
    ];

    protected $casts = [
        'subscription_expires_at' => 'date',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function academicYears(): HasMany
    {
        return $this->hasMany(AcademicYear::class);
    }

    public function classRooms(): HasMany
    {
        return $this->hasMany(ClassRoom::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function expenseCategories(): HasMany
    {
        return $this->hasMany(ExpenseCategory::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

    public function activeYear(): ?AcademicYear
    {
        return $this->academicYears()->whereRaw('"is_active" = true')->first();
    }

    public static function generateInviteCode(): string
    {
        do {
            $code = strtoupper(\Illuminate\Support\Str::random(8));
        } while (static::where('invite_code', $code)->exists());

        return $code;
    }

    protected static function booted(): void
    {
        static::creating(function (School $school) {
            if (empty($school->invite_code)) {
                $school->invite_code = static::generateInviteCode();
            }
        });
    }
}
