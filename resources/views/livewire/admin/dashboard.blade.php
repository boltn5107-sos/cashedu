<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Vue d'ensemble</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 text-sm text-green-700 font-medium">
        {{ session('success') }}
    </div>
    @endif

    {{-- Stats globales --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label' => 'Écoles actives',    'value' => number_format($stats['schools']),    'color' => 'bg-blue-50 text-blue-600',   'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ['label' => 'Élèves inscrits',   'value' => number_format($stats['students']),   'color' => 'bg-green-50 text-green-600', 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
            ['label' => 'Utilisateurs',      'value' => number_format($stats['users']),      'color' => 'bg-purple-50 text-purple-600','icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['label' => 'FCFA collectés',    'value' => number_format($stats['total_fcfa']) . ' F', 'color' => 'bg-orange-50 text-orange-600','icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
        ];
        @endphp
        @foreach ($cards as $card)
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4 shadow-sm">
            <div class="w-11 h-11 rounded-xl {{ $card['color'] }} flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
                <p class="text-xl font-bold text-gray-900">{{ $card['value'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Tableau écoles --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
            <h2 class="font-semibold text-gray-900 flex-shrink-0">Toutes les écoles</h2>
            <input wire:model.live.debounce.300ms="search" type="search"
                   class="w-full max-w-xs rounded-xl border-gray-200 bg-gray-50 py-2 px-3 text-sm border focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   placeholder="Rechercher une école…">
            <span class="text-xs text-gray-400 flex-shrink-0">{{ $schools->count() }} école(s)</span>
        </div>

        @if($schools->isEmpty())
        <div class="px-6 py-12 text-center text-gray-400 text-sm">Aucune école inscrite.</div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium">École</th>
                        <th class="px-4 py-3 text-left font-medium">Directeur</th>
                        <th class="px-4 py-3 text-center font-medium">Élèves</th>
                        <th class="px-4 py-3 text-right font-medium">Revenus</th>
                        <th class="px-4 py-3 text-left font-medium">Abonnement</th>
                        <th class="px-4 py-3 text-left font-medium">Expire le</th>
                        <th class="px-4 py-3 text-center font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($schools as $school)
                    @php
                        $director = $school->users->first();
                        $subColors = [
                            'active'    => 'bg-green-100 text-green-700',
                            'expiring'  => 'bg-orange-100 text-orange-700',
                            'expired'   => 'bg-red-100 text-red-600',
                            'unlimited' => 'bg-blue-100 text-blue-700',
                        ];
                        $planLabels = ['gratuit' => 'Gratuit', 'pro' => 'Pro', 'ecole_plus' => 'École+'];
                        $plan = $school->subscription_plan ?? 'gratuit';
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-900">{{ $school->name }}</div>
                            <div class="text-xs text-gray-400">{{ $school->city ?? '' }}{{ $school->city && $school->email ? ' · ' : '' }}{{ $school->email ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            @if($director)
                            <div class="text-gray-800 text-xs font-medium">{{ $director->name }}</div>
                            <div class="text-xs text-gray-400">{{ $director->email }}</div>
                            @else
                            <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center font-semibold text-gray-800">
                            {{ $school->students_count }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-800">
                            {{ number_format($school->payments_sum_amount ?? 0, 0, ',', ' ') }} F
                        </td>
                        <td class="px-4 py-3">
                            <select wire:change="setPlan({{ $school->id }}, $event.target.value)"
                                    class="text-xs rounded-lg border-gray-200 focus:ring-blue-500 py-1 px-2">
                                @foreach(['gratuit' => 'Gratuit', 'pro' => 'Pro', 'ecole_plus' => 'École+'] as $val => $lbl)
                                <option value="{{ $val }}" {{ $plan === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-4 py-3">
                            @if($school->subscription_expires_at)
                            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $subColors[$school->sub_status] }}">
                                {{ $school->subscription_expires_at->format('d/m/Y') }}
                            </span>
                            @else
                            <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="extendSubscription({{ $school->id }})"
                                        title="Prolonger d'un an"
                                        class="text-xs bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold px-2.5 py-1 rounded-lg transition-colors">
                                    +1 an
                                </button>
                                <button wire:click="deleteSchool({{ $school->id }})"
                                        wire:confirm="Supprimer l'école « {{ $school->name }} » et tous ses utilisateurs ?"
                                        title="Supprimer"
                                        class="text-xs text-red-400 hover:text-red-600 hover:bg-red-50 px-2 py-1 rounded-lg transition-colors">
                                    ✕
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
