<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('invite_code', 10)->nullable()->unique()->after('email');
        });

        // Générer un code pour les écoles déjà existantes
        DB::table('schools')->whereNull('invite_code')->get()->each(function ($school) {
            DB::table('schools')->where('id', $school->id)
                ->update(['invite_code' => strtoupper(Str::random(8))]);
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('invite_code');
        });
    }
};
