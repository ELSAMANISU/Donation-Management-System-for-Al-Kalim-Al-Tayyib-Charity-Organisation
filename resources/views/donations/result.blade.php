@extends('donations.checkout-layout')
@section('title', __('checkout.result'))
@section('content')
<section class="checkout-panel checkout-narrow checkout-result" aria-labelledby="result-title">
    <header class="checkout-result-heading">
        <div class="checkout-result-icon" data-result-icon="{{ $result['status'] }}">
            @include('donations.checkout-icon', ['icon' => $result['status'] === 'succeeded' ? 'check' : $result['status']])
        </div>
        <h1 id="result-title" data-status="{{ $result['status'] }}">{{ __('checkout.'.$result['status']) }}</h1>
        @if(in_array($result['status'], ['succeeded', 'failed', 'cancelled'], true))
            <p>{{ __('checkout.explanation_'.$result['status']) }}</p>
        @endif
    </header>
    <div class="checkout-panel-body">
        <dl class="checkout-lines checkout-result-total">
            <div><dt>{{ __('checkout.amount') }}</dt><dd><bdi>{{ $result['amount'] }} SDG</bdi></dd></div>
        </dl>
        <p class="checkout-note">{{ __('checkout.simulation') }}</p>
        <a class="checkout-primary" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ __('checkout.browse') }}</a>
    </div>
</section>
@endsection
