<div class="page-transition">

    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10 lg:pt-6 lg:px-8">
        <div class="lg:max-w-2xl lg:mx-auto flex items-center gap-3">
            <a href="{{ route('dashboard') }}" wire:navigate class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-semibold text-gray-900">Encaisser</h1>
        </div>
    </div>

    <div class="px-4 py-5 space-y-4 lg:px-8 lg:py-8 lg:max-w-2xl lg:mx-auto">

        {{-- Reçu généré --}}
        @if ($createdPayment)
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center space-y-3">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="font-bold text-gray-900 text-lg">Paiement enregistré</h2>
            <div class="bg-white rounded-xl p-4 text-left space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-400">Reçu N°</span><span class="font-mono font-bold">{{ $createdPayment->receipt_number }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Élève</span><span class="font-semibold">{{ $createdPayment->enrollment->student->full_name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Objet</span><span>{{ $createdPayment->label }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Mode</span><span>{{ $createdPayment->payment_method_label }}</span></div>
                <div class="flex justify-between border-t pt-2"><span class="font-semibold">Montant payé</span><span class="font-bold text-blue-600 text-lg">{{ number_format($createdPayment->amount, 0, ',', ' ') }} F</span></div>
            </div>
            {{-- Bouton PDF --}}
            <a href="{{ route('payments.receipt', $createdPayment) }}" target="_blank"
               class="w-full flex items-center justify-center gap-2 bg-white border-2 border-blue-600 text-blue-600 font-semibold py-3 rounded-xl text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Télécharger le reçu PDF
            </a>
            <div class="flex gap-3">
                <a href="{{ route('payments.create') }}" wire:navigate
                   class="flex-1 bg-blue-600 text-white text-center py-3 rounded-xl font-semibold text-sm">
                    Nouveau paiement
                </a>
                <a href="{{ route('students.show', $createdPayment->enrollment->student) }}" wire:navigate
                   class="flex-1 bg-gray-100 text-gray-700 text-center py-3 rounded-xl font-semibold text-sm">
                    Voir la fiche
                </a>
            </div>
        </div>

        {{-- Modal confirmation --}}
        @elseif ($showConfirm)
        <div class="bg-white rounded-2xl border border-gray-200 shadow p-6 space-y-4">
            <div class="text-center">
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2 class="font-bold text-gray-900">Confirmer le paiement ?</h2>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-400">Élève</span><span class="font-semibold">{{ $student->full_name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Montant</span><span class="font-bold text-blue-600">{{ number_format($amount, 0, ',', ' ') }} F</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Mode</span><span>{{ match($method) { 'especes'=>'Espèces','mobile_money'=>'Mobile Money',default=>'Virement' } }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Reste à payer</span><span>{{ number_format(max(0, ($enrollment?->balance() ?? 0) - $amount), 0, ',', ' ') }} F</span></div>
            </div>
            <div class="flex gap-3 pt-2">
                <button wire:click="$set('showConfirm', false)"
                        class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-semibold text-sm">Annuler</button>
                <button wire:click="savePayment"
                        class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-semibold text-sm"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove>Confirmer</span>
                    <span wire:loading>…</span>
                </button>
            </div>
        </div>

        @else

        {{-- Recherche élève --}}
        @if (!$student)
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Rechercher un élève</label>
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="search"
                       class="w-full pl-9 pr-4 py-3 rounded-xl border-gray-300 focus:ring-blue-500"
                       placeholder="Nom de l'élève…">
            </div>

            @if (strlen($search) >= 2)
            <div class="mt-2 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                @forelse ($this->students as $s)
                <button wire:click="selectStudent({{ $s->id }})"
                        class="w-full flex items-center gap-3 p-3 hover:bg-gray-50 border-b border-gray-100 last:border-0 text-left">
                    <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-sm font-bold">
                        {{ $s->initials }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $s->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $s->enrollments->first()?->classRoom?->name ?? '—' }}</p>
                    </div>
                </button>
                @empty
                <p class="text-sm text-gray-400 p-3 text-center">Aucun résultat</p>
                @endforelse
            </div>
            @endif
        </div>

        @else

        {{-- Élève sélectionné --}}
        <div class="bg-blue-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-200 flex items-center justify-center text-blue-800 font-bold">
                {{ $student->initials }}
            </div>
            <div class="flex-1">
                <p class="font-semibold text-gray-900">{{ $student->full_name }}</p>
                <p class="text-xs text-gray-500">{{ $enrollment?->classRoom?->name ?? '—' }} · Reste {{ number_format(max(0, $enrollment?->balance() ?? 0), 0, ',', ' ') }} F</p>
            </div>
            <button wire:click="$set('student', null)" class="text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Formulaire paiement --}}
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Objet du paiement</label>
                <input wire:model="label" type="text"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="Scolarité novembre 2026">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Montant reçu (FCFA)</label>
                <input wire:model="amount" type="number" min="0"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4 text-lg font-bold"
                       placeholder="0">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mode de paiement</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['especes'=>'Espèces','mobile_money'=>'Mobile Money','virement'=>'Virement'] as $val => $lbl)
                    <button type="button" wire:click="$set('method', '{{ $val }}')"
                            class="py-2.5 rounded-xl text-sm font-medium border transition-colors
                                   {{ $method === $val ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-300' }}">
                        {{ $lbl }}
                    </button>
                    @endforeach
                </div>
            </div>

            @if ($amount > 0 && $enrollment)
            <div class="bg-green-50 rounded-xl p-3 text-sm text-green-700">
                Reste après paiement : {{ number_format(max(0, $enrollment->balance() - $amount), 0, ',', ' ') }} F
            </div>
            @endif

            <button wire:click="confirmPayment"
                    class="w-full bg-blue-600 text-white font-semibold py-4 rounded-2xl"
                    wire:loading.attr="disabled">
                Enregistrer le paiement
            </button>
        </div>
        @endif
        @endif

    </div>
</div>
