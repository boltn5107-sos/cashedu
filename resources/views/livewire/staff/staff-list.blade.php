<div class="page-transition">

    {{-- Header --}}
    <div class="bg-white sticky top-0 z-10 border-b border-gray-100 px-4 pt-10 pb-3 lg:pt-6 lg:px-8">
        <div class="w-full">
            <div class="flex items-center justify-between mb-3">
                <h1 class="text-xl font-bold text-gray-900">Personnel</h1>
                <a href="{{ route('staff.create') }}" wire:navigate
                   class="flex items-center gap-1 bg-blue-600 text-white text-xs font-semibold px-3 py-2 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter
                </a>
            </div>
            <div class="lg:flex lg:items-center lg:gap-4">
                <input wire:model.live.debounce.300ms="search" type="search"
                       class="w-full lg:max-w-sm rounded-xl border-gray-200 bg-gray-100 py-2.5 px-4 text-sm border-0 focus:ring-2 focus:ring-blue-500 mb-3 lg:mb-0"
                       placeholder="Rechercher un membre…">
                <div class="flex gap-2">
                    @foreach ([''=>'Tous · '.$staffList->count(), 'Enseignant'=>'Enseignants', 'Admin.'=>'Admin.'] as $val => $lbl)
                    <button wire:click="$set('filter', '{{ $val }}')"
                            class="px-3 py-1.5 rounded-full text-xs font-medium transition-colors
                                   {{ $filter === $val ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $lbl }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 py-4 lg:px-8 lg:py-6">
        <div class="w-full space-y-5">

            {{-- Résumé masse salariale --}}
            <div class="bg-blue-600 rounded-2xl p-4 text-white lg:flex lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs text-blue-200">Masse salariale · {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
                    <p class="text-2xl font-bold mt-1">{{ number_format($totalSalary, 0, ',', ' ') }} F</p>
                </div>
                <div class="flex gap-6 mt-3 lg:mt-0 text-sm">
                    <div>
                        <p class="text-blue-300 text-xs">Payé</p>
                        <p class="font-bold text-green-300">{{ number_format($totalPaid, 0, ',', ' ') }} F</p>
                    </div>
                    <div>
                        <p class="text-blue-300 text-xs">Reste</p>
                        <p class="font-bold text-orange-300">{{ number_format($totalSalary - $totalPaid, 0, ',', ' ') }} F</p>
                    </div>
                    <div>
                        <p class="text-blue-300 text-xs">Membres</p>
                        <p class="font-bold text-white">{{ $staffList->count() }}</p>
                    </div>
                </div>
            </div>

            {{-- Mobile : cartes --}}
            <div class="space-y-2 lg:hidden">
                @forelse ($staffList as $member)
                <div class="flex items-center bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <a href="{{ route('staff.show', $member) }}" wire:navigate
                   class="flex flex-1 items-center justify-between p-4 active:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-sm">
                            {{ $member->initials }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">{{ $member->full_name }}</p>
                            <p class="text-xs text-gray-400">{{ $member->role }}{{ $member->subject ? ' · '.$member->subject : '' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-900 mb-1">{{ number_format($member->base_salary, 0, ',', ' ') }} F</p>
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full
                            {{ $member->month_status === 'paye' ? 'bg-green-100 text-green-700' : ($member->month_status === 'partiel' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600') }}">
                            {{ $member->month_status === 'paye' ? 'PAYÉ' : ($member->month_status === 'partiel' ? 'PARTIEL' : 'À PAYER') }}
                        </span>
                    </div>
                </a>
                <a href="{{ route('staff.edit', $member) }}" wire:navigate
                   class="px-3 border-l border-gray-100 text-gray-400 flex items-center self-stretch hover:text-blue-600 hover:bg-gray-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                </div>
                @empty
                <div class="text-center py-12 text-gray-400 text-sm">Aucun membre du personnel</div>
                @endforelse
            </div>

            {{-- Desktop : tableau --}}
            <div class="hidden lg:block bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <tr>
                            <th class="text-left px-5 py-3 font-medium">Membre</th>
                            <th class="text-left px-4 py-3 font-medium">Poste</th>
                            <th class="text-left px-4 py-3 font-medium">Téléphone</th>
                            <th class="text-right px-4 py-3 font-medium">Salaire de base</th>
                            <th class="text-center px-4 py-3 font-medium">Statut ce mois</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($staffList as $member)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center font-bold text-purple-700 text-xs flex-shrink-0">
                                        {{ $member->initials }}
                                    </div>
                                    <span class="font-semibold text-gray-900">{{ $member->full_name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $member->role }}
                                @if($member->subject)
                                <span class="text-xs text-gray-400">· {{ $member->subject }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-xs">{{ $member->phone ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">{{ number_format($member->base_salary, 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-xs font-bold px-2 py-1 rounded-full
                                    {{ $member->month_status === 'paye' ? 'bg-green-100 text-green-700' : ($member->month_status === 'partiel' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600') }}">
                                    {{ $member->month_status === 'paye' ? 'PAYÉ' : ($member->month_status === 'partiel' ? 'PARTIEL' : 'À PAYER') }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('staff.show', $member) }}" wire:navigate
                                       class="text-blue-600 hover:underline text-xs font-medium">Voir</a>
                                    <a href="{{ route('staff.edit', $member) }}" wire:navigate
                                       class="text-gray-400 hover:text-gray-600 text-xs font-medium">Modifier</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-12 text-gray-400">Aucun membre du personnel</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
