<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    protected $fillable = ['student_id', 'class_room_id', 'academic_year_id'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function totalPaid(): int
    {
        return $this->payments()->sum('amount');
    }

    public function totalDue(): int
    {
        return $this->classRoom->feeStructures()
            ->where('academic_year_id', $this->academic_year_id)
            ->get()
            ->sum(fn($fee) => $this->computeAnnualAmount($fee));
    }

    public function balance(): int
    {
        return $this->totalDue() - $this->totalPaid();
    }

    public function paymentStatus(): string
    {
        $balance = $this->balance();
        if ($balance <= 0) return 'paye';
        if ($this->totalPaid() > 0) return 'partiel';
        return 'impaye';
    }

    private function computeAnnualAmount(FeeStructure $fee): int
    {
        return match ($fee->frequency) {
            'mensuel'     => $fee->amount * 10,
            'trimestriel' => $fee->amount * 3,
            default       => $fee->amount,
        };
    }
}
