<x-app-layout>
    <div class="profile-page personal-page">
        <header class="profile-heading personal-heading">
            <div>
                <h1>{{ __('account_services.help.title') }}</h1>
                <p>{{ __('account_services.help.intro') }}</p>
            </div>
            @if ($application)
                <span class="personal-status" data-state="{{ $application->status->value }}">{{ __('account_services.application_status.'.$application->status->value) }}</span>
            @endif
        </header>

        @if (in_array(session('status'), ['help-application-not-editable', 'help-application-submitted', 'help-application-already-submitted'], true))
            <p class="personal-notice" role="status">{{ __('account_services.feedback.'.session('status')) }}</p>
        @endif

        @if (! $application)
            <section class="profile-panel personal-panel" aria-labelledby="empty-application">
                <h2 id="empty-application">{{ __('account_services.no_application') }}</h2>
                <p>{{ __('account_services.help.empty') }}</p>
                @can('create', \App\Models\HelpApplication::class)
                    <a class="profile-button" href="{{ route('help-applications.create') }}">{{ __('account_services.help.start') }}</a>
                @endcan
            </section>
        @else
            @include('applicant.help-applications.partials.tracker')

            @if ($campaign)
                @include('applicant.help-applications.partials.campaign')
            @endif

            <section class="profile-panel personal-panel" aria-labelledby="application-details">
                <h2 id="application-details">{{ __('account_services.help.details') }}</h2>
                <dl class="personal-facts">
                    <div><dt>{{ __('account_services.help.reference') }}</dt><dd><bdi>{{ $application->reference }}</bdi></dd></div>
                    <div>
                        <dt>{{ __('account_services.help.submitted') }}</dt>
                        <dd>
                            @if ($application->submitted_at)
                                <time datetime="{{ $application->submitted_at->toDateString() }}">{{ $application->submitted_at->locale($locale)->isoFormat('LL') }}</time>
                            @else
                                {{ __('account_services.help.not_submitted') }}
                            @endif
                        </dd>
                    </div>
                    <div><dt>{{ __('account_services.category') }}</dt><dd>{{ $application->category?->{'name_'.$locale} ?? __('account_services.help.category_pending') }}</dd></div>
                    <div><dt>{{ __('account_services.status') }}</dt><dd>{{ __('account_services.application_status.'.$application->status->value) }}</dd></div>
                </dl>
                @can('update', $application)
                    <p>{{ __('account_services.help.draft') }}</p>
                    <a class="profile-button" href="{{ route('help-applications.edit', $application) }}">{{ __('account_services.help.continue') }}</a>
                @endcan
                @if ($application->status->isTerminal() && ! $application->open_slot)
                    @can('create', \App\Models\HelpApplication::class)
                        <a class="profile-button" href="{{ route('help-applications.create') }}">{{ __('account_services.help.start') }}</a>
                    @endcan
                @endif
            </section>

            @if (in_array($application->status, [\App\Enums\HelpApplicationStatus::CampaignActive, \App\Enums\HelpApplicationStatus::AidDelivery, \App\Enums\HelpApplicationStatus::Completed], true)
                && in_array($application->campaign?->status, [\App\Enums\CampaignStatus::Funded, \App\Enums\CampaignStatus::AidDelivery, \App\Enums\CampaignStatus::Completed], true))
                <section class="profile-panel personal-panel" aria-labelledby="delivery-heading">
                    <h2 id="delivery-heading">{{ __('account_services.help.delivery') }}</h2>
                    <p>{{ __('account_services.help.delivery_intro') }}</p>
                    <div class="personal-actions">
                        <a class="profile-button profile-button-neutral" href="{{ route('help-applications.coordination.entry', ['helpApplication' => $application->reference]) }}">{{ __('account_services.help.coordination') }}</a>
                        @if ($application->coordination?->state === \App\Enums\AssistanceCoordinationState::Confirmed)
                            <a class="profile-button profile-button-neutral" href="{{ route('help-applications.aid-delivery.index', ['helpApplication' => $application->reference, 'coordination' => $application->coordination->reference]) }}">{{ __('account_services.help.history') }}</a>
                        @endif
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-app-layout>
