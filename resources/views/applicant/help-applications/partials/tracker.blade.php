@php
    $current = $application->status->value;
    $path = ['draft', 'pending', 'under_review', 'approved', 'converted_to_campaign', 'campaign_active', 'aid_delivery', 'completed'];
    $position = array_search($current, $path, true);

    if ($position === false) {
        $steps = array_filter([
            'draft',
            $application->submitted_at ? 'pending' : null,
            $application->review_started_at ? 'under_review' : null,
            $current,
        ]);
    } else {
        // Show the next possible stage without presenting later outcomes as inevitable.
        $steps = array_slice($path, 0, $position + ($current === 'under_review' ? 1 : 2));
    }

    $pastCurrent = false;
@endphp

<section class="profile-panel personal-panel" aria-labelledby="application-progress">
    <h2 id="application-progress">{{ __('account_services.help.progress') }}</h2>
    <ol class="personal-tracker" role="list">
        @foreach ($steps as $step)
            @php
                $state = $step === $current ? 'current' : ($pastCurrent ? 'upcoming' : 'complete');
                $pastCurrent = $pastCurrent || $step === $current;
            @endphp
            <li data-step="{{ $step }}" data-progress="{{ $state }}" @if ($state === 'current') aria-current="step" @endif>
                <span class="personal-step-marker" aria-hidden="true">@if ($state === 'complete')✓@endif</span>
                <span>{{ __('account_services.application_status.'.$step) }}</span>
                <small>{{ __('account_services.step.'.$state) }}</small>
            </li>
        @endforeach
    </ol>
</section>
