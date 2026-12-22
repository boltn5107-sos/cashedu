<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#2563eb">
    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <title>CashEdu — {{ $title ?? 'Connexion' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
    <div class="mx-auto max-w-md min-h-screen flex flex-col justify-center px-6 py-10">

        {{-- Logo --}}
        <div class="flex flex-col items-center mb-8">
            <img src="/logo.svg" alt="CashEdu" class="w-16 h-16 rounded-2xl shadow-lg mb-3">
            <h1 class="text-2xl font-bold text-gray-900">CashEdu</h1>
            <p class="text-sm text-gray-500 mt-1">La gestion de votre école, simplement</p>
        </div>

        {{ $slot }}

    </div>
    @livewireScripts
</body>
</html>
