<link rel="stylesheet" href="{{ asset('css/donation-steps.css') }}">
<ol class="journey" data-stage="{{ $stage }}" aria-label="{{ $locale === 'ar' ? 'مراحل التبرع' : 'Donation steps' }}">
    @foreach([1 => 'select', 2 => 'amount', 3 => 'pay_step'] as $index => $label)
        <li @if($stage === $index) aria-current="step" @endif class="{{ $index < $stage ? 'done' : '' }}">
            <span>
                @if($index < $stage)
                    @include('donations.checkout-icon', ['icon' => 'check'])
                @else
                    {{ $index }}
                @endif
            </span>
            {{ __('checkout.'.$label, [], $locale) }}
        </li>
    @endforeach
</ol>
<script defer src="{{ asset('js/donation-steps.js') }}"></script>
