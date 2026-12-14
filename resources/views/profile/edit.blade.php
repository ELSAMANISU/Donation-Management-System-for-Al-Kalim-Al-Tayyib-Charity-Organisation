@php
    $initialSection = match (true) {
        $errors->userDeletion->isNotEmpty() => 'management',
        $errors->updatePassword->isNotEmpty(), session('status') === 'password-updated' => 'security',
        default => 'personal',
    };
    $sections = [
        'personal' => ['update-profile-information-form', 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
        'security' => ['update-password-form', 'M6 11h12v10H6z M8 11V7a4 4 0 0 1 8 0v4 M12 15v2'],
        'management' => ['delete-user-form', 'M4 7h16 M9 7V4h6v3 M6 7l1 13h10l1-13 M10 10v6 M14 10v6'],
    ];
    $initials = collect(preg_split('/\s+/u', $user->name, -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
@endphp

<x-app-layout>
    <div class="profile-page" x-data="{ section: @js($initialSection) }">
        <header class="profile-heading">
            <h1>{{ __('account_profile.title') }}</h1>
            <p>{{ __('account_profile.description') }}</p>
        </header>

        <div class="profile-grid">
            <aside class="profile-sidebar">
                <div class="profile-identity">
                    <span class="profile-avatar" aria-hidden="true">{{ $initials }}</span>
                    <div class="profile-person">
                        <strong><bdi>{{ $user->name }}</bdi></strong>
                        <span>{{ __('account_profile.personal_account') }}</span>
                    </div>
                </div>

                <nav class="profile-sections" aria-label="{{ __('account_profile.title') }}">
                    @foreach ($sections as $section => [$partial, $icon])
                        <button type="button"
                            aria-controls="profile-{{ $section }}" aria-pressed="{{ $initialSection === $section ? 'true' : 'false' }}"
                            x-bind:aria-pressed="section === @js($section) ? 'true' : 'false'"
                            x-on:click="section = @js($section)">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $icon }}" />
                            </svg>
                            {{ __('account_profile.'.$section) }}
                        </button>
                    @endforeach
                </nav>
            </aside>

            @foreach ($sections as $section => [$partial])
                <section id="profile-{{ $section }}" class="profile-panel" aria-labelledby="profile-{{ $section }}-heading"
                    x-show="section === @js($section)" @if ($section !== $initialSection) style="display: none;" @endif>
                    <header class="profile-panel-heading">
                        <h2 id="profile-{{ $section }}-heading">{{ __('account_profile.'.$section) }}</h2>
                        <p>{{ __('account_profile.'.$section.'_description') }}</p>
                    </header>

                    @include('profile.partials.'.$partial)
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
