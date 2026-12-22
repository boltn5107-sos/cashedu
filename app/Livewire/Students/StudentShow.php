<?php

namespace App\Livewire\Students;

use App\Mail\BalanceReminderMail;
use App\Models\Student;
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
        ]);
    }

    public function sendReminder(): void
    {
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
            session()->flash('success', "Rappel envoyé à {$parentEmail}.");
        } catch (\Throwable $e) {
            session()->flash('error', 'Impossible d\'envoyer l\'e-mail. Vérifiez la configuration SMTP.');
        }
    }

    public function render()
    {
        $enrollment = $this->student->currentEnrollment?->load(['classRoom.feeStructures', 'payments']);

        return view('livewire.students.student-show', compact('enrollment'))
            ->layout('layouts.app', ['title' => $this->student->full_name]);
    }
}
