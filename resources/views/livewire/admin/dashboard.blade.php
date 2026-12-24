<div class="p-6 space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Vue d'ensemble</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ now()->format('l d F Y') }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label' => 'Écoles', 'value' => number_format($stats['schools']), 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => 'bg-blue-50 text-blue-600'],
            ['label' => 'Élèves', 'value' => number_format($stats['students']), 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z', 'color' => 'bg-green-50 text-green-600'],
            ['label' => 'Utilisateurs', 'value' => number_format($stats['users']), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'bg-purple-50 text-purple-600'],
            ['label' => 'Paiements collectés', 'value' => number_format($stats['total_fcfa']) . ' FCFA', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'bg-orange-50 text-orange-600'],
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
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">Toutes les écoles</h2>
            <span class="text-xs text-gray-400">{{ $schools->count() }} écoles inscrites</span>
        </div>

        @if($schools->isEmpty())
        <div class="px-6 py-12 text-center text-gray-400 text-sm">Aucune école inscrite pour l'instant.</div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">École</th>
                        <th class="px-6 py-3 text-left font-medium">Ville</th>
                        <th class="px-6 py-3 text-left font-medium">Directeur</th>
                        <th class="px-6 py-3 text-center font-medium">Élèves</th>
                        <th class="px-6 py-3 text-center font-medium">Paiements</th>
                        <th class="px-6 py-3 text-left font-medium">Plan</th>
                        <th class="px-6 py-3 text-left font-medium">Inscrit le</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($schools as $school)
                    @php $director = $school->users->firstWhere('role', 'directeur') ?? $school->users->first(); @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $school->name }}</div>
                            @if($school->phone)
                            <div class="text-xs text-gray-400">{{ $school->phone }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $school->city ?? '—' }}</td>
                        <td class="px-6 py-4">
                            @if($director)
                            <div class="text-gray-900">{{ $director->name }}</div>
                            <div class="text-xs text-gray-400">{{ $director->email }}</div>
                            @else
                            <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-medium text-gray-900">{{ $school->students_count }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-medium text-gray-900">{{ $school->payments_count }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                            $plan = $school->subscription_plan ?? 'gratuit';
                            $planColors = ['gratuit' => 'bg-gray-100 text-gray-600', 'pro' => 'bg-blue-100 text-blue-700', 'ecole_plus' => 'bg-purple-100 text-purple-700'];
                            @endphp
                            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $planColors[$plan] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($plan) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-400">
                            {{ $school->created_at->format('d/m/Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
