<?php

namespace App\Livewire\Students;

use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;

class StudentList extends Component
{
    use WithPagination;

    public string $search   = '';
    public string $filter   = ''; // '', 'impaye', 'partiel', 'paye'
    public string $classFilter = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilter(): void { $this->resetPage(); }

    public function render()
    {
        $school   = auth()->user()->school;
        $year     = $school?->activeYear();
        $classes  = ClassRoom::where('school_id', $school?->id)->orderBy('name')->get();

        $query = Student::where('school_id', $school?->id)
            ->when($this->search, fn($q) =>
                $q->where(fn($q2) =>
                    $q2->where('first_name', 'ilike', "%{$this->search}%")
                       ->orWhere('last_name',  'ilike', "%{$this->search}%")
                       ->orWhere('matricule',  'ilike', "%{$this->search}%")
                )
            )
            ->with(['enrollments' => fn($q) =>
                $q->where('academic_year_id', $year?->id)
                  ->with(['classRoom', 'payments', 'classRoom.feeStructures'])
            ])
            ->orderBy('last_name');

        if ($this->classFilter) {
            $query->whereHas('enrollments', fn($q) =>
                $q->where('class_room_id', $this->classFilter)
                  ->where('academic_year_id', $year?->id)
            );
        }

        $students = $query->paginate(30);

        // Calculer le statut pour chaque élève
        $students->getCollection()->transform(function ($student) use ($year) {
            $enrollment = $student->enrollments->first();
            $student->enrollment    = $enrollment;
            $student->balance       = $enrollment ? $enrollment->balance() : 0;
            $student->totalPaid     = $enrollment ? $enrollment->totalPaid() : 0;
            $student->totalDue      = $enrollment ? $enrollment->totalDue() : 0;
            $student->paymentStatus = $enrollment ? $enrollment->paymentStatus() : null;
            return $student;
        });

        if ($this->filter) {
            $students->setCollection(
                $students->getCollection()->filter(fn($s) => $s->paymentStatus === $this->filter)
            );
        }

        return view('livewire.students.student-list', compact('students', 'classes'))
            ->layout('layouts.app', ['title' => 'Élèves']);
    }
}
