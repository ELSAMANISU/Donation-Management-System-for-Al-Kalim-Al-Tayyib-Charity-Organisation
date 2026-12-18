@php
    $listing = request()->routeIs('cases.index');
    $parameters = $listing ? array_filter([
        'status' => request()->has('status') ? $mode : null,
        'category' => $category?->slug,
        'page' => $cases->currentPage() > 1 ? $cases->currentPage() : null,
    ]) : ['campaign' => $case->slug];
    $completed = ! $listing && $case->status === \App\Enums\CampaignStatus::Completed;
    $fallback = $listing ? route('home.localized', $locale)
        : route('cases.index', array_filter(['locale' => $locale, 'status' => $completed ? 'completed' : null]));
    if (request()->routeIs('cases.impact')) {
        $fallback = route('cases.show', ['locale' => $locale, 'campaign' => $case->slug]);
    }
@endphp
@guest
  @include('homepage.reveal')
@endguest
<link rel="stylesheet" href="{{ asset('css/public-navigation.css') }}">
<link rel="stylesheet" href="{{ asset('css/campaign-navigation.css') }}">
<script src="{{ asset('js/public-navigation.js') }}" defer></script>
<script src="{{ asset('js/campaign-navigation.js') }}" defer></script>
<div class="no-print">
  @include('homepage.navigation', ['internal' => true])
  @include('homepage.sidebar')
  <div class="back-row">
    <a class="campaign-back" href="{{ $fallback }}" aria-label="{{ $locale === 'ar' ? 'رجوع' : 'Back' }}">
      @include('cases.chevron')
    </a>
  </div>
</div>
