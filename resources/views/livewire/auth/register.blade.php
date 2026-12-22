<div class="space-y-4">

    {{-- Toggle Créer / Rejoindre --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-1.5 flex gap-1">
        <button type="button"
                wire:click="$set('joiningSchool', false)"
                class="flex-1 py-2.5 rounded-xl text-sm font-semibold transition-colors
                       {{ !$joiningSchool ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
            Créer une école
        </button>
        <button type="button"
                wire:click="$set('joiningSchool', true)"
                class="flex-1 py-2.5 rounded-xl text-sm font-semibold transition-colors
                       {{ $joiningSchool ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
            Rejoindre une école
        </button>
    </div>

    <form wire:submit="register" class="space-y-4">

        {{-- Infos école — uniquement si on crée une école --}}
        @if(!$joiningSchool)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-800">Votre établissement</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'école *</label>
                <input wire:model="school_name" type="text"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="École Les Bambous">
                @error('school_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ville *</label>
                <input wire:model="school_city" type="text"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="Dakar">
                @error('school_city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone de l'école</label>
                <input wire:model="school_phone" type="tel"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="+221 33 000 00 00">
            </div>
        </div>
        @endif

        {{-- Compte utilisateur --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-800">
                {{ $joiningSchool ? 'Votre compte' : 'Votre compte directeur' }}
            </h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                <input wire:model="name" type="text"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="Cheikh Mbaye">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail *</label>
                <input wire:model="email" type="email"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="directeur@ecole.sn">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe *</label>
                <input wire:model="password" type="password"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4"
                       placeholder="6 caractères minimum">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Code d'invitation — uniquement si on rejoint une école --}}
        @if($joiningSchool)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-800">Code d'invitation</h2>
            <p class="text-xs text-gray-400">Demandez ce code au directeur de votre école.</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Code *</label>
                <input wire:model="invite_code" type="text"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 py-3 px-4 tracking-widest uppercase"
                       placeholder="XXXXXXXX"
                       autocomplete="off"
                       maxlength="12">
                @error('invite_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        @endif

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-colors"
                wire:loading.attr="disabled">
            <span wire:loading.remove>
                {{ $joiningSchool ? 'Rejoindre l\'école' : 'Créer mon école' }}
            </span>
            <span wire:loading>
                {{ $joiningSchool ? 'Vérification…' : 'Création en cours…' }}
            </span>
        </button>

    </form>

    <p class="text-center text-sm text-gray-500">
        Déjà un compte ?
        <a href="{{ route('login') }}" wire:navigate class="text-blue-600 font-medium">Se connecter</a>
    </p>
</div>
