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

        {{-- Infos parent --}}
        @if ($this->student->parent_phone)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Contact parent</p>
            <a href="tel:{{ $this->student->parent_phone }}" class="flex items-center gap-2 text-blue-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span class="font-medium">{{ $this->student->parent_phone }}</span>
            </a>
            @if ($this->student->parent_name)
            <p class="text-xs text-gray-400 mt-1">{{ $this->student->parent_name }}</p>
            @endif
        </div>
        @endif

    </div>
</div>
