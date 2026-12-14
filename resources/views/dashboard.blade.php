@php
    $locale = app()->getLocale() === 'ar' ? 'ar' : 'en';
    $user = auth()->user();
    $cards = [];
    $applicationStatus ??= null;
    $hasOpenApplication ??= false;

    if ($user->can('viewAny', \App\Models\HelpApplication::class)) {
        $cards[] = [
            'title' => __('account_services.help.title'),
            'description' => __('account_services.dashboard.help'),
            'action' => __('account_services.dashboard.view_help'),
            'url' => route('help-applications.index'),
            'icon' => 'M6 3h8l4 4v14H6z M14 3v5h4 M9 12h6 M9 16h6',
            'status' => $applicationStatus
                ? __('account_services.application_status.'.$applicationStatus->value)
                : __('account_services.dashboard.no_open'),
        ];

        if (! $hasOpenApplication && $user->can('create', \App\Models\HelpApplication::class)) {
            $cards[0]['secondary'] = route('help-applications.create');
        }
    }

    if (config('donations.driver') === 'sandbox') {
        $cards[] = [
            'title' => __('account_services.dashboard.donations'),
            'description' => __('account_services.dashboard.donations_intro'),
            'action' => __('account_services.dashboard.view_donations'),
            'url' => route('donations.index', $locale),
            'icon' => 'M5 3h14v18l-3-2-4 2-4-2-3 2z M9 8h6 M9 12h6 M9 16h3',
        ];
    }

    $cards[] = [
        'title' => __('account_profile.title'),
        'description' => __('account_services.dashboard.account_intro'),
        'action' => __('account_services.dashboard.view_account'),
        'url' => route('profile.edit'),
        'icon' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
    ];

    $cards[] = [
        'title' => __('account_services.dashboard.campaigns'),
        'description' => __('account_services.dashboard.campaigns_intro'),
        'action' => __('account_services.dashboard.view_campaigns'),
        'url' => route('cases.index', $locale),
        'icon' => 'M12 20 4.6 12.6A4.5 4.5 0 0 1 11 6.2l1 1 1-1a4.5 4.5 0 0 1 6.4 6.4Z',
    ];
@endphp

<x-app-layout>
    <div class="profile-page personal-page">
        <header class="profile-heading personal-heading">
            <div>
                <h1>{{ __('account_services.dashboard.welcome', ['name' => "\u{2068}".$user->name."\u{2069}"]) }}</h1>
                <p>{{ __('account_services.dashboard.intro') }}</p>
            </div>
        </header>

        <div class="personal-services">
            @foreach ($cards as $card)
                <section class="profile-panel personal-panel personal-service">
                    <span class="personal-icon">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $card['icon'] }}"/></svg>
                    </span>
                    <h2>{{ $card['title'] }}</h2>
                    <p>{{ $card['description'] }}</p>
                    @isset ($card['status'])
                        <p class="personal-status">{{ $card['status'] }}</p>
                    @endisset
                    <div class="personal-actions">
                        <a class="profile-button profile-button-neutral" href="{{ $card['url'] }}">{{ $card['action'] }}</a>
                        @isset ($card['secondary'])
                            <a class="personal-link" href="{{ $card['secondary'] }}">{{ __('account_services.help.start') }}</a>
                        @endisset
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
