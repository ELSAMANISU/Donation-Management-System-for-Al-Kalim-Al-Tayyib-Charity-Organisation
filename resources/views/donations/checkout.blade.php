@extends('donations.checkout-layout')
@section('title', __('checkout.summary'))
@section('language-url', route('donations.checkout', array_replace($checkout, ['locale' => $locale === 'ar' ? 'en' : 'ar'])))
@section('content')
<div class="checkout-grid">
    <section class="checkout-panel" aria-labelledby="summary-heading">
        <header class="checkout-panel-heading"><h1 id="summary-heading">{{ __('checkout.summary') }}</h1></header>
        <article class="checkout-campaign">
            <div class="checkout-image">
                <img src="{{ route('cases.image', ['locale' => $locale, 'campaign' => $case->slug]) }}" alt="{{ $case->{'image_alt_'.$locale} }}" data-checkout-image>
            </div>
            <div class="checkout-campaign-copy">
                @if($case->category)
                    <p class="checkout-category">{{ $case->category->{'name_'.$locale} }}</p>
                @endif
                <h2>{{ $case->{'title_'.$locale} }}</h2>
            </div>
        </article>
        <div class="summary-body">
            <dl class="checkout-lines">
                <div><dt>{{ __('checkout.one_time') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
            </dl>
            <a class="edit" href="{{ route('donations.create', ['locale' => $locale, 'campaign' => $case->slug]) }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21l1-5L18 2l4 4L8 20zM15 5l4 4M4 16l4 4"/></svg>
                {{ __('checkout.edit') }}
            </a>
            <dl class="checkout-lines">
                <div class="checkout-total"><dt>{{ __('checkout.total') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
            </dl>
            <form method="post" action="{{ route('donations.card', $checkout) }}" data-processing-form>
                @csrf
                <input type="hidden" name="simulation" value="success">
                <button class="checkout-primary" type="submit" disabled>
                    <span><svg width="22" height="24" viewBox="0 0 22 24" aria-hidden="true"><path d="M5 10V7a6 6 0 0 1 12 0v3" stroke="white" fill="none" stroke-width="3"/><rect y="9" width="22" height="15" rx="3" fill="white"/><circle cx="11" cy="16" r="2.5" fill="#198754"/></svg>{{ __('checkout.complete') }}</span>
                    @include('donations.checkout-processing')
                </button>
            </form>
            <p class="checkout-note">{{ __('checkout.notice') }}</p>
            <noscript>{{ __('checkout.script_required') }}</noscript>
            @include('donations.checkout-cancel')
        </div>
    </section>
    <section class="checkout-panel" aria-labelledby="payment-heading">
        <header class="checkout-panel-heading"><h2 id="payment-heading">{{ __('checkout.method') }}</h2></header>
        <div class="methods">@include('donations.card')</div>
    </section>
</div>
@endsection
