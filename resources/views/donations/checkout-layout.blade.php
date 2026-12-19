<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/donation-checkout.css') }}">
    <script src="{{ asset('js/donation-checkout.js') }}" defer></script>
</head>
<body>
    <header class="checkout-header">
        <nav class="checkout-nav" aria-label="{{ $locale === 'ar' ? 'التنقل' : 'Navigation' }}">
            <a class="identity" href="{{ route('home.localized', ['locale' => $locale]) }}">
                @include('homepage.footer-icon', ['symbol' => 'plant', 'handId' => 'checkout-hand'])
                {{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</a>
            <div class="checkout-links">
                <a href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? '←' : '→' }} &nbsp; {{ __('checkout.campaigns') }}</a>
                @auth
                    <a href="{{ route('donations.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'تبرعاتي' : 'My donations' }}</a>
                @endauth
                @hasSection('language-url')
                    <a href="@yield('language-url')" lang="{{ $locale === 'ar' ? 'en' : 'ar' }}">{{ $locale === 'ar' ? 'English' : 'العربية' }}</a>
                @endif
            </div>
        </nav>
    </header>
    <main class="checkout-main">
        @include('donations.steps', ['stage' => $result['status'] === 'succeeded' ? 4 : 3])
        @yield('content')
    </main>
</body>
</html>
