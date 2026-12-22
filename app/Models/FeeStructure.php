<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeStructure extends Model
{
    protected $fillable = ['class_room_id', 'academic_year_id', 'label', 'amount', 'frequency'];

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function getAnnualAmountAttribute(): int
    {
        return match ($this->frequency) {
            'mensuel'     => $this->amount * 10,
            'trimestriel' => $this->amount * 3,
            default       => $this->amount,
        };
    }
}
