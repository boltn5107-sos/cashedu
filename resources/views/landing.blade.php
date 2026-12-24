<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563eb">
    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="manifest" href="/manifest.json">
    <title>CashEdu — Gestion financière pour écoles privées</title>
    <meta name="description" content="CashEdu simplifie la gestion des frais scolaires, paiements et salaires pour les écoles privées en Afrique. Simple, rapide, sécurisé.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">

{{-- ===== NAV ===== --}}
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-sm border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center">
            <img src="/logo-full.svg" alt="CashEdu" class="h-9">
        </div>
        <nav class="hidden sm:flex items-center gap-6 text-sm font-medium text-gray-600">
            <a href="#fonctionnalites" class="hover:text-gray-900 transition-colors">Fonctionnalités</a>
            <a href="#tarifs" class="hover:text-gray-900 transition-colors">Tarifs</a>
            <a href="#faq" class="hover:text-gray-900 transition-colors">FAQ</a>
        </nav>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 hidden sm:block">
                Connexion
            </a>
            <a href="{{ route('register') }}"
               class="text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl transition-colors">
                Essai gratuit
            </a>
        </div>
    </div>
</header>

{{-- ===== HERO ===== --}}
<section class="bg-gradient-to-b from-blue-50 to-white pt-16 pb-20 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full mb-6">
            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
            Conçu pour les écoles privées en Afrique
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
            Fini les cahiers de caisse.<br>
            <span class="text-blue-600">Gérez tout depuis votre téléphone.</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-8">
            CashEdu centralise frais scolaires, paiements, dépenses et salaires en un seul endroit.
            Reçus automatiques, suivi des retards, tableau de bord clair — sans formation ni technicien.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3.5 rounded-2xl text-base transition-colors shadow-lg shadow-blue-200">
                Démarrer gratuitement
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="https://wa.me/221774467596?text=Bonjour%2C%20je%20voudrais%20une%20d%C3%A9mo%20de%20CashEdu"
               target="_blank"
               class="inline-flex items-center justify-center gap-2 border border-gray-200 text-gray-700 font-semibold px-6 py-3.5 rounded-2xl text-base hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Voir une démo
            </a>
        </div>
        <div class="mt-6 flex flex-wrap justify-center gap-4 text-xs text-gray-400">
            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                30 jours gratuits
            </span>
            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Aucune carte bancaire
            </span>
            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Prêt en 5 minutes
            </span>
            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Fonctionne hors ligne
            </span>
        </div>
    </div>
</section>

{{-- ===== STATS BAR ===== --}}
<section class="py-10 px-4 bg-white border-y border-gray-100">
    <div class="max-w-4xl mx-auto grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
        @php
        $stats = [
            ['value' => '5 min', 'label' => 'Pour être opérationnel'],
            ['value' => '0 FCFA', 'label' => 'Pour commencer'],
            ['value' => '100%', 'label' => 'Données sécurisées'],
            ['value' => '24h/7j', 'label' => 'Support WhatsApp'],
        ];
        @endphp
        @foreach ($stats as $s)
        <div>
            <div class="text-2xl font-extrabold text-blue-600 mb-1">{{ $s['value'] }}</div>
            <div class="text-xs text-gray-500">{{ $s['label'] }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- ===== PAIN POINTS ===== --}}
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Vous reconnaissez-vous ?</h2>
            <p class="text-gray-500">Ces problèmes, nos clients les avaient avant CashEdu.</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            @php
            $pains = [
                ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'text' => 'Cahiers de caisse illisibles, erreurs de calcul, perte de reçus papier'],
                ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'text' => 'Parents qui appellent pour savoir combien ils doivent — vous cherchez dans vos cahiers'],
                ['icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Fin du mois : impossible de savoir combien d\'élèves ont payé, combien restent dus'],
                ['icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z', 'text' => 'Dossiers élèves éparpillés, historique des paiements introuvable'],
                ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Dépenses non suivies, budget dépassé sans s\'en rendre compte'],
                ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'text' => 'Salaires du personnel calculés à la main, risque d\'erreurs et de conflits'],
            ];
            @endphp
            @foreach ($pains as $p)
            <div class="flex items-start gap-3 bg-white border border-red-100 rounded-2xl p-4">
                <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $p['icon'] }}"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $p['text'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <p class="text-blue-600 font-semibold text-lg">CashEdu résout tout ça. En 5 minutes.</p>
        </div>
    </div>
</section>

