<div class="page-transition">

    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('staff.index') }}" wire:navigate class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-semibold text-gray-900">Fiche personnel</h1>
        </div>

        <div class="flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 text-xl font-bold mb-2">
                {{ $this->staff->initials }}
            </div>
            <h2 class="text-xl font-bold text-gray-900">{{ $this->staff->full_name }}</h2>
            <p class="text-sm text-gray-400">{{ $this->staff->role }}{{ $this->staff->subject ? ' · '.$this->staff->subject : '' }}</p>
            <span class="mt-2 px-3 py-1 rounded-full text-xs font-bold
                {{ $this->staff->status === 'actif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                {{ strtoupper($this->staff->status) }}
            </span>
        </div>
    </div>

    <div class="px-4 py-4 space-y-4">

        {{-- Salaire du mois --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-400">Salaire mensuel</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($this->staff->base_salary, 0, ',', ' ') }} F</p>
                </div>
                <span class="text-xs font-bold px-2 py-1 rounded-full
                    {{ $monthStatus === 'paye' ? 'bg-green-100 text-green-700' : ($monthStatus === 'partiel' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600') }}">
                    {{ now()->locale('fr')->isoFormat('MMMM') }} : {{ strtoupper($monthStatus === 'paye' ? 'PAYÉ' : ($monthStatus === 'partiel' ? 'PARTIEL' : 'À PAYER')) }}
                </span>
            </div>
        </div>

        {{-- Historique paiements --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Historique</p>
            @forelse ($this->staff->salaryPayments as $payment)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-800">
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $payment->period)->locale('fr')->isoFormat('MMMM YYYY') }}
                    </p>
                    <p class="text-xs text-gray-400">{{ $payment->payment_method }}</p>
                </div>
                <p class="text-sm font-bold text-gray-700">{{ number_format($payment->net_paid, 0, ',', ' ') }} F</p>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-3">Aucun paiement enregistré</p>
            @endforelse
        </div>

        {{-- Téléphone --}}
        @if ($this->staff->phone)
        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
            <a href="tel:{{ $this->staff->phone }}" class="flex items-center gap-2 text-blue-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span class="font-medium">{{ $this->staff->phone }}</span>
            </a>
        </div>
        @endif

    </div>
</div>
