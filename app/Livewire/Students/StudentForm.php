<?php

namespace App\Livewire\Students;

use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\Student;
use Livewire\Component;

class StudentForm extends Component
{
    public ?Student $student = null;

    public string $first_name    = '';
    public string $last_name     = '';
    public string $parent_phone  = '';
    public string $parent_name   = '';
    public string $parent_email  = '';
    public string $class_room_id = '';

    protected function rules(): array
    {
        $schoolId = auth()->user()->school_id;

        return [
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'parent_phone'  => 'required|string|max:20',
            'parent_name'   => 'nullable|string|max:100',
            'parent_email'  => 'nullable|email|max:150',
            'class_room_id' => "required|exists:class_rooms,id,school_id,{$schoolId}",
        ];
    }

    protected $messages = [
        'first_name.required'    => 'Le prénom est obligatoire.',
        'last_name.required'     => 'Le nom est obligatoire.',
        'parent_phone.required'  => 'Le téléphone du parent est obligatoire.',
        'parent_email.email'     => 'Adresse e-mail invalide.',
        'class_room_id.required' => 'La classe est obligatoire.',
        'class_room_id.exists'   => 'Classe invalide.',
    ];

    public function mount(?Student $student = null): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);

        if ($student?->exists) {
            abort_if($student->school_id !== auth()->user()->school_id, 403);

            $this->student       = $student;
            $this->first_name    = $student->first_name;
            $this->last_name     = $student->last_name;
            $this->parent_phone  = $student->parent_phone ?? '';
            $this->parent_name   = $student->parent_name ?? '';
            $this->parent_email  = $student->parent_email ?? '';
            $enrollment          = $student->currentEnrollment;
            $this->class_room_id = $enrollment?->class_room_id ?? '';
        }
    }

    public function save(): void
    {
        abort_if(!auth()->user()->canEncaissement(), 403);
        $this->validate();

        $school = auth()->user()->school;
        $year   = $school->activeYear();

        $student = $this->student ?? new Student(['school_id' => $school->id]);
        $student->fill([
            'first_name'    => $this->first_name,
            'last_name'     => strtoupper($this->last_name),
            'parent_phone'  => $this->parent_phone,
            'parent_name'   => $this->parent_name,
            'parent_email'  => $this->parent_email ?: null,
        ]);
        $student->save();

        if ($year) {
            Enrollment::updateOrCreate(
                ['student_id' => $student->id, 'academic_year_id' => $year->id],
                ['class_room_id' => $this->class_room_id]
            );
        }

        session()->flash('success', 'Élève enregistré avec succès.');
        $this->redirect(route('students.show', $student), navigate: true);
    }

    public function render()
    {
        $school  = auth()->user()->school;
        $classes = ClassRoom::where('school_id', $school->id)->orderBy('name')->get();
        $title   = $this->student?->exists ? 'Modifier l\'élève' : 'Nouvel élève';

        return view('livewire.students.student-form', compact('classes', 'title'))
            ->layout('layouts.app', ['title' => $title]);
    }
}
