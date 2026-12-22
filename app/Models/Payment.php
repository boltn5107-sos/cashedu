<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'school_id', 'enrollment_id', 'receipt_number', 'label',
        'amount', 'payment_method', 'paid_at', 'recorded_by',
    ];

    protected $casts = ['paid_at' => 'date'];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'especes'      => 'Espèces',
            'mobile_money' => 'Mobile Money',
            'virement'     => 'Virement',
            default        => $this->payment_method,
        };
    }

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            if (empty($payment->receipt_number)) {
                $year = now()->year;
                $count = static::whereYear('created_at', $year)->count() + 1;
                $payment->receipt_number = 'R-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
