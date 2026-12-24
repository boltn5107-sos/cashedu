<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10 lg:pt-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="font-bold text-gray-900 text-lg">Paramètres</h1>
        </div>
    </div>

    {{-- Bandeau de bienvenue après inscription --}}
    @if(session('setup_welcome'))
    <div class="mx-4 mt-4 lg:mx-8 bg-green-50 border border-green-200 rounded-2xl p-4 flex items-start gap-3">
        <div class="w-9 h-9 bg-green-500 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold text-green-800 text-sm">Votre école est créée !</p>
            <p class="text-xs text-green-700 mt-0.5">Commencez par ajouter vos classes ci-dessous, puis configurez les frais de scolarité.</p>
        </div>
    </div>
    @endif

    <div class="px-4 py-5 space-y-6 lg:px-8 lg:py-8">
        <div class="max-w-4xl mx-auto space-y-6">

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

            {{-- Niveaux courants — chips rapides --}}
            @php
                $existingLower = $classes->pluck('name')->map(fn($n) => mb_strtolower($n))->toArray();
                $available = array_values(array_filter(
                    \App\Livewire\Settings\SettingsIndex::PRESET_CLASSES,
                    fn($p) => !in_array(mb_strtolower($p), $existingLower)
                ));
            @endphp
            @if(!empty($available))
            <div class="px-4 py-3 border-b border-gray-100">
                <p class="text-xs text-gray-400 mb-2">Ajouter un niveau :</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($available as $preset)
                    <button wire:click="addPresetClass('{{ $preset }}')"
                            class="px-3 py-1.5 bg-gray-50 border border-gray-200 text-gray-700 text-xs font-medium rounded-full hover:border-indigo-400 hover:text-indigo-600 transition-colors">
                        + {{ $preset }}
                    </button>
                    @endforeach
                </div>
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

        {{-- Équipe --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                <div class="w-7 h-7 bg-teal-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-gray-900 text-sm">Équipe</h2>
            </div>
            <div class="px-4 py-4 space-y-4">

                {{-- Code d'invitation --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-2">Code d'invitation</label>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 bg-gray-50 rounded-xl border border-gray-200 px-4 py-2.5 flex items-center justify-between">
                            <span class="font-mono font-bold text-gray-900 tracking-widest text-sm">{{ $inviteCode ?? '—' }}</span>
                            <button type="button"
                                    onclick="navigator.clipboard.writeText('{{ $inviteCode ?? '' }}').then(() => { this.textContent = 'Copié !'; setTimeout(() => this.textContent = 'Copier', 1500); })"
                                    class="text-xs text-blue-600 font-medium ml-3 flex-shrink-0">
                                Copier
                            </button>
                        </div>
                        <button wire:click="regenerateInviteCode"
                                wire:confirm="Générer un nouveau code ? L'ancien ne fonctionnera plus."
                                class="text-xs text-gray-400 hover:text-orange-500 border border-gray-200 rounded-xl px-3 py-2.5 transition-colors flex-shrink-0">
                            Nouveau code
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5">Partagez ce code pour inviter des collaborateurs dans votre école.</p>
                </div>

                {{-- Membres --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-2">Membres</label>
                    @if(isset($members) && $members->isNotEmpty())
                    <div class="divide-y divide-gray-100 rounded-xl border border-gray-200 overflow-hidden">
                        @foreach($members as $member)
                        <div class="flex items-center gap-3 px-4 py-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-bold flex-shrink-0">
                                {{ substr($member->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $member->name }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $member->email }}</p>
                            </div>
                            @if(auth()->user()->role === 'directeur' && $member->id !== auth()->id())
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <select wire:change="updateMemberRole({{ $member->id }}, $event.target.value)"
                                        class="text-xs rounded-lg border-gray-300 focus:ring-blue-500 py-1 px-2">
                                    <option value="directeur" {{ ($member->role ?? 'directeur') === 'directeur' ? 'selected' : '' }}>Directeur</option>
                                    <option value="caissier"  {{ ($member->role ?? '') === 'caissier'  ? 'selected' : '' }}>Caissier</option>
                                    <option value="lecture"   {{ ($member->role ?? '') === 'lecture'   ? 'selected' : '' }}>Lecture seule</option>
                                </select>
                                <button wire:click="removeMember({{ $member->id }})"
                                        wire:confirm="Retirer {{ $member->name }} de l'équipe ?"
                                        class="text-red-300 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            @else
                            <span class="text-xs bg-gray-100 text-gray-600 font-medium px-2 py-1 rounded-full flex-shrink-0">
                                {{ match($member->role ?? 'directeur') { 'directeur' => 'Directeur', 'caissier' => 'Caissier', 'lecture' => 'Lecture seule', default => ucfirst($member->role) } }}
                            </span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic py-2">Vous êtes seul pour l'instant.</p>
                    @endif
                </div>

            </div>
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

        {{-- Langue --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                <div class="w-7 h-7 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-gray-900 text-sm">Langue de l'interface</h2>
            </div>
            <div class="px-4 py-4">
                <div class="grid grid-cols-3 gap-3">
                    <button wire:click="setLocale('fr')"
                            class="flex flex-col items-center gap-1.5 py-3 px-2 rounded-xl border-2 transition-colors
                                   {{ app()->getLocale() === 'fr' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50' }}">
                        <span class="text-xl">🇫🇷</span>
                        <span class="text-xs font-semibold">Français</span>
                    </button>
                    <button wire:click="setLocale('ar')"
                            class="flex flex-col items-center gap-1.5 py-3 px-2 rounded-xl border-2 transition-colors
                                   {{ app()->getLocale() === 'ar' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50' }}">
                        <span class="text-xl">🇸🇳</span>
                        <span class="text-xs font-semibold">العربية</span>
                    </button>
                    <button wire:click="setLocale('wo')"
                            class="flex flex-col items-center gap-1.5 py-3 px-2 rounded-xl border-2 transition-colors
                                   {{ app()->getLocale() === 'wo' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50' }}">
                        <span class="text-xl">🌍</span>
                        <span class="text-xs font-semibold">Wolof</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Notifications --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                <div class="w-7 h-7 bg-pink-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-gray-900 text-sm">Canaux de notification</h2>
            </div>
            <div class="px-4 py-4 space-y-3">

                @if(session('success_sms_test'))
                <div class="bg-green-50 text-green-700 text-sm rounded-xl px-3 py-2">{{ session('success_sms_test') }}</div>
                @endif
                @if(session('error_sms_test'))
                <div class="bg-red-50 text-red-700 text-sm rounded-xl px-3 py-2">{{ session('error_sms_test') }}</div>
                @endif

                {{-- WhatsApp --}}
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">WhatsApp</p>
                            <p class="text-xs text-gray-400">Lien direct, sans configuration</p>
                        </div>
                    </div>
                    <span class="text-xs bg-green-100 text-green-700 font-semibold px-2.5 py-1 rounded-full">Actif</span>
                </div>

                {{-- Email --}}
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 {{ $mailConfigured ? 'bg-blue-100' : 'bg-gray-100' }} rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 {{ $mailConfigured ? 'text-blue-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">E-mail</p>
                            <p class="text-xs text-gray-400">
                                @if($mailConfigured) SMTP configuré ({{ config('mail.from.address') }})
                                @else Mode journal — configurer MAIL_MAILER dans .env
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($mailConfigured)
                    <span class="text-xs bg-blue-100 text-blue-700 font-semibold px-2.5 py-1 rounded-full">Actif</span>
                    @else
                    <span class="text-xs bg-gray-100 text-gray-500 font-semibold px-2.5 py-1 rounded-full">Log</span>
                    @endif
                </div>

                {{-- SMS --}}
                <div class="flex items-center justify-between py-2">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 {{ $smsReady ? 'bg-blue-100' : 'bg-gray-100' }} rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 {{ $smsReady ? 'text-blue-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">SMS (Africa's Talking)</p>
                            <p class="text-xs text-gray-400">
                                @if($smsReady) Configuré — mode {{ config('services.africastalking.env', 'sandbox') }}
                                @else Renseignez AT_API_KEY dans .env
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($smsReady)
                    <button wire:click="testSms" wire:loading.attr="disabled"
                            class="text-xs bg-blue-600 text-white font-semibold px-3 py-1.5 rounded-lg hover:bg-blue-700 transition-colors flex-shrink-0">
                        <span wire:loading.remove wire:target="testSms">Tester</span>
                        <span wire:loading wire:target="testSms">…</span>
                    </button>
                    @else
                    <span class="text-xs bg-gray-100 text-gray-400 font-semibold px-2.5 py-1 rounded-full">Non configuré</span>
                    @endif
                </div>

            </div>
        </div>

        {{-- Recommander CashEdu --}}
        @php
            $appUrl      = config('app.url');
            $schoolName  = auth()->user()->school?->name ?? 'mon école';
            $dirName     = auth()->user()->name;
            $waShareText = urlencode(
                "Bonjour ! Je suis {$dirName}, directeur de {$schoolName}.\n"
                . "Je gère mon école avec CashEdu — paiements, élèves, personnel, tout en un.\n"
                . "C'est gratuit pour commencer :\n"
                . "👉 {$appUrl}"
            );
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                </div>
                <h2 class="font-semibold text-gray-900 text-sm">Recommander CashEdu</h2>
            </div>
            <div class="px-4 py-4">
                <p class="text-sm text-gray-500 mb-4">
                    Partagez CashEdu avec un confrère directeur. Le message inclut votre nom et votre école — personnalisez-le avant d'envoyer.
                </p>

                {{-- Aperçu du message --}}
                <div class="bg-gray-50 rounded-xl border border-gray-200 px-4 py-3 mb-4 text-xs text-gray-600 leading-relaxed whitespace-pre-line font-mono">Bonjour ! Je suis {{ $dirName }}, directeur de {{ $schoolName }}.
Je gère mon école avec CashEdu — paiements, élèves, personnel, tout en un.
C'est gratuit pour commencer :
👉 {{ $appUrl }}</div>

                {{-- Boutons de partage --}}
                <div class="flex flex-col gap-2 sm:flex-row">
                    <a href="https://wa.me/?text={{ $waShareText }}" target="_blank" rel="noopener"
                       class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Envoyer sur WhatsApp
                    </a>
                    <button type="button"
                            onclick="navigator.clipboard.writeText('{{ $appUrl }}').then(() => { var t = document.getElementById('share-copy-label'); t.textContent = 'Copié !'; setTimeout(() => t.textContent = 'Copier le lien', 2000); })"
                            class="flex items-center justify-center gap-2 border border-gray-200 bg-gray-50 hover:bg-gray-100 text-gray-700 text-sm font-semibold py-2.5 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span id="share-copy-label">Copier le lien</span>
                    </button>
                </div>
            </div>
        </div>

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
                        {{ match(auth()->user()->role ?? 'directeur') { 'directeur' => 'Directeur', 'caissier' => 'Caissier', 'lecture' => 'Lecture seule', default => ucfirst(auth()->user()->role) } }}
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
