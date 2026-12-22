<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10 lg:pt-6 lg:px-8">
        <div class="lg:max-w-3xl lg:mx-auto">
            <h1 class="font-bold text-gray-900 text-lg">Paramètres</h1>
        </div>
    </div>

    <div class="px-4 py-5 space-y-6 lg:px-8 lg:py-8">
        <div class="lg:max-w-3xl lg:mx-auto space-y-6">

        {{-- Infos école --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-gray-900 text-sm">Informations de l'école</h2>
            </div>
            <div class="px-4 py-4 space-y-3">
                @if(session('success_school'))
                <div class="bg-green-50 text-green-700 text-sm rounded-xl px-3 py-2">{{ session('success_school') }}</div>
                @endif

                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nom de l'école</label>
                    <input wire:model="school_name" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm">
                    @error('school_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Ville</label>
                        <input wire:model="school_city" type="text"
                               class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                               placeholder="Dakar">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Téléphone</label>
                        <input wire:model="school_phone" type="tel"
                               class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                               placeholder="+221 77…">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                    <input wire:model="school_email" type="email"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2.5 px-3 text-sm"
                           placeholder="ecole@example.com">
                    @error('school_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button wire:click="saveSchool"
                        class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-xl text-sm"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="saveSchool">Enregistrer</span>
                    <span wire:loading wire:target="saveSchool">Enregistrement…</span>
                </button>
            </div>
        </div>

        {{-- Année scolaire --}}
        @if($this->activeYear)
        <div class="bg-blue-50 rounded-2xl px-4 py-3 flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-blue-600 font-medium">Année scolaire active</p>
                <p class="font-bold text-blue-900">{{ $this->activeYear->label }}</p>
                <p class="text-xs text-blue-600">
                    {{ $this->activeYear->starts_at->format('d/m/Y') }} – {{ $this->activeYear->ends_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
        @endif

        {{-- Classes & Frais --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h2 class="font-semibold text-gray-900 text-sm">Classes & Frais de scolarité</h2>
                </div>
                <button wire:click="$toggle('showNewClassForm')"
                        class="text-xs font-medium text-blue-600 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter
                </button>
            </div>

            {{-- Flash messages --}}
            @if(session('success_class'))
            <div class="px-4 pt-3">
                <div class="bg-green-50 text-green-700 text-sm rounded-xl px-3 py-2">{{ session('success_class') }}</div>
            </div>
            @endif
            @if(session('error_class'))
            <div class="px-4 pt-3">
                <div class="bg-red-50 text-red-700 text-sm rounded-xl px-3 py-2">{{ session('error_class') }}</div>
            </div>
            @endif
            @if(session('success_fee'))
            <div class="px-4 pt-3">
                <div class="bg-green-50 text-green-700 text-sm rounded-xl px-3 py-2">{{ session('success_fee') }}</div>
            </div>
            @endif

            {{-- Formulaire nouvelle classe --}}
            @if($showNewClassForm)
            <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
                <div class="flex gap-2">
                    <input wire:model="newClassName" type="text"
                           class="flex-1 rounded-xl border-gray-300 focus:ring-blue-500 py-2 px-3 text-sm"
                           placeholder="Ex : CP, 6ème A…"
                           wire:keydown.enter="addClass">
                    <button wire:click="addClass"
                            class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold">
                        OK
                    </button>
                    <button wire:click="$toggle('showNewClassForm')"
                            class="text-gray-400 px-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                @error('newClassName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            @endif

            {{-- Liste des classes --}}
            <div class="divide-y divide-gray-100">
                @forelse($classes as $class)
                <div class="px-4 py-3">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-semibold text-gray-900 text-sm">{{ $class->name }}</span>
                        <div class="flex items-center gap-2">
                            <button wire:click="$toggle('showNewFeeForm'); $set('newFeeClassId', {{ $class->id }})"
                                    class="text-xs text-indigo-600 font-medium">
                                + Frais
                            </button>
                            @if($class->enrollments->isEmpty())
                            <button wire:click="deleteClass({{ $class->id }})"
                                    wire:confirm="Supprimer la classe {{ $class->name }} ?"
                                    class="text-xs text-red-400">
                                Supprimer
                            </button>
                            @endif
                        </div>
                    </div>

                    {{-- Frais de la classe --}}
                    @if($class->feeStructures->isNotEmpty())
                    <div class="space-y-1.5">
                        @foreach($class->feeStructures as $fee)
                        <div class="flex items-center gap-2">
                            @if($editingFeeId === $fee->id)
                            <input wire:model="editingFeeAmount" type="number" min="1"
                                   class="flex-1 rounded-lg border-gray-300 focus:ring-blue-500 py-1.5 px-2 text-xs"
                                   wire:keydown.enter="saveFee"
                                   wire:keydown.escape="$set('editingFeeId', null)">
                            <button wire:click="saveFee" class="text-xs text-blue-600 font-semibold">OK</button>
                            <button wire:click="$set('editingFeeId', null)" class="text-xs text-gray-400">Annuler</button>
                            @else
                            <div class="flex-1 flex items-center justify-between bg-gray-50 rounded-lg px-3 py-1.5">
                                <div>
                                    <span class="text-xs text-gray-700">{{ $fee->label }}</span>
                                    <span class="text-xs text-gray-400 ml-1">({{ match($fee->frequency) { 'mensuel'=>'/mois','trimestriel'=>'/trim.','annuel'=>'/an' } }})</span>
                                </div>
                                <span class="text-xs font-semibold text-gray-900">{{ number_format($fee->amount, 0, ',', ' ') }} F</span>
                            </div>
                            <button wire:click="startEditFee({{ $fee->id }})" class="text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button wire:click="deleteFee({{ $fee->id }})"
                                    wire:confirm="Supprimer ce frais ?"
                                    class="text-red-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-xs text-gray-400 italic">Aucun frais défini</p>
                    @endif
                </div>
                @empty
                <div class="px-4 py-6 text-center">
                    <p class="text-sm text-gray-400">Aucune classe. Créez-en une pour commencer.</p>
                </div>
                @endforelse
            </div>

            {{-- Formulaire nouveau frais --}}
            @if($showNewFeeForm)
            <div class="px-4 py-4 bg-indigo-50 border-t border-indigo-100">
                <p class="text-xs font-semibold text-indigo-700 mb-3">Nouveau frais</p>
                <div class="space-y-2">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Classe</label>
                        <select wire:model="newFeeClassId"
                                class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2 px-3 text-sm">
                            <option value="">Sélectionner…</option>
                            @foreach($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('newFeeClassId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Libellé</label>
                        <input wire:model="newFeeLabel" type="text"
                               class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2 px-3 text-sm"
                               placeholder="Scolarité, Inscription…">
                        @error('newFeeLabel') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Montant (FCFA)</label>
                            <input wire:model="newFeeAmount" type="number" min="1"
                                   class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2 px-3 text-sm">
                            @error('newFeeAmount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Fréquence</label>
                            <select wire:model="newFeeFrequency"
                                    class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-2 px-3 text-sm">
                                <option value="mensuel">Mensuel</option>
                                <option value="trimestriel">Trimestriel</option>
                                <option value="annuel">Annuel</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-2 pt-1">
                        <button wire:click="addFee"
                                class="flex-1 bg-indigo-600 text-white py-2 rounded-xl text-sm font-semibold">
                            Ajouter
                        </button>
                        <button wire:click="$toggle('showNewFeeForm')"
                                class="flex-1 bg-white text-gray-600 py-2 rounded-xl text-sm border border-gray-300">
                            Annuler
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Personnel --}}
        <a href="{{ route('staff.index') }}"
           class="bg-white rounded-2xl border border-gray-200 flex items-center justify-between px-4 py-4 active:bg-gray-50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">Personnel</p>
                    <p class="text-xs text-gray-400">Enseignants, salaires, suivi</p>
                </div>
            </div>
            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>

        {{-- Déconnexion --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900 text-sm">Compte</h2>
            </div>
            <div class="px-4 py-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                    <span class="text-xs bg-blue-100 text-blue-700 font-medium px-2 py-1 rounded-full">
                        {{ ucfirst(auth()->user()->role ?? 'directeur') }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full bg-red-50 text-red-600 font-semibold py-2.5 rounded-xl text-sm border border-red-200">
                        Se déconnecter
                    </button>
                </form>
            </div>
        </div>

        </div>{{-- /lg:max-w-3xl --}}
    </div>
</div>
