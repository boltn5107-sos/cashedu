<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="CashEdu">
    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="manifest" href="/manifest.json">
    <title>CashEdu — {{ $title ?? 'Gestion scolaire' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

@auth
{{-- ===== SIDEBAR DESKTOP ===== --}}
<aside class="hidden lg:flex lg:flex-col lg:fixed lg:inset-y-0 lg:w-64 bg-white border-r border-gray-200 z-30">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100 rtl:flex-row-reverse">
        <img src="/logo.svg" alt="CashEdu" class="w-9 h-9 rounded-xl flex-shrink-0">
        <div>
            <span class="font-bold text-gray-900 text-lg">CashEdu</span>
            <p class="text-xs text-gray-400 truncate max-w-[140px]">{{ auth()->user()->school?->name }}</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        @php
            $authUser  = auth()->user();
            $canWrite  = $authUser->canEncaissement();
            $isDir     = $authUser->isDirecteur();

            $navItems = array_filter([
                ['route' => 'dashboard',      'label' => __('nav.home'),     'match' => 'dashboard',   'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'students.index', 'label' => __('nav.students'), 'match' => 'students.*',  'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
                $canWrite ? ['route' => 'payments.create','label' => __('nav.collect'),  'match' => 'payments.*',  'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'] : null,
                $canWrite ? ['route' => 'finances.index', 'label' => __('nav.finances'), 'match' => 'finances.*',  'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'] : null,
                $isDir    ? ['route' => 'staff.index',    'label' => __('nav.staff'),    'match' => 'staff.*',     'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'] : null,
                $isDir    ? ['route' => 'settings.index', 'label' => __('nav.settings'), 'match' => 'settings.*',  'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z'] : null,
            ]);
        @endphp

        @foreach ($navItems as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        <a href="{{ route($item['route']) }}" wire:navigate
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors rtl:flex-row-reverse
                  {{ $active ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="{{ $active ? 'currentColor' : 'none' }}"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
            </svg>
            {{ $item['label'] }}
            @if($item['route'] === 'payments.create')
            <span class="ml-auto rtl:mr-auto rtl:ml-0 bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">+</span>
            @endif
        </a>
        @endforeach
    </nav>

    {{-- Lien Admin (uniquement pour le super admin) --}}
    @if(auth()->user()->email === env('ADMIN_EMAIL'))
    <div class="px-3 pb-2">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-orange-600 bg-orange-50 hover:bg-orange-100 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Administration
        </a>
    </div>
    @endif

    {{-- Language switcher --}}
    <div class="border-t border-gray-100 px-4 py-2 flex items-center gap-1">
        <span class="text-xs text-gray-400 mr-2 rtl:ml-2 rtl:mr-0">{{ __('lang.switch') }}:</span>
        @foreach ([['fr','FR'],['ar','عر'],['wo','WO']] as [$code, $label])
        <form method="POST" action="{{ route('locale.set') }}">
            @csrf
            <input type="hidden" name="locale" value="{{ $code }}">
            <button type="submit"
                class="text-xs px-2 py-1 rounded-lg font-medium transition-colors
                       {{ app()->getLocale() === $code ? 'bg-blue-100 text-blue-700' : 'text-gray-400 hover:bg-gray-100' }}">
                {{ $label }}
            </button>
        </form>
        @endforeach
    </div>

    {{-- User footer --}}
    <div class="border-t border-gray-100 px-4 py-4">
        <div class="flex items-center justify-between rtl:flex-row-reverse">
            <div class="flex items-center gap-2 min-w-0 rtl:flex-row-reverse">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-bold flex-shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Déconnexion" class="text-gray-400 hover:text-red-500 transition-colors ml-2 rtl:mr-2 rtl:ml-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
@endauth

{{-- ===== MAIN WRAPPER ===== --}}
<div class="lg:pl-64 rtl:lg:pl-0 rtl:lg:pr-64 min-h-screen flex flex-col">

    {{-- Contenu principal --}}
    <main class="flex-1 pb-20 lg:pb-0">
        {{ $slot }}
    </main>

    {{-- ===== BOTTOM NAV MOBILE ===== --}}
    @auth
    @php $navUser = auth()->user(); @endphp
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 safe-bottom z-50">
        <div class="flex items-center justify-around h-16">

            <a href="{{ route('dashboard') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}">
                <svg class="w-6 h-6" fill="{{ request()->routeIs('dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-[10px] font-medium">{{ __('nav.home') }}</span>
            </a>

            <a href="{{ route('students.index') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('students.*') ? 'text-blue-600' : 'text-gray-400' }}">
                <svg class="w-6 h-6" fill="{{ request()->routeIs('students.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
                <span class="text-[10px] font-medium">{{ __('nav.students') }}</span>
            </a>

            {{-- Bouton central Encaisser — masqué pour lecture --}}
            @if($navUser->canEncaissement())
            <a href="{{ route('payments.create') }}" wire:navigate class="flex flex-col items-center -mt-5">
                <div class="w-14 h-14 rounded-full bg-blue-600 shadow-lg flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <span class="text-[10px] font-medium text-blue-600 mt-1">{{ __('nav.collect') }}</span>
            </a>
            @else
            <div class="px-3 py-2"></div>
            @endif

            {{-- Finances — masquée pour lecture --}}
            @if($navUser->canEncaissement())
            <a href="{{ route('finances.index') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('finances.*') || request()->routeIs('expenses.*') ? 'text-blue-600' : 'text-gray-400' }}">
                <svg class="w-6 h-6" fill="{{ request()->routeIs('finances.*') || request()->routeIs('expenses.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span class="text-[10px] font-medium">{{ __('nav.finances') }}</span>
            </a>
            @endif

            {{-- Paramètres — directeur uniquement --}}
            @if($navUser->isDirecteur())
            <a href="{{ route('settings.index') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-2 {{ request()->routeIs('settings.*') || request()->routeIs('staff.*') ? 'text-blue-600' : 'text-gray-400' }}">
                <svg class="w-6 h-6" fill="{{ request()->routeIs('settings.*') || request()->routeIs('staff.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="text-[10px] font-medium">{{ __('nav.settings') }}</span>
            </a>
            @endif

        </div>
    </nav>
    @endauth
</div>

{{-- PWA Install Banner --}}
<div id="pwa-install-banner"
     class="hidden fixed bottom-20 lg:bottom-6 left-4 right-4 lg:left-auto lg:right-6 lg:w-80 z-50
            bg-white rounded-2xl shadow-xl border border-gray-100 p-4 flex items-center gap-3">
    <img src="/logo.svg" alt="CashEdu" class="w-10 h-10 rounded-xl flex-shrink-0">
    <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-gray-900">Installer CashEdu</p>
        <p class="text-xs text-gray-400">Accès rapide depuis votre écran d'accueil</p>
    </div>
    <div class="flex gap-2 flex-shrink-0">
        <button onclick="installPWA()"
            class="text-xs font-bold text-white bg-blue-600 px-3 py-1.5 rounded-lg">
            Installer
        </button>
        <button onclick="dismissInstall()"
            class="text-xs font-medium text-gray-400 hover:text-gray-600 p-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

@livewireScripts
</body>
</html>
