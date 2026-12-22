<div class="page-transition">

    {{-- Header --}}
    <div class="bg-blue-600 text-white px-5 pt-10 pb-16">
        <p class="text-sm text-blue-200">Bonjour,</p>
        <h1 class="text-2xl font-bold">{{ auth()->user()->name }}</h1>

        {{-- Encaissé du mois --}}
        <div class="mt-4 bg-blue-700/50 rounded-2xl p-4">
            <p class="text-xs text-blue-200 uppercase tracking-wide">Encaissé en {{ now()->locale('fr')->isoFormat('MMMM') }}</p>
            <p class="text-3xl font-bold mt-1">{{ number_format($collected, 0, ',', ' ') }} F</p>
            <div class="mt-2 bg-blue-900/40 rounded-full h-2">
                <div class="bg-white rounded-full h-2 transition-all" style="width: {{ $percent }}%"></div>
            </div>
            <p class="text-xs text-blue-200 mt-1">{{ $percent }}% des {{ number_format($expected, 0, ',', ' ') }} F attendus</p>
        </div>
    </div>

    {{-- Cartes résumé --}}
    <div class="px-4 -mt-8">
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-white rounded-2xl shadow p-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-orange-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.07 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Impayés</span>
                </div>
                <p class="text-xl font-bold text-orange-500">{{ number_format($lateAmount, 0, ',', ' ') }} F</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Dépenses</span>
                </div>
                <p class="text-xl font-bold text-red-500">{{ number_format($expenses, 0, ',', ' ') }} F</p>
            </div>
        </div>

        {{-- Actions rapides --}}
        <div class="mt-4 grid grid-cols-4 gap-2">
            @foreach ([
                ['label' => 'Encaisser', 'route' => 'payments.create', 'icon' => 'M12 4v16m8-8H4', 'color' => 'bg-blue-100 text-blue-600'],
                ['label' => 'Élève',     'route' => 'students.create', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'color' => 'bg-green-100 text-green-600'],
                ['label' => 'Dépense',   'route' => 'expenses.create', 'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z', 'color' => 'bg-orange-100 text-orange-600'],
                ['label' => 'Rapports',  'route' => 'finances.index',  'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color' => 'bg-purple-100 text-purple-600'],
            ] as $action)
            <a href="{{ route($action['route']) }}" wire:navigate
               class="flex flex-col items-center gap-1 p-2 {{ $action['color'] }} rounded-2xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $action['icon'] }}"/>
                </svg>
                <span class="text-[10px] font-medium">{{ $action['label'] }}</span>
            </a>
            @endforeach
        </div>

        {{-- À surveiller --}}
        <div class="mt-5 mb-4">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">À surveiller</h2>
            <div class="space-y-3">

                @if ($lateCount > 0)
                <a href="{{ route('students.index') }}" wire:navigate
                   class="flex items-center justify-between bg-orange-50 border border-orange-200 rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-orange-100 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $lateCount }} élèves en retard</p>
                            <p class="text-xs text-orange-500">{{ number_format($lateAmount, 0, ',', ' ') }} F</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @endif

                @if ($staffToPay > 0)
                <a href="{{ route('staff.index') }}" wire:navigate
                   class="flex items-center justify-between bg-yellow-50 border border-yellow-200 rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $staffToPay }} salaires à payer</p>
                            <p class="text-xs text-yellow-600">{{ number_format($staffRemaining, 0, ',', ' ') }} F</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @endif

                @if ($lateCount === 0 && $staffToPay === 0)
                <div class="text-center py-6 text-gray-400 text-sm">Aucun élément urgent</div>
                @endif

            </div>
        </div>
    </div>
</div>
