@php
    $adminShell = request()->routeIs('admin.*') && auth()->user()?->can('viewAny', \App\Models\User::class);
    $adminLocale = app()->getLocale() === 'ar' ? 'ar' : 'en';
    $profilePage = request()->routeIs('profile.edit');
    $personalPage = request()->routeIs('dashboard', 'help-applications.index');
    $accountShell = $profilePage || $personalPage;
    $pageTitle = match (true) {
        $profilePage => __('account_profile.title'),
        request()->routeIs('dashboard') => __('account_profile.dashboard'),
        request()->routeIs('help-applications.index') => __('account_services.help.title'),
        default => null,
    };
@endphp
<!DOCTYPE html>
@if ($adminShell || $accountShell)
<html lang="{{ $adminLocale }}" dir="{{ $adminLocale === 'ar' ? 'rtl' : 'ltr' }}">
@else
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@endif
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $pageTitle ? $pageTitle.' · '.__('account_profile.brand') : config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @if ($accountShell)
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap">
            <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
        @endif
        @if ($personalPage)
            <link rel="stylesheet" href="{{ asset('css/account-services.css') }}">
        @endif
        @if ($adminShell)
            <link rel="stylesheet" href="{{ asset('css/admin-shell.css') }}">
            <script src="{{ asset('js/admin-shell.js') }}" defer></script>
        @endif
    </head>
    <body class="font-sans antialiased">
        @if ($adminShell)
            @include('layouts.admin-shell')
        @else
        <div @class(['min-h-screen', 'profile-shell' => $accountShell, 'bg-gray-100' => ! $accountShell])>
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        @endif
    </body>
</html>
