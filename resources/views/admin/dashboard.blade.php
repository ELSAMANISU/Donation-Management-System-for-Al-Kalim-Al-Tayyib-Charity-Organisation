<x-app-layout>
    <div class="admin-overview">
        <h1><x-admin-label label="overview" /></h1>

        <dl class="admin-metrics" aria-labelledby="admin-metrics-label">
            @foreach ([
                'total_users' => 'users',
                'active_users' => 'active',
                'disabled_users' => 'disabled',
                'administrator_accounts' => 'shield',
            ] as $key => $icon)
                <div class="admin-metric">
                    <dt>
                        <span class="admin-metric-icon" aria-hidden="true"><x-admin-icon :name="$icon" /></span>
                        <x-admin-label :label="$key" />
                    </dt>
                    <dd>{{ $counts[$key] }}</dd>
                </div>
            @endforeach
        </dl>
        <span id="admin-metrics-label" class="sr-only"><x-admin-label label="statistics" /></span>

        @php
            $canReview = Gate::allows('reviewPendingAny', \App\Models\HelpApplication::class);
            $canManageCampaigns = Gate::allows('viewAny', \App\Models\Campaign::class);
        @endphp

        @if ($canReview || $canManageCampaigns)
            <section class="admin-quick" aria-labelledby="admin-quick-title">
                <h2 id="admin-quick-title"><x-admin-label label="quick_actions" /></h2>
                <div class="admin-quick-links">
                    @if ($canReview)
                        <a class="admin-quick-primary" href="{{ route('admin.help-applications.index') }}">
                            <x-admin-icon name="applications" />
                            <x-admin-label label="review_applications" />
                            <x-admin-icon name="arrow" />
                        </a>
                    @endif
                    @if ($canManageCampaigns)
                        <a href="{{ route('admin.campaigns.index') }}">
                            <x-admin-icon name="campaigns" />
                            <x-admin-label label="manage_campaigns" />
                            <x-admin-icon name="arrow" />
                        </a>
                    @endif
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
