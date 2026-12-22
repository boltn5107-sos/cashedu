<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white sticky top-0 z-10 border-b border-gray-100 px-4 pt-10 pb-3">
        <div class="flex items-center justify-between mb-3">
            <h1 class="text-xl font-bold text-gray-900">Élèves</h1>
            <a href="{{ route('students.create') }}" wire:navigate
               class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </a>
        </div>

        {{-- Recherche --}}
        <div class="relative mb-3">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.300ms="search" type="search"
                   class="w-full pl-9 pr-4 py-2.5 bg-gray-100 rounded-xl border-0 text-sm focus:ring-2 focus:ring-blue-500"
                   placeholder="Rechercher un élève…">
        </div>

        {{-- Filtres --}}
        <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide">
            @foreach ([''=>'Tous', 'impaye'=>'Impayés', 'partiel'=>'Partiels', 'paye'=>'Soldés'] as $val => $lbl)
            <button wire:click="$set('filter', '{{ $val }}')"
                    class="flex-shrink-0 px-3 py-1.5 rounded-full text-xs font-medium transition-colors
                           {{ $filter === $val ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                {{ $lbl }}
            </button>
            @endforeach

            @foreach ($classes as $class)
            <button wire:click="$set('classFilter', '{{ $class->id }}')"
                    class="flex-shrink-0 px-3 py-1.5 rounded-full text-xs font-medium transition-colors
                           {{ $classFilter == $class->id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                {{ $class->name }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Liste --}}
    <div class="px-4 py-3">
        <p class="text-xs text-gray-400 mb-3">{{ $students->total() }} ÉLÈVES</p>

        <div class="space-y-2">
            @forelse ($students as $student)
            <a href="{{ route('students.show', $student) }}" wire:navigate
               class="flex items-center justify-between bg-white rounded-2xl p-4 shadow-sm border border-gray-100 active:bg-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-semibold text-blue-700 text-sm">
                        {{ $student->initials }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $student->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $student->enrollment?->classRoom?->name ?? '—' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    @if ($student->paymentStatus === 'paye')
                        <span class="inline-block bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full">PAYÉ</span>
                    @elseif ($student->paymentStatus === 'partiel')
                        <p class="text-sm font-bold text-orange-500">{{ number_format($student->balance, 0, ',', ' ') }} F</p>
                        <span class="inline-block bg-orange-100 text-orange-600 text-[10px] font-bold px-2 py-0.5 rounded-full">PARTIEL</span>
                    @elseif ($student->paymentStatus === 'impaye')
                        <p class="text-sm font-bold text-red-500">{{ number_format($student->balance, 0, ',', ' ') }} F</p>
                        <span class="inline-block bg-red-100 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded-full">EN RETARD</span>
                    @endif
                </div>
            </a>
            @empty
            <div class="text-center py-12 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm">Aucun élève trouvé</p>
                <a href="{{ route('students.create') }}" wire:navigate class="mt-2 inline-block text-blue-600 text-sm font-medium">+ Ajouter un élève</a>
            </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $students->links() }}</div>
    </div>
</div>
