<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white px-4 pt-10 pb-5 border-b border-gray-100">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('students.index') }}" wire:navigate class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-semibold text-gray-900">Fiche élève</h1>
            <a href="{{ route('students.edit', $this->student) }}" wire:navigate class="ml-auto text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </a>
        </div>

        {{-- Avatar + nom --}}
        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xl font-bold mb-2">
                {{ $this->student->initials }}
            </div>
            <h2 class="text-xl font-bold text-gray-900">{{ $this->student->full_name }}</h2>
            <p class="text-sm text-gray-400">
                {{ $enrollment?->classRoom?->name ?? '—' }} · Mat. {{ $this->student->matricule ?? 'N/A' }}
            </p>

            @if ($enrollment)
            @php $status = $enrollment->paymentStatus() @endphp
            <span class="mt-2 px-3 py-1 rounded-full text-xs font-bold
                {{ $status === 'paye' ? 'bg-green-100 text-green-700' : ($status === 'partiel' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600') }}">
                {{ $status === 'paye' ? 'PAYÉ' : ($status === 'partiel' ? 'PARTIEL' : 'EN RETARD') }}
            </span>
            @endif
        </div>
    </div>

    <div class="px-4 py-4 space-y-4">

        @if ($enrollment)
        {{-- Frais de scolarité --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Frais de scolarité {{ $enrollment->academicYear->label }}</p>

            @php
                $balance  = $enrollment->balance();
                $paid     = $enrollment->totalPaid();
                $due      = $enrollment->totalDue();
                $percent  = $due > 0 ? min(100, round(($paid / $due) * 100)) : 100;
            @endphp

            <p class="text-2xl font-bold {{ $balance > 0 ? 'text-red-500' : 'text-green-600' }}">
                {{ number_format($balance, 0, ',', ' ') }} F
                <span class="text-sm font-normal text-gray-400">restant à payer</span>
            </p>
            <div class="mt-2 bg-gray-100 rounded-full h-2">
                <div class="bg-blue-600 rounded-full h-2" style="width: {{ $percent }}%"></div>
            </div>
            <div class="flex justify-between text-xs text-gray-400 mt-1">
                <span>Payé : {{ number_format($paid, 0, ',', ' ') }} F</span>
                <span>Total : {{ number_format($due, 0, ',', ' ') }} F</span>
            </div>
            <div class="flex justify-between text-xs text-gray-500 mt-2">
                <span>Classe {{ $enrollment->classRoom->name }}</span>
                @foreach ($enrollment->classRoom->feeStructures as $fee)
                <span>{{ $fee->label }} : {{ number_format($fee->amount, 0, ',', ' ') }} F/{{ $fee->frequency }}</span>
                @endforeach
            </div>
        </div>

        {{-- Derniers paiements --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Derniers paiements</p>
            @forelse ($enrollment->payments->sortByDesc('paid_at')->take(5) as $payment)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-700">{{ $payment->paid_at->locale('fr')->isoFormat('D MMM YYYY') }}</p>
                        <p class="text-[10px] text-gray-400">{{ $payment->payment_method_label }}</p>
                    </div>
                </div>
                <p class="text-sm font-bold text-gray-800">{{ number_format($payment->amount, 0, ',', ' ') }} F</p>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-2">Aucun paiement enregistré</p>
            @endforelse
        </div>
        @endif

        {{-- Bouton encaisser --}}
        @if ($enrollment && $enrollment->balance() > 0)
        <a href="{{ route('payments.create.student', $this->student) }}" wire:navigate
           class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-4 rounded-2xl transition-colors">
            Encaisser {{ number_format(max(0, $enrollment->balance()), 0, ',', ' ') }} F
        </a>
        @endif

        {{-- Flash messages --}}
        @if (session('success'))
        <div class="p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 font-medium">
            {{ session('success') }}
        </div>
        @endif
        @if (session('error'))
        <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600 font-medium">
            {{ session('error') }}
        </div>
        @endif

        {{-- Infos parent --}}
        @if ($this->student->parent_phone || $this->student->parent_email)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Contact parent</p>

            @if ($this->student->parent_name)
            <p class="text-sm font-medium text-gray-700 mb-2">{{ $this->student->parent_name }}</p>
            @endif

            @if ($this->student->parent_phone)
            <a href="tel:{{ $this->student->parent_phone }}" class="flex items-center gap-2 text-blue-600 mb-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span class="text-sm font-medium">{{ $this->student->parent_phone }}</span>
            </a>
            @endif

            @if ($this->student->parent_email)
            <p class="flex items-center gap-2 text-gray-500 text-sm mb-3">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ $this->student->parent_email }}
            </p>

            {{-- Bouton rappel solde --}}
            @if ($enrollment && $enrollment->balance() > 0)
            <button wire:click="sendReminder" wire:loading.attr="disabled"
                class="w-full flex items-center justify-center gap-2 border border-orange-200 bg-orange-50 text-orange-700 text-sm font-semibold py-2.5 rounded-xl hover:bg-orange-100 transition-colors">
                <svg class="w-4 h-4" wire:loading.remove wire:target="sendReminder" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <svg class="w-4 h-4 animate-spin" wire:loading wire:target="sendReminder" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span wire:loading.remove wire:target="sendReminder">Envoyer un rappel par e-mail</span>
                <span wire:loading wire:target="sendReminder">Envoi en cours…</span>
            </button>
            @endif

            @endif
        </div>
        @endif

    </div>
</div>
