<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563eb">
    <link rel="manifest" href="/manifest.json">
    <title>CashEdu — Gestion financière pour écoles privées</title>
    <meta name="description" content="CashEdu simplifie la gestion des frais scolaires, paiements et salaires pour les écoles privées en Afrique. Simple, rapide, sécurisé.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">

{{-- ===== NAV ===== --}}
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-sm border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <span class="font-bold text-gray-900 text-lg">CashEdu</span>
        </div>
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
            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
            100 % conçu pour l'Afrique
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
            Gérez votre école<br>
            <span class="text-blue-600">sans paperasse.</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-8">
            CashEdu centralise frais scolaires, dépenses et salaires en un seul endroit.
            Accès depuis votre téléphone, sans installation, même hors ligne.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3.5 rounded-2xl text-base transition-colors shadow-lg shadow-blue-200">
                Démarrer gratuitement
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center gap-2 border border-gray-200 text-gray-700 font-semibold px-6 py-3.5 rounded-2xl text-base hover:bg-gray-50 transition-colors">
                Accéder à mon compte
            </a>
        </div>
        <p class="mt-4 text-xs text-gray-400">Aucune carte bancaire requise · 30 jours gratuits</p>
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
    </div>
</section>

{{-- ===== PRICING ===== --}}
<section class="py-20 px-4" id="tarifs">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Tarifs simples et transparents</h2>
            <p class="text-gray-500">Paiement mensuel, sans engagement. Annulez à tout moment.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 items-start">

            {{-- Gratuit --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6">
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Gratuit</p>
                <div class="flex items-end gap-1 mb-1">
                    <span class="text-4xl font-extrabold text-gray-900">0</span>
                    <span class="text-lg font-semibold text-gray-500 mb-1">FCFA</span>
                </div>
                <p class="text-xs text-gray-400 mb-6">Pour tester l'application</p>
                <ul class="space-y-3 mb-8">
                    @foreach (['1 classe', '20 élèves max', 'Encaissements illimités', 'Tableau de bord', 'Reçus PDF'] as $item)
                    <li class="flex items-center gap-2 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}"
                   class="block w-full text-center border border-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl hover:bg-gray-50 transition-colors text-sm">
                    Commencer gratuitement
                </a>
            </div>

            {{-- Pro (highlight) --}}
            <div class="bg-blue-600 rounded-2xl p-6 relative shadow-xl shadow-blue-200">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-orange-400 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wide">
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
                <a href="mailto:contact@cashedu.sn"
                   class="block w-full text-center border border-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl hover:bg-gray-50 transition-colors text-sm">
                    Nous contacter
                </a>
            </div>

        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            Paiements acceptés : Orange Money, Wave, Free Money, virement bancaire.
        </p>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-20 px-4 bg-blue-600">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-white mb-4">
            Prêt à transformer la gestion de votre école ?
        </h2>
        <p class="text-blue-100 mb-8">
            Rejoignez les directeurs qui gèrent leurs finances scolaires simplement avec CashEdu.
        </p>
        <a href="{{ route('register') }}"
           class="inline-flex items-center gap-2 bg-white text-blue-600 font-bold px-8 py-3.5 rounded-2xl text-base hover:bg-blue-50 transition-colors shadow-lg">
            Créer mon compte gratuitement
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer class="py-10 px-4 bg-gray-900 text-gray-400">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <span class="font-semibold text-white">CashEdu</span>
        </div>
        <nav class="flex flex-wrap justify-center gap-6 text-sm">
            <a href="#fonctionnalites" class="hover:text-white transition-colors">Fonctionnalités</a>
            <a href="#tarifs" class="hover:text-white transition-colors">Tarifs</a>
            <a href="mailto:contact@cashedu.sn" class="hover:text-white transition-colors">Contact</a>
            <a href="{{ route('login') }}" class="hover:text-white transition-colors">Connexion</a>
        </nav>
        <p class="text-xs text-gray-600">© {{ date('Y') }} CashEdu · Dakar, Sénégal</p>
    </div>
</footer>

</body>
</html>
