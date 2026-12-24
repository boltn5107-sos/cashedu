<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestSeeder extends Seeder
{
    public function run(): void
    {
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

        $users = [
            [
                'name'      => 'Directeur Démo',
                'email'     => 'directeur@cashedu.sn',
                'role'      => 'directeur',
            ],
            [
                'name'      => 'Caissier Démo',
                'email'     => 'caissier@cashedu.sn',
                'role'      => 'caissier',
            ],
            [
                'name'      => 'Lecteur Démo',
                'email'     => 'lecture@cashedu.sn',
                'role'      => 'lecture',
            ],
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

        // Super admin — email doit correspondre à ADMIN_EMAIL dans les env vars
        User::firstOrCreate(
            ['email' => 'admin@cashedu.sn'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('CashEdu2024!'),
                'role'     => 'directeur',
            ]
        );
    }
}
