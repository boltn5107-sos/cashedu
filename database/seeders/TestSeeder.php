<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Super admin en PREMIER — indépendant de tout le reste ──────────
        // updateOrCreate garantit le bon mot de passe à chaque déploiement
        User::updateOrCreate(
            ['email' => 'admin@cashedu.sn'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('CashEdu2024!'),
                'role'     => 'directeur',
            ]
        );

        // ── 2. École démo ──────────────────────────────────────────────────────
        $school = School::firstOrCreate(
            ['email' => 'demo@cashedu.sn'],
            [
                'name'              => 'École Démo CashEdu',
                'city'              => 'Dakar',
                'phone'             => '+221774467596',
                'subscription_plan' => 'pro',
                'subscription_expires_at' => now()->addYear(),
            ]
        );

        // ── 3. Utilisateurs démo (rôles caissier/lecture maintenant valides) ──
        $users = [
            ['name' => 'Directeur Démo', 'email' => 'directeur@cashedu.sn', 'role' => 'directeur'],
            ['name' => 'Caissier Démo',  'email' => 'caissier@cashedu.sn',  'role' => 'caissier'],
            ['name' => 'Lecteur Démo',   'email' => 'lecture@cashedu.sn',   'role' => 'lecture'],
        ];

        foreach ($users as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'      => $data['name'],
                    'password'  => Hash::make('CashEdu2024!'),
                    'role'      => $data['role'],
                    'school_id' => $school->id,
                ]
            );
        }

        // ── 4. Année scolaire active ───────────────────────────────────────────
        AcademicYear::firstOrCreate(
            ['school_id' => $school->id, 'label' => '2026-2027'],
            [
                'starts_at' => '2026-09-01',
                'ends_at'   => '2027-07-31',
                'is_active' => DB::raw('true'),
            ]
        );

        // ── 5. Classes de base ────────────────────────────────────────────────
        foreach (['CI', 'CP', 'CE1', 'CE2', 'CM1', 'CM2'] as $name) {
            ClassRoom::firstOrCreate(['school_id' => $school->id, 'name' => $name]);
        }
    }
}
