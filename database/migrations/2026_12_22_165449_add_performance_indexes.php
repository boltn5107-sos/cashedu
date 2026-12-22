<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->index(['school_id', 'paid_at']);
            $table->index('enrollment_id');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->index(['school_id', 'spent_at']);
        });

        Schema::table('salary_payments', function (Blueprint $table) {
            $table->index(['school_id', 'period']);
            $table->index(['staff_id', 'period']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->index('school_id');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->index('academic_year_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments',         fn($t) => $t->dropIndex(['school_id', 'paid_at']));
        Schema::table('expenses',         fn($t) => $t->dropIndex(['school_id', 'spent_at']));
        Schema::table('salary_payments',  fn($t) => $t->dropIndex(['school_id', 'period']));
        Schema::table('students',         fn($t) => $t->dropIndex(['school_id']));
        Schema::table('enrollments',      fn($t) => $t->dropIndex(['academic_year_id']));
    }
};
