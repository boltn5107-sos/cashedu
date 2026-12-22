<div class="page-transition">

    <div class="bg-white px-4 pt-10 pb-4 border-b border-gray-100 sticky top-0 z-10 lg:pt-6 lg:px-8">
        <div class="lg:max-w-2xl lg:mx-auto flex items-center gap-3">
            <a href="{{ route('finances.index') }}" wire:navigate class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-semibold text-gray-900">Nouvelle dépense</h1>
        </div>
    </div>

    <form wire:submit="save" class="px-4 py-5 space-y-4 lg:px-8 lg:py-8">
        <div class="lg:max-w-2xl lg:mx-auto space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Montant (FCFA) *</label>
                <input wire:model="amount" type="number" min="0"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4 text-xl font-bold"
                       placeholder="0">
                @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-2">
                    @foreach ($categories as $cat)
                    <button type="button" wire:click="$set('category_id', '{{ $cat->id }}')"
                            class="py-2.5 px-3 rounded-xl text-sm text-left border transition-colors
                                   {{ $category_id == $cat->id ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-200 hover:border-blue-300' }}">
                        {{ $cat->name }}
                    </button>
                    @endforeach
                </div>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Libellé *</label>
                    <input wire:model="label" type="text"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                           placeholder="Fournitures de bureau">
                    @error('label') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input wire:model="spent_at" type="date"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (facultatif)</label>
                <textarea wire:model="notes" rows="2"
                          class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                          placeholder="Détails supplémentaires…"></textarea>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-2xl transition-colors"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>Enregistrer la dépense</span>
                <span wire:loading>Enregistrement…</span>
            </button>

        </div>
    </form>
</div>
