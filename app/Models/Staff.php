<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $fillable = [
        'school_id', 'first_name', 'last_name', 'role',
        'subject', 'phone', 'base_salary', 'status',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function salaryPayments(): HasMany
    {
        return $this->hasMany(SalaryPayment::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . strtoupper($this->last_name);
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    public function currentMonthStatus(string $period): string
    {
        $payment = $this->salaryPayments()->where('period', $period)->first();
        if (!$payment) return 'impaye';
        if ($payment->net_paid >= ($this->base_salary - $payment->advance_deducted - $payment->other_deductions)) {
            return 'paye';
        }
        return 'partiel';
    }
}
