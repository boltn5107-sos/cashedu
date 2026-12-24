<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\FeeStructure;
use App\Models\Payment;
use App\Models\School;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // École
        $school = School::create([
            'name'  => 'École Les Bambous',
            'city'  => 'Dakar',
            'phone' => '+221 33 820 00 00',
            'subscription_plan' => 'professionnel',
        ]);

        // Directeur
        $user = User::create([
            'name'      => 'Directeur Mbaye',
            'email'     => 'demo@cashedu.sn',
            'password'  => Hash::make('password'),
            'school_id' => $school->id,
            'role'      => 'directeur',
        ]);

        // Année scolaire
        $year = AcademicYear::create([
            'school_id' => $school->id,
            'label'     => '2026-2027',
            'starts_at' => '2026-09-01',
            'ends_at'   => '2027-07-31',
            'is_active' => DB::raw('true'),
        ]);

        // Classes
        $classes = collect([
            ['CP', 25000], ['CE1', 27000], ['CE2', 27000],
            ['CM1', 30000], ['CM2 A', 30000], ['CM2 B', 30000],
            ['6e A', 35000], ['6e B', 35000],
        ])->map(fn($c) => ClassRoom::create(['school_id' => $school->id, 'name' => $c[0]]));

        // Frais de scolarité par classe
        foreach ($classes as $i => $class) {
            $amounts = [25000, 27000, 27000, 30000, 30000, 30000, 35000, 35000];
            FeeStructure::create([
                'class_room_id'    => $class->id,
                'academic_year_id' => $year->id,
                'label'            => 'Scolarité',
                'amount'           => $amounts[$i],
                'frequency'        => 'mensuel',
            ]);
            FeeStructure::create([
                'class_room_id'    => $class->id,
                'academic_year_id' => $year->id,
                'label'            => 'Inscription',
                'amount'           => 15000,
                'frequency'        => 'annuel',
            ]);
        }

        // Élèves et inscriptions
        $names = [
            ['Amadou', 'DIALLO'], ['Fatou', 'NDIAYE'], ['Moussa', 'SOW'],
            ['Awa', 'FALL'], ['Ibrahima', 'BA'], ['Mariama', 'SY'],
            ['Ousmane', 'DIOP'], ['Aïssatou', 'MBAYE'], ['Cheikh', 'THIAM'],
            ['Ndéye', 'SECK'], ['Pape', 'NDOUR'], ['Rokhaya', 'FAYE'],
            ['Babacar', 'WADE'], ['Khady', 'DIAW'], ['Modou', 'SARR'],
            ['Aminata', 'LAMINE'], ['Serigne', 'TOURE'], ['Bineta', 'DIOUF'],
            ['Mame', 'CISSE'], ['Souleymane', 'GUEYE'],
        ];

        $phones = ['+221 77 123 45 67', '+221 76 234 56 78', '+221 70 345 67 89', '+221 78 456 78 90'];

        foreach ($names as $i => [$first, $last]) {
            $class  = $classes[$i % $classes->count()];
            $student = Student::create([
                'school_id'   => $school->id,
                'first_name'  => $first,
                'last_name'   => $last,
                'parent_phone' => $phones[$i % 4],
            ]);

            $enrollment = Enrollment::create([
                'student_id'       => $student->id,
                'class_room_id'    => $class->id,
                'academic_year_id' => $year->id,
            ]);

            // Paiements partiels pour certains
            if ($i % 3 !== 0) {
                $fee = $class->feeStructures->first();
                $months = $i % 3 === 1 ? 3 : 6;
                for ($m = 1; $m <= $months; $m++) {
                    Payment::create([
                        'school_id'      => $school->id,
                        'enrollment_id'  => $enrollment->id,
                        'label'          => 'Scolarité · mois ' . $m,
                        'amount'         => $fee?->amount ?? 30000,
                        'payment_method' => collect(['especes', 'mobile_money', 'virement'])->random(),
                        'paid_at'        => Carbon::now()->subMonths($months - $m),
                        'recorded_by'    => $user->id,
                    ]);
                }
            }
        }

        // Personnel
        $staffData = [
            ['Ousmane', 'FAYE', 'Enseignant', 'Mathématiques', 180000],
            ['Khady', 'DIOP', 'Enseignant', 'Français', 165000],
            ['Samba', 'NDOUR', 'Surveillant général', null, 150000],
            ['Ndèye', 'SECK', 'Secrétaire', null, 120000],
            ['Pape', 'THIAM', 'Entretien', null, 90000],
            ['Rokhaya', 'MBAYE', 'Comptable', null, 200000],
        ];

        foreach ($staffData as [$first, $last, $role, $subject, $salary]) {
            Staff::create([
                'school_id'   => $school->id,
                'first_name'  => $first,
                'last_name'   => $last,
                'role'        => $role,
                'subject'     => $subject,
                'base_salary' => $salary,
                'phone'       => $phones[array_rand($phones)],
            ]);
        }

        // Catégories de dépenses
        $categories = [
            ['Salaires', '#6366f1'], ['Fournitures', '#f59e0b'],
            ['Transport', '#10b981'], ['Eau et électricité', '#3b82f6'],
            ['Maintenance', '#ef4444'], ['Autres', '#8b5cf6'],
        ];

        $catModels = collect($categories)->map(fn($c) => ExpenseCategory::create([
            'school_id'  => $school->id,
            'name'       => $c[0],
            'color'      => $c[1],
            'is_default' => DB::raw('true'),
        ]));

        // Dépenses des 3 derniers mois
        $expenseData = [
            ['Fournitures de bureau', 120000, 'Fournitures'],
            ['Facture électricité', 285000, 'Eau et électricité'],
            ['Réparation toiture', 210000, 'Maintenance'],
            ['Transport élèves', 150000, 'Transport'],
            ['Fournitures classe', 80000, 'Fournitures'],
        ];

        foreach ($expenseData as $i => [$label, $amount, $catName]) {
            $cat = $catModels->firstWhere('name', $catName);
            Expense::create([
                'school_id'           => $school->id,
                'expense_category_id' => $cat->id,
                'label'               => $label,
                'amount'              => $amount,
                'spent_at'            => Carbon::now()->subDays($i * 7 + 2),
                'recorded_by'         => $user->id,
            ]);
        }

        $this->command->info('✓ Demo créé — Connexion : demo@cashedu.sn / password');
    }
}
