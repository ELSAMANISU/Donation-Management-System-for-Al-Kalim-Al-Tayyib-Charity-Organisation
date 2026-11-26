@extends('donations.checkout-layout')
@section('title', __('checkout.summary'))
@section('language-url', route('donations.checkout', array_replace($checkout, ['locale' => $locale === 'ar' ? 'en' : 'ar', 'method' => $method])))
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
        <dl class="checkout-lines checkout-summary-line">
            <div><dt>{{ __('checkout.one_time') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
        </dl>
    </section>

    <section class="checkout-panel" aria-labelledby="payment-heading">
        <header class="checkout-panel-heading"><h2 id="payment-heading">{{ __('checkout.payment') }}</h2></header>
        <div class="checkout-panel-body">
            <dl class="checkout-lines">
                <div><dt>{{ __('checkout.one_time') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
                <div class="checkout-total"><dt>{{ __('checkout.total') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
            </dl>
            <h3 class="checkout-method-heading">{{ __('checkout.method') }}</h3>
            <div class="checkout-method">
                <span class="checkout-icon-tile">@include('donations.checkout-icon', ['icon' => $method])</span>
                <strong>{{ __("checkout.$method") }}</strong>
                <button id="change-method" class="checkout-text checkout-change" type="button" data-drawer-open aria-haspopup="dialog" aria-controls="payment-methods" hidden>{{ __('checkout.change') }}</button>
            </div>
            <noscript>
                <p><a href="{{ route('donations.checkout', $checkout + ['method' => $method === 'card' ? 'wallet' : 'card']) }}">{{ __('checkout.change') }} · {{ $method === 'card' ? __('checkout.wallet') : __('checkout.card') }}</a></p>
            </noscript>
            <div class="checkout-actions">
                @if($method === 'card')
                    <a class="checkout-primary" href="{{ route('donations.checkout', $checkout + ['step' => 'card']) }}">{{ __('checkout.complete') }}</a>
                @else
                    <form method="post" action="{{ route('donations.outcome', $checkout + ['action' => 'success']) }}" data-processing-form>
                        @csrf
                        <button class="checkout-primary" type="submit">{{ __('checkout.complete') }}</button>
                        @include('donations.checkout-processing')
                    </form>
                @endif
                @include('donations.checkout-cancel')
            </div>
        </div>
    </section>
</div>

<dialog id="payment-methods" class="checkout-drawer" aria-labelledby="method-title" data-payment-drawer>
    <header class="checkout-drawer-heading">
        <h2 id="method-title">{{ __('checkout.choose') }}</h2>
        <button class="checkout-close" type="button" data-drawer-close autofocus aria-label="{{ __('checkout.close') }}">@include('donations.checkout-icon', ['icon' => 'close'])</button>
    </header>
    <ul class="checkout-options">
        @foreach(['card', 'wallet'] as $option)
            <li>
                <a class="checkout-option" href="{{ route('donations.checkout', $checkout + ['method' => $option]) }}#change-method" @if($method === $option) aria-current="true" @endif>
                    <span class="checkout-icon-tile">@include('donations.checkout-icon', ['icon' => $option])</span>
                    <strong>{{ __("checkout.$option") }}</strong>
                    <span class="checkout-selected">
                        @if($method === $option)
                            @include('donations.checkout-icon', ['icon' => 'check'])
                            <span class="checkout-sr">{{ __('checkout.selected') }}</span>
                        @endif
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</dialog>
@endsection
