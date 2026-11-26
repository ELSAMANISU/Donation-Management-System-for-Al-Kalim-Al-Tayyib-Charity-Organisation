@extends('donations.checkout-layout')
@section('title', __('checkout.card_details'))
@section('language-url', route('donations.checkout', array_replace($checkout, ['locale' => $locale === 'ar' ? 'en' : 'ar', 'step' => 'card'])))
@section('content')
<div class="checkout-narrow checkout-card-shell">
    <a class="checkout-back" href="{{ route('donations.checkout', $checkout) }}">@include('donations.checkout-icon', ['icon' => 'back']) {{ __('checkout.back') }}</a>
    <section class="checkout-panel" aria-labelledby="card-title">
        <header class="checkout-panel-heading checkout-card-heading">
            <span class="checkout-icon-tile">@include('donations.checkout-icon', ['icon' => 'card'])</span>
            <h1 id="card-title">{{ __('checkout.card_details') }}</h1>
        </header>
        <div class="checkout-panel-body">
        @php
            $testCards = array_flip(config('donations.test_cards'));
            $fixtures = ['expiry_month' => config('donations.test_expiry_month'), 'expiry_year' => config('donations.test_expiry_year'), 'cvv' => config('donations.test_cvv')];
        @endphp
        <p class="checkout-note checkout-fixtures" id="fictional-instructions">{{ __('checkout.test_help', ['success' => $testCards['success'], 'failure' => $testCards['failure'], 'month' => $fixtures['expiry_month'], 'year' => $fixtures['expiry_year'], 'cvv' => $fixtures['cvv']]) }}</p>
        @error('submission')<p class="checkout-error" role="alert">{{ $message }}</p>@enderror
        <form method="post" action="{{ route('donations.card', $checkout) }}" autocomplete="off" aria-describedby="fictional-instructions"
            data-processing-form data-card-form data-test-cards="{{ implode(',', $testCards) }}">
            @csrf
            <div class="checkout-fields">
                @foreach(['card_number' => 23, 'expiry_month' => 2, 'expiry_year' => 4, 'cvv' => 3, 'cardholder_name' => 80] as $field => $length)
                    <div @class(['checkout-field', 'checkout-field-wide' => in_array($field, ['card_number', 'cardholder_name'], true)])>
                        <label for="{{ $field }}">{{ __("checkout.$field") }}</label>
                        <input id="{{ $field }}" data-card-field="{{ $field }}" type="text" required maxlength="{{ $length }}"
                            @if($field !== 'cardholder_name') dir="ltr" inputmode="numeric" @endif
                            @if(isset($fixtures[$field])) data-fixture="{{ $fixtures[$field] }}" @endif
                            @error($field) aria-invalid="true" @enderror
                            aria-describedby="{{ $field }}-error">
                        <span class="checkout-error" id="{{ $field }}-error" data-card-error="{{ __("checkout.invalid_$field") }}" aria-live="polite">{{ $errors->first($field) }}</span>
                    </div>
                @endforeach
            </div>
            <dl class="checkout-lines checkout-card-total">
                <div class="checkout-total"><dt>{{ __('checkout.total') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
            </dl>
            <button class="checkout-primary" type="submit" disabled>{{ __('checkout.pay') }}</button>
            @include('donations.checkout-processing')
        </form>
        <noscript><p>{{ __('checkout.script_required') }}</p></noscript>
        @include('donations.checkout-cancel')
        </div>
    </section>
</div>
@endsection