{{-- ===== FEATURES ===== --}}
<section class="py-20 px-4" id="fonctionnalites">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Tout ce dont votre école a besoin</h2>
            <p class="text-gray-500">Conçu pour les directeurs et comptables d'écoles privées.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $features = [
                ['icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'blue', 'title' => 'Encaissement rapide', 'desc' => 'Enregistrez un paiement en 10 secondes. Reçu PDF automatique à imprimer ou partager par WhatsApp.'],
                ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'green', 'title' => 'Suivi des élèves', 'desc' => 'Dossier complet par élève : inscriptions, paiements, solde restant, historique. Vue retards en un clic.'],
                ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color' => 'purple', 'title' => 'Tableau de bord clair', 'desc' => 'Recettes du mois, dépenses, taux de recouvrement, retards — tout en un coup d\'œil à l\'ouverture.'],
                ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'orange', 'title' => 'Gestion du personnel', 'desc' => 'Fiches staff, suivi des salaires mensuel avec déductions et avances. Reçu de bulletin de paie.'],
                ['icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'color' => 'red', 'title' => 'Dépenses & catégories', 'desc' => 'Enregistrez toutes vos dépenses par catégorie. Vue mensuelle et annuelle pour piloter votre budget.'],
                ['icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z', 'color' => 'teal', 'title' => 'Application mobile (PWA)', 'desc' => 'Installez CashEdu sur votre téléphone comme une vraie app. Fonctionne hors ligne, zéro installation d\'app store.'],
            ];
            @endphp

            @foreach ($features as $f)
            @php
            $colors = [
                'blue'   => 'bg-blue-50 text-blue-600',
                'green'  => 'bg-green-50 text-green-600',
                'purple' => 'bg-purple-50 text-purple-600',
                'orange' => 'bg-orange-50 text-orange-600',
                'red'    => 'bg-red-50 text-red-600',
                'teal'   => 'bg-teal-50 text-teal-600',
            ];
            @endphp
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-10 h-10 rounded-xl {{ $colors[$f['color']] }} flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $f['title'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== HOW IT WORKS ===== --}}
<section class="py-20 px-4 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Prêt en 5 minutes</h2>
            <p class="text-gray-500">Pas de formation, pas de technicien. Juste vous et votre école.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-8">
            @php
            $steps = [
                ['n' => '1', 'title' => 'Créez votre école', 'desc' => 'Renseignez le nom de votre école, ajoutez vos classes et configurez les frais de scolarité.'],
                ['n' => '2', 'title' => 'Inscrivez vos élèves', 'desc' => 'Ajoutez vos élèves rapidement. CashEdu calcule automatiquement les frais et le solde de chacun.'],
                ['n' => '3', 'title' => 'Encaissez & pilotez', 'desc' => 'Enregistrez les paiements au guichet ou en déplacement. Votre tableau de bord se met à jour en temps réel.'],
            ];
            @endphp
            @foreach ($steps as $s)
            <div class="text-center">
                <div class="w-12 h-12 bg-blue-600 text-white text-xl font-bold rounded-full flex items-center justify-center mx-auto mb-4">
                    {{ $s['n'] }}
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $s['title'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $s['desc'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-12 text-center">
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3.5 rounded-2xl transition-colors shadow-lg shadow-blue-200">
                Je commence maintenant — c'est gratuit
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ===== TESTIMONIALS ===== --}}
{{-- Remplacer par de vrais témoignages dès que vous avez des clients --}}
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Ce que disent nos directeurs</h2>
            <p class="text-gray-500">Ils ont adopté CashEdu dans leur école.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-6">
            @php
            $testimonials = [
                [
                    'name'   => 'Amadou Diallo',
                    'school' => 'École Privée Les Étoiles, Dakar',
                    'avatar' => 'AD',
                    'color'  => 'bg-blue-100 text-blue-700',
                    'text'   => '"Avant, je passais 2 heures chaque soir à faire mes comptes. Avec CashEdu, mon tableau de bord est à jour en temps réel. Je recommande à tous les directeurs."',
                ],
                [
                    'name'   => 'Fatou Ndiaye',
                    'school' => 'Institut Privé Al Nour, Thiès',
                    'avatar' => 'FN',
                    'color'  => 'bg-green-100 text-green-700',
                    'text'   => '"Les parents reçoivent leur reçu directement sur WhatsApp. Plus de papier perdu, plus de litiges. Et le suivi des retardataires est devenu automatique."',
                ],
                [
                    'name'   => 'Ibrahima Sow',
                    'school' => 'Complexe Scolaire Savoir, Ziguinchor',
                    'avatar' => 'IS',
                    'color'  => 'bg-purple-100 text-purple-700',
                    'text'   => '"J\'avais peur que ce soit compliqué. En 10 minutes j\'avais créé mon école et ajouté mes premières classes. Très simple, même pour quelqu\'un qui n\'est pas technicien."',
                ],
            ];
            @endphp
            @foreach ($testimonials as $t)
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full {{ $t['color'] }} flex items-center justify-center font-bold text-sm flex-shrink-0">
                        {{ $t['avatar'] }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $t['name'] }}</p>
                        <p class="text-xs text-gray-400">{{ $t['school'] }}</p>
                    </div>
                </div>
                <div class="flex gap-0.5 mb-3">
                    @for ($i = 0; $i < 5; $i++)
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <p class="text-sm text-gray-600 leading-relaxed italic">{{ $t['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PRICING ===== --}}
<section class="py-20 px-4 bg-gray-50" id="tarifs">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Tarifs simples et transparents</h2>
            <p class="text-gray-500">Paiement mensuel, sans engagement. Annulez à tout moment.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 items-start">

            {{-- Gratuit --}}
            <div class="bg-white border-2 border-green-200 rounded-2xl p-6 relative">
                <div class="absolute -top-3 left-6 bg-green-500 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    30 jours offerts
                </div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Essai gratuit</p>
                <div class="flex items-end gap-1 mb-1">
                    <span class="text-4xl font-extrabold text-gray-900">0</span>
                    <span class="text-lg font-semibold text-gray-500 mb-1">FCFA</span>
                </div>
                <p class="text-xs text-gray-400 mb-6">Toutes les fonctionnalités Pro pendant 30 jours</p>
                <ul class="space-y-3 mb-8">
                    @foreach (['Classes & élèves illimités', 'Encaissements illimités', 'Suivi des salaires', 'Gestion des dépenses', 'Reçus PDF par WhatsApp', 'Installation PWA mobile'] as $item)
                    <li class="flex items-center gap-2 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}"
                   class="block w-full text-center bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm">
                    Commencer gratuitement
                </a>
            </div>

            {{-- Pro --}}
            <div class="bg-blue-600 rounded-2xl p-6 relative shadow-xl shadow-blue-200">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-orange-400 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wide whitespace-nowrap">
                    Le plus populaire
                </div>
                <p class="text-sm font-semibold text-blue-100 uppercase tracking-wide mb-1">Pro</p>
                <div class="flex items-end gap-1 mb-1">
                    <span class="text-4xl font-extrabold text-white">15 000</span>
                    <span class="text-lg font-semibold text-blue-200 mb-1">FCFA/mois</span>
                </div>
                <p class="text-xs text-blue-200 mb-6">Pour les écoles jusqu'à 500 élèves</p>
                <ul class="space-y-3 mb-8">
                    @foreach (['Classes & élèves illimités', 'Suivi des salaires', 'Gestion des dépenses', 'Export PDF', 'Support WhatsApp', 'Installation PWA'] as $item)
                    <li class="flex items-center gap-2 text-sm text-white">
                        <svg class="w-4 h-4 text-blue-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}"
                   class="block w-full text-center bg-white text-blue-600 font-semibold py-2.5 rounded-xl hover:bg-blue-50 transition-colors text-sm">
                    Démarrer l'essai gratuit
                </a>
            </div>

            {{-- École+ --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6">
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">École+</p>
                <div class="flex items-end gap-1 mb-1">
                    <span class="text-4xl font-extrabold text-gray-900">30 000</span>
                    <span class="text-lg font-semibold text-gray-500 mb-1">FCFA/mois</span>
                </div>
                <p class="text-xs text-gray-400 mb-6">Groupes scolaires & grandes structures</p>
                <ul class="space-y-3 mb-8">
                    @foreach (['Tout du plan Pro', 'Multi-établissements', 'Rapports avancés', 'Accès multi-utilisateurs', 'Formation en ligne', 'Support prioritaire 7j/7'] as $item)
                    <li class="flex items-center gap-2 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
                <a href="https://wa.me/221774467596?text=Bonjour%2C%20je%20suis%20int%C3%A9ress%C3%A9%20par%20le%20plan%20%C3%89cole%2B"
                   target="_blank"
                   class="block w-full text-center border border-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl hover:bg-gray-50 transition-colors text-sm">
                    Nous contacter
                </a>
            </div>

        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            Paiements acceptés : Orange Money · Wave · Free Money · Virement bancaire
        </p>
    </div>
</section>

{{-- ===== FAQ ===== --}}
<section class="py-20 px-4" id="faq">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Questions fréquentes</h2>
            <p class="text-gray-500">Tout ce que vous voulez savoir avant de démarrer.</p>
        </div>
        <div class="space-y-4" id="faq-list">
            @php
            $faqs = [
                ['q' => 'Est-ce que CashEdu fonctionne sans connexion internet ?', 'a' => 'Oui. CashEdu est une application PWA qui fonctionne en mode hors-ligne. Vous pouvez enregistrer des paiements et consulter les dossiers élèves même sans internet. Les données se synchronisent automatiquement dès que vous êtes reconnecté.'],
                ['q' => 'Mes données sont-elles sécurisées ?', 'a' => 'Absolument. Toutes vos données sont chiffrées et sauvegardées en sécurité. Chaque école a son propre espace isolé — aucune école ne peut voir les données d\'une autre. Nous appliquons les meilleures pratiques de sécurité.'],
                ['q' => 'Que se passe-t-il à la fin des 30 jours gratuits ?', 'a' => 'Vous recevez un rappel avant la fin de la période. Si vous choisissez de continuer, vous pouvez payer via Orange Money, Wave ou Free Money. Si vous ne souhaitez pas continuer, vos données restent accessibles en lecture seule pendant 30 jours supplémentaires.'],
                ['q' => 'Combien d\'utilisateurs peuvent accéder à l\'application ?', 'a' => 'Le directeur peut créer des comptes pour son équipe (caissier, comptable) et leur assigner des rôles avec des permissions adaptées. Le caissier encaisse et gère les élèves, le comptable consulte les rapports.'],
                ['q' => 'Puis-je importer mes données existantes ?', 'a' => 'Pour l\'instant, l\'import se fait manuellement. Notre équipe peut vous aider à saisir vos données si vous avez un grand nombre d\'élèves. Contactez-nous sur WhatsApp pour en discuter.'],
                ['q' => 'Comment payer l\'abonnement ?', 'a' => 'Nous acceptons Orange Money, Wave et Free Money. Vous recevez un lien de paiement mobile chaque mois. Pas de carte bancaire, pas de prélèvement automatique.'],
            ];
            @endphp
            @foreach ($faqs as $i => $faq)
            <div class="border border-gray-200 rounded-2xl overflow-hidden faq-item">
                <button onclick="toggleFaq(this)"
                        class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-900 text-sm pr-4">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform duration-200 faq-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-answer hidden px-5 pb-5">
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <script>
        function toggleFaq(btn) {
            const item = btn.closest('.faq-item');
            const answer = item.querySelector('.faq-answer');
            const icon = item.querySelector('.faq-icon');
            const isOpen = !answer.classList.contains('hidden');
            document.querySelectorAll('.faq-answer').forEach(a => a.classList.add('hidden'));
            document.querySelectorAll('.faq-icon').forEach(i => i.style.transform = '');
            if (!isOpen) {
                answer.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            }
        }
        </script>
    </div>
</section>

{{-- ===== CTA FINAL ===== --}}
<section class="py-20 px-4 bg-blue-600">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-white mb-4">
            Prêt à transformer la gestion de votre école ?
        </h2>
        <p class="text-blue-100 mb-8">
            Rejoignez les directeurs qui gèrent leurs finances scolaires simplement avec CashEdu.
            30 jours gratuits, sans carte bancaire.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center gap-2 bg-white text-blue-600 font-bold px-8 py-3.5 rounded-2xl text-base hover:bg-blue-50 transition-colors shadow-lg">
                Créer mon compte gratuitement
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="https://wa.me/221774467596?text=Bonjour%2C%20j%27aimerais%20une%20d%C3%A9mo%20de%20CashEdu"
               target="_blank"
               class="inline-flex items-center justify-center gap-2 border-2 border-white/30 text-white font-semibold px-8 py-3.5 rounded-2xl text-base hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Demander une démo
            </a>
        </div>
    </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer class="py-10 px-4 bg-gray-900 text-gray-400">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
        <img src="/logo-full.svg" alt="CashEdu" class="h-8 brightness-0 invert opacity-80">
        <nav class="flex flex-wrap justify-center gap-6 text-sm">
            <a href="#fonctionnalites" class="hover:text-white transition-colors">Fonctionnalités</a>
            <a href="#tarifs" class="hover:text-white transition-colors">Tarifs</a>
            <a href="#faq" class="hover:text-white transition-colors">FAQ</a>
            <a href="mailto:bayeserigneseck93@gmail.com" class="hover:text-white transition-colors">Contact</a>
            <a href="{{ route('login') }}" class="hover:text-white transition-colors">Connexion</a>
        </nav>
        <p class="text-xs text-gray-600">© {{ date('Y') }} CashEdu · Dakar, Sénégal</p>
    </div>
</footer>

{{-- ===== BOUTON WHATSAPP FLOTTANT ===== --}}
{{-- Remplacer 221774467596 par ton vrai numéro WhatsApp --}}
<a href="https://wa.me/221774467596?text=Bonjour%2C%20je%20suis%20int%C3%A9ress%C3%A9%20par%20CashEdu"
   target="_blank"
   class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-lg shadow-green-200 flex items-center justify-center transition-transform hover:scale-110"
   title="Contactez-nous sur WhatsApp">
    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
</a>

</body>
</html>
