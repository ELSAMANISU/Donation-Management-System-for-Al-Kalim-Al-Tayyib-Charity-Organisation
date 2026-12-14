@extends('donations.layout')

@section('content')
    <header class="history-hero">
        <div class="history-hero-icon">@include('donations.checkout-icon', ['icon' => 'wallet'])</div>
        <div>
            <h1>{{ __('donation_history.title', [], $locale) }}</h1>
            <p>{{ __('donation_history.description', [], $locale) }}</p>
        </div>
    </header>

    <section class="history-panel" aria-labelledby="history-title">
        <header class="history-panel-heading">
            <h2 id="history-title">{{ __('donation_history.history', [], $locale) }}</h2>
            @if ($donations->isNotEmpty())
                <p>{{ __('donation_history.range', ['first' => $donations->firstItem(), 'last' => $donations->lastItem(), 'total' => $donations->total()], $locale) }}</p>
            @endif
        </header>

        @if ($donations->isEmpty())
            <div class="history-empty">
                <div class="history-empty-icon">@include('donations.checkout-icon', ['icon' => 'wallet'])</div>
                @if ($donations->total() === 0)
                    <h3>{{ __('donation_history.empty', [], $locale) }}</h3>
                    <p>{{ __('donation_history.empty_description', [], $locale) }}</p>
                    <a class="history-primary" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ __('donation_history.browse', [], $locale) }}</a>
                @else
                    <h3>{{ __('donation_history.empty_page', [], $locale) }}</h3>
                    <a class="history-primary" href="{{ $donations->url(1) }}">{{ __('donation_history.first_page', [], $locale) }}</a>
                @endif
            </div>
        @else
            <table class="history-table" role="table" aria-labelledby="history-title">
                <thead role="rowgroup">
                    <tr role="row">
                        @foreach (['campaign_reference', 'recorded', 'amount', 'status'] as $column)
                            <th scope="col" role="columnheader">{{ __('donation_history.'.$column, [], $locale) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($donations as $donation)
                        @php
                            $status = $donation->status->value;
                            $title = $donation->campaign?->{'title_'.$locale};
                        @endphp
                        <tr role="row">
                            <th class="history-campaign" scope="row" role="rowheader">
                                <a class="history-detail" href="{{ route('donations.show', ['locale' => $locale, 'donation' => $donation->reference]) }}">
                                    <span class="history-card-icon">@include('donations.checkout-icon', ['icon' => 'wallet'])</span>
                                    <span class="history-entry">
                                        <span class="history-campaign-title"><bdi>{{ $title ?: __('donation_history.campaign_unavailable', [], $locale) }}</bdi></span>
                                        <bdi class="history-reference" dir="ltr">{{ $donation->reference }}</bdi>
                                        <span class="history-detail-label">{{ __('donation_history.view_details', [], $locale) }}</span>
                                    </span>
                                </a>
                            </th>
                            <td role="cell">
                                <span class="history-mobile-label" aria-hidden="true">{{ __('donation_history.recorded', [], $locale) }}</span>
                                @if ($donation->created_at)
                                    <time datetime="{{ $donation->created_at->toAtomString() }}">{{ $donation->created_at->locale($locale)->translatedFormat('j M Y') }}</time>
                                @else
                                    <span>{{ __('donation_history.date_unavailable', [], $locale) }}</span>
                                @endif
                            </td>
                            <td class="history-amount-cell" role="cell">
                                <span class="history-mobile-label" aria-hidden="true">{{ __('donation_history.amount', [], $locale) }}</span>
                                <span class="history-amount"><bdi dir="ltr">{{ $donation->amount }}</bdi> <small>{{ __('donation_history.currency', [], $locale) }}</small></span>
                            </td>
                            <td role="cell">
                                <span class="history-mobile-label" aria-hidden="true">{{ __('donation_history.status', [], $locale) }}</span>
                                <span class="history-status history-status--{{ $status }}">
                                    @include('donations.checkout-icon', ['icon' => $status === 'succeeded' ? 'check' : $status])
                                    {{ __('donation_history.'.$status, [], $locale) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if ($donations->hasPages())
            <nav class="history-pagination" aria-label="{{ __('donation_history.pagination', [], $locale) }}">
                @if ($donations->previousPageUrl())
                    <a href="{{ $donations->previousPageUrl() }}" rel="prev">
                        @include('donations.checkout-icon', ['icon' => 'back'])
                        {{ __('donation_history.previous', [], $locale) }}
                    </a>
                @endif
                <span>{{ __('donation_history.page', ['current' => $donations->currentPage(), 'last' => $donations->lastPage()], $locale) }}</span>
                @if ($donations->nextPageUrl())
                    <a href="{{ $donations->nextPageUrl() }}" rel="next">
                        {{ __('donation_history.next', [], $locale) }}
                        @include('donations.checkout-icon', ['icon' => 'back'])
                    </a>
                @endif
            </nav>
        @endif
    </section>
@endsection
