@php
    $isCompleted = $campaign->status === \App\Enums\CampaignStatus::Completed;
    $target = $isCompleted ? $summary['target'] : \App\Services\ReportMoney::stored((string) $campaign->getRawOriginal('target_amount'));
    $raised = $isCompleted ? $summary['raised'] : \App\Services\ReportMoney::stored((string) $campaign->getRawOriginal('raised_amount'));
    $campaignRoute = ['locale' => $locale, 'campaign' => $campaign->slug];
    $currency = __('account_services.currency');
@endphp

<section class="profile-panel personal-panel" aria-labelledby="linked-campaign">
    <div class="personal-campaign">
        <div class="personal-media">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 5h18v14H3z M3 16l5-5 4 4 3-3 6 6 M15 9h2"/></svg>
            <img src="{{ route('cases.image', $campaignRoute) }}" alt="{{ $campaign->{'image_alt_'.$locale} }}" loading="lazy" onerror="this.hidden=true">
        </div>
        <div>
            <div class="personal-campaign-meta">
                <span>{{ $campaign->category?->{'name_'.$locale} }}</span>
                <span class="personal-status">{{ __('account_services.campaign_status.'.$campaign->status->value) }}</span>
            </div>
            <h2 id="linked-campaign">{{ $campaign->{'title_'.$locale} }}</h2>
            <p>{{ $campaign->{'summary_'.$locale} }}</p>
            <a class="profile-button profile-button-neutral" href="{{ route('cases.show', $campaignRoute) }}">{{ __('account_services.help.view_campaign') }}</a>
        </div>
    </div>

    <div class="personal-funding">
        <h3>{{ __('account_services.help.funding') }}</h3>
        @if ($target !== null && $raised !== null)
            @php
                $remaining = $isCompleted ? $summary['remaining'] : (\App\Services\DonationMoney::remaining($campaign) ?? '0.00');
                $percentage = \App\Services\CampaignProgress::percentage($raised, $target);
            @endphp
            <dl class="personal-facts">
                @foreach (['target' => $target, 'raised' => $raised, 'remaining' => $remaining] as $label => $amount)
                    <div><dt>{{ __('account_services.help.'.$label) }}</dt><dd><bdi>{{ $amount }} {{ $currency }}</bdi></dd></div>
                @endforeach
            </dl>
            <div class="personal-progress-label">
                <label for="campaign-funding">{{ __('account_services.help.funding_progress') }}</label>
                <strong><bdi>{{ $percentage }}%</bdi></strong>
            </div>
            <progress id="campaign-funding" value="{{ $percentage }}" max="100">{{ $percentage }}%</progress>
        @else
            <p>{{ __('account_services.help.funding_unavailable') }}</p>
        @endif
    </div>
</section>
