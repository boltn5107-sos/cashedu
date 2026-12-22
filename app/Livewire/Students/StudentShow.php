<?php

namespace App\Livewire\Students;

use App\Mail\BalanceReminderMail;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class StudentShow extends Component
{
    public Student $student;
    public bool    $reminderSent = false;

    public function mount(Student $student): void
    {
        abort_if($student->school_id !== auth()->user()->school_id, 403);

        $this->student = $student->load([
            'enrollments.classRoom.feeStructures',
            'enrollments.payments',
            'enrollments.academicYear',
            'school',
        ]);
    }

    public function sendReminder(): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);
        $enrollment = $this->student->currentEnrollment?->load([
            'classRoom.feeStructures', 'payments', 'academicYear', 'student.school'
        ]);

        if (!$enrollment || $enrollment->balance() <= 0) {
            session()->flash('error', 'Aucun solde en attente pour cet élève.');
            return;
        }

        $parentEmail = $this->student->parent_email;
        if (!$parentEmail) {
            session()->flash('error', 'Aucun e-mail parent renseigné pour cet élève.');
            return;
        }

        try {
            Mail::to($parentEmail)->send(new BalanceReminderMail($enrollment));
            $this->reminderSent = true;
            session()->flash('success', "Rappel e-mail envoyé à {$parentEmail}.");
        } catch (\Throwable) {
            session()->flash('error', 'Impossible d\'envoyer l\'e-mail. Vérifiez la configuration SMTP.');
        }
    }

    public function sendSmsReminder(): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);
        $enrollment = $this->student->currentEnrollment?->load(['classRoom.feeStructures', 'payments']);

        if (!$enrollment || $enrollment->balance() <= 0) {
            session()->flash('error', 'Aucun solde en attente pour cet élève.');
            return;
        }

        $phone = $this->student->parent_phone;
        if (!$phone) {
            session()->flash('error', 'Aucun numéro de téléphone parent renseigné.');
            return;
        }

        $school   = $this->student->school;
        $balance  = number_format($enrollment->balance(), 0, ',', ' ');
        $message  = "Bonjour" . ($this->student->parent_name ? " {$this->student->parent_name}" : "") . ",\n"
                  . "{$school->name} vous rappelle que {$this->student->full_name} "
                  . "a un solde de {$balance} FCFA a regler.\n"
                  . "Merci de contacter l'administration.";

        $sms = app(SmsService::class);

        if (!$sms->isConfigured()) {
            session()->flash('error', 'SMS non configuré. Renseignez AT_API_KEY dans les paramètres.');
            return;
        }

        if ($sms->send($phone, $message)) {
            session()->flash('success', 'SMS envoyé au ' . $sms->formatPhone($phone) . '.');
        } else {
            session()->flash('error', 'Échec d\'envoi du SMS. Vérifiez la configuration Africa\'s Talking.');
        }
    }

    public function render()
    {
        $enrollment  = $this->student->currentEnrollment?->load(['classRoom.feeStructures', 'payments']);
        $smsReady    = app(SmsService::class)->isConfigured();

        return view('livewire.students.student-show', compact('enrollment', 'smsReady'))
            ->layout('layouts.app', ['title' => $this->student->full_name]);
    }
}
