<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = [
        'school_id', 'matricule', 'first_name', 'last_name',
        'birth_date', 'parent_phone', 'parent_name', 'parent_email', 'photo',
    ];

    protected $casts = ['birth_date' => 'date'];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function currentEnrollment(): HasOne
    {
        return $this->hasOne(Enrollment::class)
            ->whereHas('academicYear', fn($q) => $q->whereRaw('"is_active" = true'));
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . strtoupper($this->last_name);
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            if (empty($student->matricule)) {
                $year = now()->year;
                $count = static::where('school_id', $student->school_id)->count() + 1;
                $student->matricule = $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
