<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 lg:pt-6 lg:px-8">
        <div class="flex items-center gap-3">
            @if($this->staff?->exists)
            <a href="{{ route('staff.show', $this->staff) }}" wire:navigate class="text-gray-400">
            @else
            <a href="{{ route('staff.index') }}" wire:navigate class="text-gray-400">
            @endif
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-bold text-gray-900">
                {{ $this->staff?->exists ? 'Modifier ' . $this->staff->full_name : 'Ajouter un membre' }}
            </h1>
        </div>
    </div>

    <div class="px-4 py-5 space-y-4 lg:px-8 lg:py-6 lg:max-w-xl">

        <div class="bg-white rounded-2xl border border-gray-200 p-4 space-y-4">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Prénom</label>
                    <input wire:model="first_name" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                           placeholder="Fatou">
                    @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nom</label>
                    <input wire:model="last_name" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                           placeholder="DIOP">
                    @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Poste</label>
                <select wire:model="role"
                        class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm">
                    @foreach(\App\Livewire\Staff\StaffForm::ROLES as $r)
                    <option value="{{ $r }}">{{ $r }}</option>
                    @endforeach
                </select>
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">
                    Matière <span class="text-gray-400 font-normal">(pour les enseignants)</span>
                </label>
                <input wire:model="subject" type="text"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                       placeholder="Mathématiques, Français…">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Téléphone</label>
                    <input wire:model="phone" type="tel"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                           placeholder="+221 77…">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Statut</label>
                    <select wire:model="status"
                            class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm">
                        <option value="actif">Actif</option>
                        <option value="inactif">Inactif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Salaire de base (FCFA)</label>
                <input wire:model="base_salary" type="number" min="0" step="1000"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                       placeholder="150 000">
                @error('base_salary') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        <button wire:click="save" wire:loading.attr="disabled"
                class="w-full bg-blue-600 text-white font-semibold py-3 rounded-2xl text-sm active:bg-blue-700">
            <span wire:loading.remove wire:target="save">
                {{ $this->staff?->exists ? 'Enregistrer les modifications' : 'Ajouter le membre' }}
            </span>
            <span wire:loading wire:target="save">Enregistrement…</span>
        </button>

        @if($this->staff?->exists)
        <button wire:click="delete"
                wire:confirm="Supprimer {{ $this->staff->full_name }} ? Ses données de salaire seront effacées. Cette action est irréversible."
                wire:loading.attr="disabled"
                class="w-full border border-red-200 text-red-500 font-semibold py-3 rounded-2xl text-sm active:bg-red-50">
            Supprimer ce membre
        </button>
        @endif

    </div>
</div>
