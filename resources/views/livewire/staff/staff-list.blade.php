<div class="page-transition">

    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10">
        <div class="flex items-center justify-between mb-3">
            <h1 class="text-xl font-bold text-gray-900">Personnel</h1>
            <span class="text-xs text-gray-400">{{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</span>
        </div>
        <input wire:model.live.debounce.300ms="search" type="search"
               class="w-full rounded-xl border-gray-200 bg-gray-100 py-2.5 px-4 text-sm border-0 focus:ring-2 focus:ring-blue-500"
               placeholder="Rechercher un membre…">
        <div class="flex gap-2 mt-3">
            @foreach ([''=>'Tous · '.$staffList->count(), 'Enseignant'=>'Enseignants', 'Admin.'=>'Admin.'] as $val => $lbl)
            <button wire:click="$set('filter', '{{ $val }}')"
                    class="px-3 py-1.5 rounded-full text-xs font-medium transition-colors
                           {{ $filter === $val ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">
                {{ $lbl }}
            </button>
            @endforeach
        </div>
    </div>

    <div class="px-4 py-4 space-y-4">

        {{-- Résumé masse salariale --}}
        <div class="bg-blue-600 rounded-2xl p-4 text-white">
            <p class="text-xs text-blue-200">Masse salariale · {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            <p class="text-2xl font-bold mt-1">{{ number_format($totalSalary, 0, ',', ' ') }} F</p>
            <div class="flex gap-4 mt-2 text-xs">
                <span class="text-green-300">Payé : {{ number_format($totalPaid, 0, ',', ' ') }} F</span>
                <span class="text-orange-300">Reste : {{ number_format($totalSalary - $totalPaid, 0, ',', ' ') }} F</span>
            </div>
        </div>

        {{-- Liste --}}
        <div class="space-y-2">
            @forelse ($staffList as $member)
            <a href="{{ route('staff.show', $member) }}" wire:navigate
               class="flex items-center justify-between bg-white rounded-2xl p-4 border border-gray-100 shadow-sm active:bg-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-sm">
                        {{ $member->initials }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $member->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $member->role }}{{ $member->subject ? ' · '.$member->subject : '' }}</p>
                    </div>
                </div>
                <span class="text-xs font-bold px-2 py-1 rounded-full
                    {{ $member->month_status === 'paye' ? 'bg-green-100 text-green-700' : ($member->month_status === 'partiel' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600') }}">
                    {{ $member->month_status === 'paye' ? 'PAYÉ' : ($member->month_status === 'partiel' ? 'PARTIEL' : 'À PAYER') }}
                </span>
            </a>
            @empty
            <div class="text-center py-12 text-gray-400 text-sm">Aucun membre du personnel</div>
            @endforelse
        </div>
    </div>
</div>
