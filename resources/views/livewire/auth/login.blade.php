<div>
    <form wire:submit="login" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">

        @if (session('status'))
            <div class="bg-green-50 text-green-700 rounded-xl p-3 text-sm">{{ session('status') }}</div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone ou e-mail</label>
            <input wire:model="email" type="email" autocomplete="email"
                   class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                   placeholder="directeur@ecole.sn">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <input wire:model="password" type="password" autocomplete="current-password"
                   class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 py-3 px-4"
                   placeholder="••••••••">
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-colors"
                wire:loading.attr="disabled">
            <span wire:loading.remove>Se connecter</span>
            <span wire:loading>Connexion…</span>
        </button>
    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        Première utilisation ?
        <a href="{{ route('register') }}" wire:navigate class="text-blue-600 font-medium">Créer votre compte</a>
    </p>
</div>
