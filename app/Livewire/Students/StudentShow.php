<?php

namespace App\Livewire\Students;

use App\Models\Student;
use Livewire\Component;

class StudentShow extends Component
{
    public Student $student;

    public function mount(Student $student): void
    {
        abort_if($student->school_id !== auth()->user()->school_id, 403);

        $this->student = $student->load([
            'enrollments.classRoom.feeStructures',
            'enrollments.payments',
            'enrollments.academicYear',
        ]);
    }

    public function render()
    {
        $enrollment = $this->student->currentEnrollment?->load(['classRoom.feeStructures', 'payments']);

        return view('livewire.students.student-show', compact('enrollment'))
            ->layout('layouts.app', ['title' => $this->student->full_name]);
    }
}
