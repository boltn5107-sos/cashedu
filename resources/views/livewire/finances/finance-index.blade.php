<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white sticky top-0 z-10 border-b border-gray-100 px-4 pt-10 pb-4 lg:pt-6 lg:px-8">
        <div class="w-full flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900">Finances</h1>
            <div class="flex items-center gap-3">
                {{-- Période --}}
                <div class="hidden lg:flex gap-1 bg-gray-100 rounded-xl p-1">
                    @foreach (['month'=>'Mois','trimester'=>'Trimestre','year'=>'Année'] as $val => $lbl)
                    <button wire:click="$set('period', '{{ $val }}')"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
                                   {{ $period === $val ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        {{ $lbl }}
                    </button>
                    @endforeach
                </div>
                @if(auth()->user()->isDirecteur())
                <a href="{{ route('expenses.create') }}" wire:navigate
                   class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="hidden lg:inline">Nouvelle dépense</span>
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="px-4 py-4 lg:px-8 lg:py-6">
        <div class="w-full space-y-5">

            {{-- Période mobile --}}
            <div class="flex gap-2 lg:hidden">
                @foreach (['month'=>'Mois','trimester'=>'Trimestre','year'=>'Année'] as $val => $lbl)
                <button wire:click="$set('period', '{{ $val }}')"
                        class="flex-1 py-2 rounded-xl text-sm font-medium transition-colors
                               {{ $period === $val ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                    {{ $lbl }}
                </button>
                @endforeach
            </div>

            {{-- KPI banner --}}
            <div class="bg-blue-600 rounded-2xl p-5 text-white lg:flex lg:items-center lg:justify-between lg:gap-6">
                <div>
                    <p class="text-xs text-blue-200 uppercase tracking-wide">Solde net</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($balance, 0, ',', ' ') }} F</p>
                    <p class="text-xs text-blue-200 mt-1">Recettes − Dépenses</p>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-4 lg:mt-0 lg:grid-cols-2 lg:min-w-80">
                    <div class="bg-blue-700/50 rounded-xl p-3">
                        <p class="text-xs text-blue-300">Recettes</p>
                        <p class="font-bold text-green-300 text-lg">{{ number_format($collected, 0, ',', ' ') }} F</p>
                    </div>
                    <div class="bg-blue-700/50 rounded-xl p-3">
                        <p class="text-xs text-blue-300">Dépenses</p>
                        <p class="font-bold text-red-300 text-lg">{{ number_format($totalExpenses, 0, ',', ' ') }} F</p>
                    </div>
                </div>
            </div>

            {{-- Desktop : 2 colonnes --}}
            <div class="lg:grid lg:grid-cols-5 lg:gap-6">

                {{-- Graphique + Dépenses (3/5) --}}
                <div class="lg:col-span-3 space-y-5">
                    {{-- Graphique 6 mois --}}
                    <div class="bg-white rounded-2xl border border-gray-100 p-5">
                        <p class="text-xs text-gray-400 uppercase tracking-wide mb-4">Recettes et dépenses · 6 derniers mois</p>
                        @php $maxVal = max($chartData->max('collected'), $chartData->max('expenses'), 1) @endphp
                        <div class="flex items-end gap-2 h-28">
                            @foreach ($chartData as $data)
                            <div class="flex-1 flex flex-col items-center gap-1">
                                <div class="w-full flex gap-0.5 items-end" style="height: 90px">
                                    <div class="flex-1 bg-blue-400 rounded-t" style="height: {{ max(3, round(($data['collected'] / $maxVal) * 90)) }}px"
                                         title="Recettes: {{ number_format($data['collected'], 0, ',', ' ') }} F"></div>
                                    <div class="flex-1 bg-red-300 rounded-t" style="height: {{ max(3, round(($data['expenses'] / $maxVal) * 90)) }}px"
                                         title="Dépenses: {{ number_format($data['expenses'], 0, ',', ' ') }} F"></div>
                                </div>
                                <span class="text-[9px] text-gray-400">{{ $data['label'] }}</span>
                            </div>
                            @endforeach
                        </div>
                        <div class="flex gap-4 mt-3 text-xs text-gray-500">
                            <span class="flex items-center gap-1"><span class="w-3 h-3 bg-blue-400 rounded inline-block"></span>Recettes</span>
                            <span class="flex items-center gap-1"><span class="w-3 h-3 bg-red-300 rounded inline-block"></span>Dépenses</span>
                        </div>
                    </div>

                    {{-- Dernières dépenses --}}
                    <div class="bg-white rounded-2xl border border-gray-100 p-5">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-sm font-semibold text-gray-900">Dernières dépenses</p>
                            @if(auth()->user()->isDirecteur())
                            <a href="{{ route('expenses.create') }}" wire:navigate class="text-xs text-blue-600 font-medium hover:underline">+ Ajouter</a>
                            @endif
                        </div>
                        <div class="divide-y divide-gray-50">
                            @forelse ($recentExpenses as $e)
                            <div class="flex items-center justify-between py-2.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex-shrink-0" style="background: {{ $e->category->color }}22">
                                        <div class="w-2 h-2 rounded-full mx-auto mt-3" style="background: {{ $e->category->color }}"></div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $e->label }}</p>
                                        <p class="text-xs text-gray-400">{{ $e->spent_at->locale('fr')->isoFormat('D MMM') }} · {{ $e->category->name }}</p>
                                    </div>
                                </div>
                                <p class="text-sm font-bold text-red-500 ml-4">-{{ number_format($e->amount, 0, ',', ' ') }} F</p>
                            </div>
                            @empty
                            <p class="text-sm text-gray-400 text-center py-4">Aucune dépense enregistrée</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Derniers paiements (2/5) --}}
                <div class="lg:col-span-2 mt-5 lg:mt-0">
                    <div class="bg-white rounded-2xl border border-gray-100 p-5 h-full">
                        <p class="text-sm font-semibold text-gray-900 mb-4">Derniers paiements</p>
                        <div class="divide-y divide-gray-50">
                            @forelse ($recentPayments as $p)
                            <div class="flex items-center justify-between py-2.5">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $p->enrollment->student->full_name }}</p>
                                    <p class="text-xs text-gray-400">{{ $p->label }}</p>
                                    <p class="text-xs text-gray-300">{{ $p->payment_method_label }}</p>
                                </div>
                                <div class="text-right ml-3">
                                    <p class="text-sm font-bold text-green-600">+{{ number_format($p->amount, 0, ',', ' ') }} F</p>
                                    <a href="{{ route('payments.receipt', $p) }}" target="_blank"
                                       class="text-xs text-blue-500 hover:underline">PDF</a>
                                </div>
                            </div>
                            @empty
                            <p class="text-sm text-gray-400 text-center py-4">Aucun paiement</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
