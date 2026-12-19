<details class="bank" open>
    <summary class="method-row">
        <strong>{{ __('checkout.card') }}</strong>
        <span class="brands" dir="ltr"><i class="visa">Visa</i><i class="master" role="img" aria-label="Mastercard"></i></span>
    </summary>
    <div class="silver">
        <div class="card-top">
            <svg width="104" height="44" viewBox="0 0 104 44" aria-hidden="true">
                <defs><linearGradient id="gold" x2="1" y2="1"><stop stop-color="#fff0af"/><stop offset="1" stop-color="#dba448"/></linearGradient></defs>
                <g stroke="#835d24" fill="url(#gold)"><rect x="42" y="1" width="60" height="42" rx="7"/><path d="M72 1v9l10 5h20M42 15h20v14H42m60 0H82V15M72 43V34l10-5"/></g>
                <path d="M2 17q3 5 0 10m6-14q5 9 0 18m6-22q7 13 0 26m6-30q10 17 0 34" stroke="#354050" stroke-width="3" stroke-linecap="round" fill="none"/>
            </svg>
            <span data-brand aria-hidden="true"><i class="generic"></i></span>
        </div>
        @foreach(['card_number', 'cardholder_name', 'expiry', 'cvv'] as $key)
            <div class="field {{ $key }}">
                <label for="{{ $key }}">{{ __('checkout.'.$key) }}</label>
                <input id="{{ $key }}" data-card-field="{{ $key }}" required autocomplete="off" spellcheck="false"
                    type="{{ $key === 'cvv' ? 'password' : 'text' }}"
                    @if($key !== 'cardholder_name') dir="ltr" inputmode="numeric" @else dir="auto" @endif
                    @if($key === 'expiry') placeholder="MM/YY" @endif
                    aria-describedby="card-error" data-error="{{ __('checkout.invalid_'.$key) }}">
            </div>
        @endforeach
    </div>
    <p role="alert" id="card-error">@error('submission'){{ $message }}@enderror</p>
</details>
@foreach(['paypal' => 'PayPal', 'google' => 'Google Pay', 'apple' => 'Apple Pay', 'bank' => __('checkout.bank')] as $id => $label)
    <button type="button" class="method-row" disabled>
        {{ $label }} <small>{{ __('checkout.soon') }}</small>
        <span class="brands {{ $id }}" dir="ltr" aria-hidden="true">
            @switch($id)
                @case('paypal') <b>P</b>Pay<span>Pal</span> @break
                @case('google') <b>G</b> Pay @break
                @case('apple')
                    <svg width="23" height="28" viewBox="0 0 24 28"><path d="M12 6Q12 1 18 0Q18 5 12 6M12 8C4 3 -4 11 4 24C8 30 9 24 13 26S19 28 23 20Q15 15 22 9Q19 5 12 8"/></svg>Pay
                    @break
                @default
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="currentColor"><path d="M0 9L16 1L32 9V12H0ZM1 27H31V31H1ZM4 14H9V25H4ZM14 14H19V25H14ZM24 14H29V25H24Z"/><circle cx="16" cy="7" r="2" fill="white"/></svg>
            @endswitch
        </span>
    </button>
@endforeach
