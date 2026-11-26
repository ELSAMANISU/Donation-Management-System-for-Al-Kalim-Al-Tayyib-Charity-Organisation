@php
    $adminShell = request()->routeIs('admin.*') && auth()->user()?->can('viewAny', \App\Models\User::class);
    $adminLocale = app()->getLocale() === 'ar' ? 'ar' : 'en';
@endphp
<!DOCTYPE html>
@if ($adminShell)
<html lang="{{ $adminLocale }}" dir="{{ $adminLocale === 'ar' ? 'rtl' : 'ltr' }}">
@else
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@endif
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @if ($adminShell)
            <link rel="stylesheet" href="{{ asset('css/admin-shell.css') }}">
            <script src="{{ asset('js/admin-shell.js') }}" defer></script>
        @endif
    </head>
    <body class="font-sans antialiased">
        @if ($adminShell)
            @include('layouts.admin-shell')
        @else
        <div class="min-h-screen bg-gray-100">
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
