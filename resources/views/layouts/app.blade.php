<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="CashEdu">
    <link rel="manifest" href="/manifest.json">
    <title>CashEdu — {{ $title ?? 'Gestion scolaire' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 antialiased select-none">

    {{-- Wrapper max-width pour simuler mobile sur desktop --}}
    <div class="mx-auto max-w-md min-h-screen flex flex-col relative bg-white shadow-xl">

        {{-- Contenu principal --}}
        <main class="flex-1 overflow-y-auto pb-20 page-transition">
            {{ $slot }}
        </main>

        {{-- Navigation bas de page (5 onglets) --}}
        @auth
        <nav class="fixed bottom-0 inset-x-0 mx-auto max-w-md bg-white border-t border-gray-200 safe-bottom z-50">
            <div class="flex items-center justify-around h-16">

                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="text-[10px] font-medium">Accueil</span>
                </a>

                <a href="{{ route('students.index') }}"
                   class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('students.*') ? 'text-blue-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('students.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                    <span class="text-[10px] font-medium">Élèves</span>
                </a>

                {{-- Bouton central Encaisser --}}
                <a href="{{ route('payments.create') }}"
                   class="flex flex-col items-center -mt-5">
                    <div class="w-14 h-14 rounded-full bg-blue-600 shadow-lg flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-medium text-blue-600 mt-1">Encaisser</span>
                </a>

                <a href="{{ route('finances.index') }}"
                   class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('finances.*') ? 'text-blue-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('finances.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="text-[10px] font-medium">Finances</span>
                </a>

                <a href="{{ route('settings.index') }}"
                   class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('settings.*') || request()->routeIs('staff.*') ? 'text-blue-600' : 'text-gray-400' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('settings.*') || request()->routeIs('staff.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    </svg>
                    <span class="text-[10px] font-medium">Réglages</span>
                </a>

            </div>
        </nav>
        @endauth
    </div>

    @livewireScripts
</body>
</html>
