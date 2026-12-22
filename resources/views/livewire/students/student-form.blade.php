<div class="page-transition">

    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10 lg:pt-6 lg:px-8">
        <div class="max-w-2xl mx-auto flex items-center gap-3">
            <a href="{{ route('students.index') }}" wire:navigate class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-semibold text-gray-900">{{ $title }}</h1>
        </div>
    </div>

    <form wire:submit="save" class="px-4 py-5 space-y-4 lg:px-8 lg:py-8">
        <div class="max-w-2xl mx-auto space-y-4">

            <div class="bg-blue-50 rounded-xl p-3 text-xs text-blue-700">
                Étape 1 sur 1 · 4 champs seulement
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prénom *</label>
                    <input wire:model="first_name" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-3"
                           placeholder="Amadou">
                    @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                    <input wire:model="last_name" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-3"
                           placeholder="DIALLO">
                    @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Classe *</label>
                <select wire:model.live="class_room_id"
                        class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-3">
                    <option value="">Sélectionner une classe</option>
                    @foreach ($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
                @error('class_room_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone du parent *</label>
                    <input wire:model="parent_phone" type="tel"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-3"
                           placeholder="+221 77 123 45 67">
                    @error('parent_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom du parent</label>
                    <input wire:model="parent_name" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-3"
                           placeholder="Facultatif">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    E-mail du parent
                    <span class="text-gray-400 font-normal text-xs ml-1">— pour les reçus et rappels automatiques</span>
                </label>
                <input wire:model="parent_email" type="email"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-3"
                       placeholder="parent@email.com (facultatif)">
                @error('parent_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            @if ($class_room_id)
            @php
                $selectedClass = $classes->firstWhere('id', $class_room_id);
                $year = auth()->user()->school?->activeYear();
                $fees = $selectedClass?->feeStructures()->where('academic_year_id', $year?->id)->get();
            @endphp
            @if ($fees && $fees->isNotEmpty())
            <div class="bg-green-50 rounded-xl p-4 text-sm">
                <p class="font-medium text-green-800 mb-1">Frais appliqués automatiquement</p>
                @foreach ($fees as $fee)
                <p class="text-green-700">{{ $fee->label }} : {{ number_format($fee->amount, 0, ',', ' ') }} F / {{ $fee->frequency }}</p>
                @endforeach
            </div>
            @endif
            @endif

            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-2xl transition-colors"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove>Enregistrer l'élève</span>
                    <span wire:loading>Enregistrement…</span>
                </button>
            </div>

        </div>
    </form>
</div>
