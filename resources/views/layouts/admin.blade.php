@props([
    'title' => config('app.name', 'Laravel'),
    'breadcrumbs' => [],
])


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Flux -->
    @fluxAppearance

    <!-- Styles -->
    @livewireStyles
</head>

<body class="font-sans antialiased min-h-screen bg-white dark:bg-zinc-800">

    @include('layouts.includes.admin.sidebar')

    <flux:main>
        @include('layouts.includes.admin.breadcrumbs')

        @isset($action)
            <div class="ml-auto mb-4">
                {{ $action }}
            </div>
        @endisset


        {{ $slot }}
    </flux:main>
    
    

    @stack('modals')

    <!-- Flux -->
    @fluxScripts

    @livewireScripts
</body>

</html>