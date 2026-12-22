<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryPayment extends Model
{
    protected $fillable = [
        'staff_id', 'school_id', 'period', 'base_salary',
        'advance_deducted', 'other_deductions', 'deduction_reason',
        'net_paid', 'payment_method', 'receipt_ref', 'paid_at', 'recorded_by',
    ];

    protected $casts = ['paid_at' => 'date'];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    protected static function booted(): void
    {
        static::creating(function (SalaryPayment $payment) {
            if (empty($payment->receipt_ref)) {
                $count = static::where('school_id', $payment->school_id)
                    ->where('period', $payment->period)->count() + 1;
                $payment->receipt_ref = 'B-' . str_replace('-', '-', $payment->period) . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
