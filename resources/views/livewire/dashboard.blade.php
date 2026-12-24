<div class="page-transition">

    {{-- ===== HEADER ===== --}}
    <div class="bg-blue-600 text-white px-5 pt-10 pb-16 lg:pt-8 lg:pb-10">
        <div class="lg:flex lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-blue-200">Bonjour,</p>
                <h1 class="text-2xl font-bold">{{ auth()->user()->name }}</h1>
            </div>

            {{-- KPI principal visible desktop dans le header --}}
            <div class="hidden lg:block mt-0 bg-blue-700/50 rounded-2xl p-5 min-w-72">
                <p class="text-xs text-blue-200 uppercase tracking-wide">Encaissé en {{ now()->locale('fr')->isoFormat('MMMM') }}</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($collected, 0, ',', ' ') }} F</p>
                <div class="mt-2 bg-blue-900/40 rounded-full h-2">
                    <div class="bg-white rounded-full h-2 transition-all" style="width: {{ $percent }}%"></div>
                </div>
                <p class="text-xs text-blue-200 mt-1">{{ $percent }}% des {{ number_format($expected, 0, ',', ' ') }} F attendus</p>
            </div>
        </div>

        {{-- KPI mobile uniquement --}}
        <div class="mt-4 bg-blue-700/50 rounded-2xl p-4 lg:hidden">
            <p class="text-xs text-blue-200 uppercase tracking-wide">Encaissé en {{ now()->locale('fr')->isoFormat('MMMM') }}</p>
            <p class="text-3xl font-bold mt-1">{{ number_format($collected, 0, ',', ' ') }} F</p>
            <div class="mt-2 bg-blue-900/40 rounded-full h-2">
                <div class="bg-white rounded-full h-2 transition-all" style="width: {{ $percent }}%"></div>
            </div>
            <p class="text-xs text-blue-200 mt-1">{{ $percent }}% des {{ number_format($expected, 0, ',', ' ') }} F attendus</p>
        </div>
    </div>

    {{-- ===== CONTENU ===== --}}
    <div class="px-4 lg:px-8 w-full">

        {{-- Alerte configuration initiale --}}
        @if(!$hasClasses && auth()->user()->isDirecteur())
        <div class="-mt-4 mb-4 bg-orange-50 border border-orange-200 rounded-2xl p-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.07 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <p class="text-sm text-orange-800 font-medium">Aucune classe configurée — ajoutez vos niveaux pour commencer.</p>
            </div>
            <a href="{{ route('settings.index') }}" wire:navigate
               class="flex-shrink-0 bg-orange-500 text-white text-xs font-semibold px-3 py-2 rounded-xl">
                Configurer →
            </a>
        </div>
        @endif

        {{-- Cartes KPI --}}
        <div class="-mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4 lg:-mt-6">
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
                <p class="text-xs text-gray-400 mt-0.5">{{ $lateCount }} élèves</p>
            </div>

            <div class="bg-white rounded-2xl shadow p-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Dépenses mois</span>
                </div>
                <p class="text-xl font-bold text-red-500">{{ number_format($expenses, 0, ',', ' ') }} F</p>
            </div>

            <div class="bg-white rounded-2xl shadow p-4 hidden lg:block">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-green-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Total payé</span>
                </div>
                <p class="text-xl font-bold text-green-600">{{ number_format($totalPaid, 0, ',', ' ') }} F</p>
                <p class="text-xs text-gray-400 mt-0.5">sur {{ number_format($expected, 0, ',', ' ') }} F</p>
            </div>

            <div class="bg-white rounded-2xl shadow p-4 hidden lg:block">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-yellow-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Salaires restants</span>
                </div>
                <p class="text-xl font-bold text-yellow-600">{{ $staffToPay }}</p>
                <p class="text-xs text-gray-400 mt-0.5">à payer ce mois</p>
            </div>
        </div>

        {{-- Actions rapides --}}
        <div class="mt-5 grid grid-cols-4 gap-3 lg:grid-cols-4">
            @foreach ([
                ['label' => 'Encaisser', 'route' => 'payments.create', 'icon' => 'M12 4v16m8-8H4', 'color' => 'bg-blue-100 text-blue-600', 'ring' => 'ring-blue-200'],
                ['label' => 'Nouvel élève', 'route' => 'students.create', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'color' => 'bg-green-100 text-green-600', 'ring' => 'ring-green-200'],
                ['label' => 'Dépense', 'route' => 'expenses.create', 'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z', 'color' => 'bg-orange-100 text-orange-600', 'ring' => 'ring-orange-200'],
                ['label' => 'Finances', 'route' => 'finances.index', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color' => 'bg-purple-100 text-purple-600', 'ring' => 'ring-purple-200'],
            ] as $action)
            <a href="{{ route($action['route']) }}" wire:navigate
               class="flex flex-col items-center gap-1.5 p-3 {{ $action['color'] }} rounded-2xl ring-1 {{ $action['ring'] }} hover:opacity-80 transition-opacity">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $action['icon'] }}"/>
                </svg>
                <span class="text-[10px] lg:text-xs font-medium text-center">{{ $action['label'] }}</span>
            </a>
            @endforeach
        </div>

        {{-- Contenu desktop : 2 colonnes --}}
        <div class="mt-6 lg:grid lg:grid-cols-3 lg:gap-6 pb-4">

            {{-- Colonne gauche : Alertes --}}
            <div class="lg:col-span-2">
                <h2 class="text-sm font-semibold text-gray-700 mb-3">À surveiller</h2>
                <div class="space-y-3">
                    @if ($lateCount > 0)
                    <a href="{{ route('students.index') }}" wire:navigate
                       class="flex items-center justify-between bg-orange-50 border border-orange-200 rounded-2xl p-4 hover:bg-orange-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-orange-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $lateCount }} élèves en retard</p>
                                <p class="text-xs text-orange-500">{{ number_format($lateAmount, 0, ',', ' ') }} F impayés</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    @endif

                    @if ($staffToPay > 0)
                    <a href="{{ route('staff.index') }}" wire:navigate
                       class="flex items-center justify-between bg-yellow-50 border border-yellow-200 rounded-2xl p-4 hover:bg-yellow-100 transition-colors">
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
                    <div class="text-center py-8 text-gray-400 bg-white rounded-2xl border border-gray-100">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm">Tout est à jour</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Colonne droite : Synthèse financière (desktop seulement) --}}
            <div class="hidden lg:block">
                <h2 class="text-sm font-semibold text-gray-700 mb-3">Synthèse annuelle</h2>
                <div class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-500">Collecte annuelle</span>
                            <span class="font-semibold">{{ $percent }}%</span>
                        </div>
                        <div class="bg-gray-100 rounded-full h-2">
                            <div class="bg-blue-600 rounded-full h-2" style="width: {{ $percent }}%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400 mt-1">
                            <span>{{ number_format($totalPaid, 0, ',', ' ') }} F perçus</span>
                            <span>{{ number_format($remaining, 0, ',', ' ') }} F restants</span>
                        </div>
                    </div>
                    <div class="border-t pt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Prévu annuel</span>
                            <span class="font-semibold">{{ number_format($expected, 0, ',', ' ') }} F</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Encaissé ce mois</span>
                            <span class="font-semibold text-green-600">{{ number_format($collected, 0, ',', ' ') }} F</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Dépenses ce mois</span>
                            <span class="font-semibold text-red-500">{{ number_format($expenses, 0, ',', ' ') }} F</span>
                        </div>
                    </div>
                    <a href="{{ route('finances.index') }}" wire:navigate
                       class="block w-full text-center text-sm text-blue-600 font-medium pt-1 hover:underline">
                        Voir les finances →
                    </a>
                </div>
            </div>

        </div>

        {{-- Bloc "Recommander CashEdu" — directeur uniquement --}}
        @if(auth()->user()->isDirecteur())
        @php
            $appUrl     = config('app.url');
            $schoolName = auth()->user()->school?->name ?? 'mon école';
            $dirName    = auth()->user()->name;
            $waShareMsg = urlencode(
                "Bonjour ! Je suis {$dirName}, directeur de {$schoolName}.\n"
                . "Je gère mon école avec CashEdu — paiements, élèves, personnel, tout en un.\n"
                . "C'est gratuit pour commencer :\n"
                . "👉 {$appUrl}"
            );
        @endphp
        <div class="mt-5 pb-6">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-4 text-white">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm">Recommander CashEdu</p>
                        <p class="text-xs text-blue-200 mt-0.5">Aidez un confrère directeur à moderniser la gestion de son école.</p>
                        <div class="flex gap-2 mt-3">
                            <a href="https://wa.me/?text={{ $waShareMsg }}" target="_blank" rel="noopener"
                               class="flex items-center gap-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                WhatsApp
                            </a>
                            <button type="button"
                                    onclick="navigator.clipboard.writeText('{{ $appUrl }}').then(() => { this.textContent = 'Copié !'; this.classList.add('bg-white/30'); setTimeout(() => { this.textContent = 'Copier le lien'; this.classList.remove('bg-white/30'); }, 2000); })"
                                    class="text-xs font-semibold text-white/90 bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-lg transition-colors">
                                Copier le lien
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
