<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Supprimer la contrainte CHECK auto-générée par l'enum Laravel sur role
        // On passe par pg_constraint pour être sûr quel que soit le nom exact
        DB::statement("
            DO \$\$
            DECLARE r RECORD;
            BEGIN
                FOR r IN
                    SELECT conname
                    FROM pg_constraint c
                    JOIN pg_class t ON t.oid = c.conrelid
                    WHERE t.relname = 'users'
                      AND c.contype = 'c'
                      AND pg_get_constraintdef(c.oid) ILIKE '%role%'
                LOOP
                    EXECUTE 'ALTER TABLE users DROP CONSTRAINT IF EXISTS ' || quote_ident(r.conname);
                END LOOP;
            END;
            \$\$
        ");

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('directeur')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['directeur', 'caissier', 'lecture'])
                  ->default('directeur')->change();
        });
    }
};
