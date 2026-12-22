<div class="page-transition">

    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900">Finances</h1>
            <a href="{{ route('expenses.create') }}" wire:navigate
               class="text-xs text-blue-600 font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Dépense
            </a>
        </div>
    </div>

    <div class="px-4 py-4 space-y-4">

        {{-- Période --}}
        <div class="flex gap-2">
            @foreach (['month'=>'Mois','trimester'=>'Trimestre','year'=>'Année'] as $val => $lbl)
            <button wire:click="$set('period', '{{ $val }}')"
                    class="flex-1 py-2 rounded-xl text-sm font-medium transition-colors
                           {{ $period === $val ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                {{ $lbl }}
            </button>
            @endforeach
        </div>

        {{-- Solde du mois --}}
        <div class="bg-blue-600 rounded-2xl p-5 text-white">
            <p class="text-xs text-blue-200 uppercase tracking-wide">Solde</p>
            <p class="text-3xl font-bold mt-1">{{ number_format($balance, 0, ',', ' ') }} F</p>
            <p class="text-xs text-blue-200 mt-1">Recettes − Dépenses</p>
            <div class="grid grid-cols-2 gap-3 mt-4">
                <div class="bg-blue-700/50 rounded-xl p-3">
                    <p class="text-xs text-blue-300">Recettes</p>
                    <p class="font-bold text-green-300">{{ number_format($collected, 0, ',', ' ') }} F</p>
                </div>
                <div class="bg-blue-700/50 rounded-xl p-3">
                    <p class="text-xs text-blue-300">Dépenses</p>
                    <p class="font-bold text-red-300">{{ number_format($totalExpenses, 0, ',', ' ') }} F</p>
                </div>
            </div>
        </div>

        {{-- Mini graphique 6 mois --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4">
            <p class="text-xs text-gray-400 mb-3">Recettes et dépenses · 6 derniers mois</p>
            @php $maxVal = max($chartData->max('collected'), $chartData->max('expenses'), 1) @endphp
            <div class="flex items-end gap-1 h-20">
                @foreach ($chartData as $data)
                <div class="flex-1 flex flex-col items-center gap-0.5">
                    <div class="w-full flex gap-0.5 items-end" style="height: 60px">
                        <div class="flex-1 bg-blue-400 rounded-t" style="height: {{ max(2, round(($data['collected'] / $maxVal) * 60)) }}px"></div>
                        <div class="flex-1 bg-red-300 rounded-t" style="height: {{ max(2, round(($data['expenses'] / $maxVal) * 60)) }}px"></div>
                    </div>
                    <span class="text-[9px] text-gray-400">{{ $data['label'] }}</span>
                </div>
                @endforeach
            </div>
            <div class="flex gap-4 mt-2 text-[10px] text-gray-500">
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 bg-blue-400 rounded-sm inline-block"></span>Recettes</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 bg-red-300 rounded-sm inline-block"></span>Dépenses</span>
            </div>
        </div>

        {{-- Derniers paiements --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Derniers paiements</p>
            @forelse ($recentPayments as $p)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $p->enrollment->student->full_name }}</p>
                    <p class="text-xs text-gray-400">{{ $p->label }} · {{ $p->payment_method_label }}</p>
                </div>
                <p class="text-sm font-bold text-green-600">+{{ number_format($p->amount, 0, ',', ' ') }} F</p>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-3">Aucun paiement ce mois</p>
            @endforelse
        </div>

        {{-- Dernières dépenses --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Dernières dépenses</p>
                <a href="{{ route('expenses.create') }}" wire:navigate class="text-xs text-blue-600 font-medium">+ Ajouter</a>
            </div>
            @forelse ($recentExpenses as $e)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $e->label }}</p>
                    <p class="text-xs text-gray-400">{{ $e->spent_at->locale('fr')->isoFormat('D MMM') }} · {{ $e->category->name }}</p>
                </div>
                <p class="text-sm font-bold text-red-500">-{{ number_format($e->amount, 0, ',', ' ') }} F</p>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-3">Aucune dépense enregistrée</p>
            @endforelse
        </div>

    </div>
</div>
