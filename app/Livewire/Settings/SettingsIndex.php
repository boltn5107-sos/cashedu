<?php

namespace App\Livewire\Settings;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\FeeStructure;
use App\Models\School;
use App\Models\User;
use App\Services\SmsService;
use Livewire\Component;

class SettingsIndex extends Component
{
    // ---- École ----
    public string $school_name  = '';
    public string $school_city  = '';
    public string $school_phone = '';
    public string $school_email = '';

    // ---- Nouvelle classe ----
    public string $newClassName = '';

    // ---- Nouveaux frais ----
    public string $newFeeClassId   = '';
    public string $newFeeLabel     = '';
    public int    $newFeeAmount    = 0;
    public string $newFeeFrequency = 'mensuel';

    // ---- UI state ----
    public bool $showNewClassForm = false;
    public bool $showNewFeeForm   = false;
    public ?int $editingFeeId     = null;
    public int  $editingFeeAmount = 0;

    // ---- Équipe ----
    public bool    $codeCopied      = false;

    public function mount(): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);

        $school = auth()->user()->school;
        if (!$school) {
            $this->redirect(route('admin.dashboard'), navigate: true);
            return;
        }

        $this->school_name  = $school->name;
        $this->school_city  = $school->city ?? '';
        $this->school_phone = $school->phone ?? '';
        $this->school_email = $school->email ?? '';
    }

    // ---- École ----

    public function saveSchool(): void
    {
        $this->validate([
            'school_name'  => 'required|string|max:150',
            'school_city'  => 'nullable|string|max:100',
            'school_phone' => 'nullable|string|max:30',
            'school_email' => 'nullable|email|max:150',
        ], [
            'school_name.required' => 'Le nom de l\'école est obligatoire.',
            'school_email.email'   => 'L\'adresse email est invalide.',
        ]);

        auth()->user()->school->update([
            'name'  => $this->school_name,
            'city'  => $this->school_city ?: null,
            'phone' => $this->school_phone ?: null,
            'email' => $this->school_email ?: null,
        ]);

        session()->flash('success_school', __('flash.saved'));
    }

    // ---- Classes ----

    public function addClass(): void
    {
        $this->validate(
            ['newClassName' => 'required|string|max:50'],
            ['newClassName.required' => 'Le nom de la classe est obligatoire.']
        );

        $school = auth()->user()->school;

        $exists = ClassRoom::where('school_id', $school->id)
            ->whereRaw('LOWER(name) = ?', [strtolower($this->newClassName)])
            ->exists();

        if ($exists) {
            $this->addError('newClassName', 'Cette classe existe déjà.');
            return;
        }

        ClassRoom::create(['school_id' => $school->id, 'name' => $this->newClassName]);

        $this->newClassName    = '';
        $this->showNewClassForm = false;
        session()->flash('success_class', 'Classe créée.');
    }

    public const PRESET_CLASSES = [
        'CI', 'CP', 'CE1', 'CE2', 'CM1', 'CM2',
        '6e', '5e', '4e', '3e', '2nde', '1ère', 'Terminale',
    ];

    public function addPresetClass(string $name): void
    {
        abort_if(!auth()->user()->isDirecteur(), 403);
        abort_if(!in_array($name, self::PRESET_CLASSES, true), 422);

        $school = auth()->user()->school;
        $exists = ClassRoom::where('school_id', $school->id)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->exists();

        if (!$exists) {
            ClassRoom::create(['school_id' => $school->id, 'name' => $name]);
            session()->flash('success_class', "Classe {$name} ajoutée.");
        } else {
            session()->flash('success_class', "La classe {$name} existe déjà.");
        }
    }

    public function deleteClass(int $classId): void
    {
        $class = ClassRoom::where('school_id', auth()->user()->school_id)->findOrFail($classId);

        if ($class->enrollments()->exists()) {
            session()->flash('error_class', 'Impossible de supprimer une classe avec des élèves.');
            return;
        }

        $class->feeStructures()->delete();
        $class->delete();

        session()->flash('success_class', __('flash.deleted'));
    }

    // ---- Frais ----

    public function addFee(): void
    {
        $schoolId = auth()->user()->school_id;

        $this->validate([
            'newFeeClassId'   => "required|exists:class_rooms,id,school_id,{$schoolId}",
            'newFeeLabel'     => 'required|string|max:100',
            'newFeeAmount'    => 'required|integer|min:1',
            'newFeeFrequency' => 'required|in:mensuel,trimestriel,annuel',
        ], [
            'newFeeClassId.required'   => 'La classe est obligatoire.',
            'newFeeClassId.exists'     => 'Classe invalide.',
            'newFeeLabel.required'     => 'Le libellé est obligatoire.',
            'newFeeAmount.required'    => 'Le montant est obligatoire.',
            'newFeeAmount.min'         => 'Le montant doit être supérieur à 0.',
            'newFeeFrequency.required' => 'La fréquence est obligatoire.',
        ]);

        $school = auth()->user()->school;
        $year   = $school->activeYear();

        FeeStructure::create([
            'class_room_id'    => $this->newFeeClassId,
            'academic_year_id' => $year?->id,
            'label'            => $this->newFeeLabel,
            'amount'           => $this->newFeeAmount,
            'frequency'        => $this->newFeeFrequency,
        ]);

        $this->newFeeClassId   = '';
        $this->newFeeLabel     = '';
        $this->newFeeAmount    = 0;
        $this->newFeeFrequency = 'mensuel';
        $this->showNewFeeForm  = false;

        session()->flash('success_fee', __('flash.saved'));
    }

    public function startEditFee(int $feeId): void
    {
        $fee = FeeStructure::whereHas('classRoom', fn($q) =>
            $q->where('school_id', auth()->user()->school_id)
        )->findOrFail($feeId);

        $this->editingFeeId     = $feeId;
        $this->editingFeeAmount = $fee->amount;
    }

    public function saveFee(): void
    {
        $this->validate(
            ['editingFeeAmount' => 'required|integer|min:1'],
            ['editingFeeAmount.min' => 'Le montant doit être supérieur à 0.']
        );

        $fee = FeeStructure::whereHas('classRoom', fn($q) =>
            $q->where('school_id', auth()->user()->school_id)
        )->findOrFail($this->editingFeeId);

        $fee->update(['amount' => $this->editingFeeAmount]);

        $this->editingFeeId     = null;
        $this->editingFeeAmount = 0;

        session()->flash('success_fee', __('flash.saved'));
    }

    public function deleteFee(int $feeId): void
    {
        FeeStructure::whereHas('classRoom', fn($q) =>
            $q->where('school_id', auth()->user()->school_id)
        )->findOrFail($feeId)->delete();

        session()->flash('success_fee', __('flash.deleted'));
    }

    // ---- Équipe ----

    public function regenerateInviteCode(): void
    {
        $school = auth()->user()->school;
        $school->update(['invite_code' => School::generateInviteCode()]);
        session()->flash('success_team', 'Nouveau code généré.');
    }

    public function updateMemberRole(int $userId, string $role): void
    {
        abort_if(!in_array($role, ['directeur', 'caissier', 'lecture']), 422);

        $user = User::where('school_id', auth()->user()->school_id)
            ->where('id', '!=', auth()->id())
            ->findOrFail($userId);

        $user->update(['role' => $role]);
    }

    public function removeMember(int $userId): void
    {
        $user = User::where('school_id', auth()->user()->school_id)
            ->where('id', '!=', auth()->id())
            ->findOrFail($userId);

        $user->delete();
        session()->flash('success_team', 'Membre retiré.');
    }

    // ---- Langue ----

    public function setLocale(string $locale): void
    {
        abort_if(!in_array($locale, ['fr', 'ar', 'wo']), 422);
        auth()->user()->update(['locale' => $locale]);
        app()->setLocale($locale);
    }

    // ---- SMS test ----

    public function testSms(): void
    {
        $sms   = app(SmsService::class);
        $phone = auth()->user()->school->phone ?? null;

        if (!$phone) {
            session()->flash('error_sms_test', 'Ajoutez un numéro de téléphone à l\'école pour tester.');
            return;
        }

        $message = "CashEdu — test SMS depuis les paramètres. Tout fonctionne !";

        if ($sms->send($phone, $message)) {
            session()->flash('success_sms_test', 'SMS de test envoyé au ' . $sms->formatPhone($phone) . '.');
        } else {
            session()->flash('error_sms_test', 'Échec. Vérifiez AT_API_KEY et AT_USERNAME dans .env.');
        }
    }

    // ---- Année scolaire ----

    public function getActiveYearProperty(): ?AcademicYear
    {
        return auth()->user()->school->activeYear();
    }

    public function render()
    {
        $school  = auth()->user()->school;
        $classes = ClassRoom::where('school_id', $school->id)
            ->with(['feeStructures' => fn($q) => $q->where('academic_year_id', $this->activeYear?->id)])
            ->orderBy('name')
            ->get();

        $members = User::where('school_id', $school->id)
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        $inviteCode     = $school->invite_code;
        $smsReady       = app(SmsService::class)->isConfigured();
        $mailConfigured = config('mail.mailer') !== 'log';

        return view('livewire.settings.settings-index', compact('classes', 'members', 'inviteCode', 'smsReady', 'mailConfigured'))
            ->layout('layouts.app', ['title' => __('nav.settings')]);
    }
}
