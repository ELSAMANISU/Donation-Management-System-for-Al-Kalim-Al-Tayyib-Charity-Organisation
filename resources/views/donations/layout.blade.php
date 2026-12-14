<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>{{ __('donation_history.title', [], $locale) }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/donation-history.css') }}">
</head>
<body class="donation-history">
    <header class="history-header">
        <nav class="history-nav history-container" aria-label="{{ __('donation_history.navigation', [], $locale) }}">
            <a class="history-brand" href="{{ route('home.localized', ['locale' => $locale]) }}">{{ __('donation_history.brand', [], $locale) }}</a>
            <div class="history-nav-links">
                <a href="{{ route('cases.index', ['locale' => $locale]) }}">{{ __('donation_history.campaigns', [], $locale) }}</a>
                <a class="history-nav-current" href="{{ route('donations.index', ['locale' => $locale]) }}" aria-current="page">{{ __('donation_history.title', [], $locale) }}</a>
                <a href="{{ route('donations.index', ['locale' => $locale === 'ar' ? 'en' : 'ar']) }}" lang="{{ $locale === 'ar' ? 'en' : 'ar' }}">{{ $locale === 'ar' ? 'English' : 'العربية' }}</a>
            </div>
        </nav>
    </header>
    <main class="history-container">
        @yield('content')
    </main>
</body>
</html>
