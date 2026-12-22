<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salary_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('period'); // ex: 2026-11
            $table->unsignedBigInteger('base_salary');
            $table->unsignedBigInteger('advance_deducted')->default(0);
            $table->unsignedBigInteger('other_deductions')->default(0);
            $table->string('deduction_reason')->nullable();
            $table->unsignedBigInteger('net_paid');
            $table->enum('payment_method', ['especes', 'virement', 'mobile_money'])->default('virement');
            $table->string('receipt_ref')->unique(); // ex: B-2026-11-0007
            $table->date('paid_at');
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payments');
    }
};
