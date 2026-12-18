@php
    $help = \App\Models\HelpApplication::class;
    $user = \App\Models\User::class;
    $groups = [
        'overview' => ['overview', [
            ['overview', 'admin.dashboard', 'viewAny', $user, ['admin.dashboard']],
        ]],
        'applications' => ['applications', [
            ['pending', 'admin.help-applications.index', 'reviewPendingAny', $help, ['admin.help-applications.index', 'admin.help-applications.show', 'admin.help-applications.start-review']],
            ['review', 'admin.help-applications.in-review.index', 'reviewInProgressAny', $help, ['admin.help-applications.in-review.*']],
            ['decided', 'admin.help-applications.decided.index', 'viewDecidedAny', $help, ['admin.help-applications.decided.*', 'admin.coordination.*', 'admin.aid-delivery.*']],
        ]],
        'fundraising' => ['campaigns', [
            ['campaigns', 'admin.campaigns.index', 'viewAny', \App\Models\Campaign::class, ['admin.campaigns.*']],
            ['categories', 'admin.categories.index', 'viewAny', \App\Models\Category::class, ['admin.categories.*']],
        ]],
        'accounts' => ['users', [
            ['users', 'admin.users.index', 'viewAny', $user, ['admin.users.*']],
            ['administrators', 'admin.administrators.index', 'manageAdministrators', $user, ['admin.administrators.*']],
        ]],
        'reviews' => ['reviews', [
            ['reviews', 'admin.reviews.index', 'moderate', \App\Models\Review::class, ['admin.reviews.*']],
        ]],
        'reports' => ['reports', [
            ['reports', 'admin.reports.index', 'viewReports', [], ['admin.reports.*']],
        ]],
    ];

    $page = 'overview';
    foreach ($groups as [$icon, $links]) {
        foreach ($links as [$label, $route, $ability, $subject, $patterns]) {
            if (request()->routeIs(...$patterns)) {
                $page = $label;
            }
        }
    }

    $page = match (request()->route()?->getName()) {
        'admin.help-applications.index' => 'applications',
        'admin.coordination.entry', 'admin.coordination.show' => 'coordination',
        'admin.aid-delivery.index', 'admin.aid-delivery.show' => 'delivery',
        'admin.users.show' => 'user_details',
        'admin.administrators.create' => 'create_admin',
        'admin.administrators.store' => 'created_admin',
        'admin.categories.create' => 'create_category',
        'admin.categories.edit' => 'edit_category',
        'admin.categories.trashed' => 'archived_categories',
        'admin.campaigns.create' => 'create_campaign',
        'admin.campaigns.edit' => 'edit_campaign',
        'admin.campaigns.impact.edit' => 'public_impact',
        'admin.help-applications.show' => 'review_application',
        'admin.help-applications.in-review.duplicate-warnings.index' => 'possible_matches',
        default => $page,
    };

    $account = auth()->user();
    $publicLinks = [
        'ar' => route('home.localized', ['locale' => 'ar']),
        'en' => route('home.localized', ['locale' => 'en']),
    ];
    $translations = [
        'en' => __('administration', [], 'en'),
        'ar' => __('administration', [], 'ar'),
        'publicLinks' => $publicLinks,
    ];
@endphp

<div class="admin-shell" data-admin-shell>
    <header class="admin-topbar">
        <div class="admin-page">
            <button class="admin-nav-toggle" type="button" aria-controls="admin-navigation" aria-expanded="false" hidden>
                <x-admin-icon name="menu" />
                <span class="sr-only"><x-admin-label label="navigation" /></span>
            </button>
            <span class="admin-page-title"><x-admin-label :label="$page" /></span>
        </div>
        <div class="admin-top-actions">
            <a class="admin-public-link" href="{{ $publicLinks[$adminLocale] }}" data-admin-public>
                <x-admin-icon name="external" />
                <x-admin-label label="public_site" />
            </a>
            <div class="admin-language" role="group" aria-labelledby="admin-language-label" hidden>
                <span class="sr-only" id="admin-language-label"><x-admin-label label="language" /></span>
                <button type="button" data-admin-lang="en" lang="en" aria-label="English" aria-pressed="{{ $adminLocale === 'en' ? 'true' : 'false' }}">EN</button>
                <button type="button" data-admin-lang="ar" lang="ar" aria-label="العربية" aria-pressed="{{ $adminLocale === 'ar' ? 'true' : 'false' }}">عر</button>
            </div>
            <details class="admin-account">
                <summary>
                    <span class="admin-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($account->name, 0, 1)) }}</span>
                    <span class="admin-identity">
                        <strong><bdi>{{ $account->name }}</bdi></strong>
                        <small><x-admin-label :label="$account->role->value" /></small>
                    </span>
                    <x-admin-icon name="chevron" />
                </summary>
                <div class="admin-account-panel">
                    <a href="{{ route('dashboard') }}"><x-admin-label label="dashboard" /></a>
                    @can('viewAny', $help)
                        <a href="{{ route('help-applications.index') }}"><x-admin-label label="my_application" /></a>
                    @endcan
                    <a href="{{ route('profile.edit') }}"><x-admin-label label="profile" /></a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><x-admin-label label="logout" /></button>
                    </form>
                </div>
            </details>
        </div>
    </header>

    <aside class="admin-sidebar" id="admin-navigation">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <x-admin-label label="brand" />
        </a>
        <nav aria-labelledby="admin-navigation-label">
            <span class="sr-only" id="admin-navigation-label"><x-admin-label label="navigation" /></span>
            @foreach ($groups as $group => [$icon, $links])
                @php
                    $links = array_filter($links, fn ($link) => Gate::allows($link[2], $link[3]));
                    $grouped = !in_array($group, ['overview', 'reports', 'reviews'], true);
                    $activeGroup = collect($links)->contains(fn ($link) => request()->routeIs(...$link[4]));
                @endphp
                @continue(!$links)
                @if ($grouped)
                    <details class="admin-nav-group" @if ($activeGroup) open @endif>
                        <summary @class(['admin-nav-item', 'admin-parent-current' => $activeGroup])>
                            <x-admin-icon :name="$icon" />
                            <x-admin-label :label="$group" />
                            <x-admin-icon name="chevron" />
                        </summary>
                        <div class="admin-nav-children">
                @endif

                @foreach ($links as [$label, $route, , , $patterns])
                    <a @class(['admin-nav-item', 'admin-current' => request()->routeIs(...$patterns)]) href="{{ route($route) }}"
                        @if (request()->routeIs($route)) aria-current="page"
                        @elseif (request()->routeIs(...$patterns)) aria-current="location" @endif>
                        @unless ($grouped)
                            <x-admin-icon :name="$icon" />
                        @endunless
                        <x-admin-label :label="$label" />
                    </a>
                @endforeach

                @if ($grouped)
                        </div>
                    </details>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="admin-content" @unless (request()->routeIs('admin.dashboard', 'admin.reviews.*')) lang="en" dir="ltr" @endunless>
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset
        <main>
            {{ $slot }}
        </main>
    </div>

    <script type="application/json" data-admin-translations>@json($translations)</script>
</div>
