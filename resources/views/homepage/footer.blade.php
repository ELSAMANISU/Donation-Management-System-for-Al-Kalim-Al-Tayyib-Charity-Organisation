@php
    $copy = __('footer', [], $locale);
    $directory = route('cases.index', $locale);
    $causes = ['food-assistance', 'medical-assistance', 'education-support', 'clean-water'];
    $activeCauses = \App\Models\Category::active()->whereIn('slug', $causes)->pluck('slug')->all();
    $accountLinks = auth()->check()
        ? ['dashboard' => route('dashboard'), 'profile' => route('profile.edit')]
        : ['login' => route('login'), 'register' => route('register')];
    $information = [
        'mission' => '#mission',
        'completed' => route('cases.index', ['locale' => $locale, 'status' => 'completed']),
        ...$accountLinks,
    ];
@endphp
<footer class="charity-footer">
  <div class="cf-inner">
    <div class="cf-grid">
      <div class="fade-up" data-reveal-duration="800">
        <div class="cf-brand">
          @include('homepage.footer-icon', ['symbol' => 'plant'])
          <strong>{{ $copy['brand'] }}</strong>
        </div>
        <p class="footer-about">{{ $copy['about'] }}</p>
        <div class="cf-social">
          @foreach(config('footer.social') as $symbol => $url)
            @if($url && str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL))
              <a href="{{ $url }}" aria-label="{{ $symbol }}">@include('homepage.footer-icon')</a>
            @else
              <span aria-hidden="true">@include('homepage.footer-icon')</span>
            @endif
          @endforeach
        </div>
      </div>
      <div class="fade-up" data-reveal-duration="800">
        <h2>{{ $copy['quick'] }}</h2>
        @foreach(['home' => route('home.localized', $locale), 'cases' => $directory, 'steps' => '#services', 'categories' => '#impactAreas', 'reviews' => '#reviews'] as $label => $href)
          <a href="{{ $href }}">{{ $copy[$label] }}</a>
        @endforeach
      </div>
      <div class="fade-up" data-reveal-duration="800">
        <h2>{{ $copy['causes'] }}</h2>
        @foreach($causes as $slug)
          @if(in_array($slug, $activeCauses, true))
            <a href="{{ route('cases.index', ['locale' => $locale, 'category' => $slug]) }}">{{ $copy[$slug] }}</a>
          @endif
        @endforeach
        <a href="#impactAreas">{{ $copy['all'] }} @include('homepage.footer-icon', ['symbol' => 'arrow'])</a>
      </div>
      <div class="fade-up" data-reveal-duration="800">
        <h2>{{ $copy['info'] }}</h2>
        <span class="cf-country">@include('homepage.footer-icon', ['symbol' => 'pin']) {{ $copy['country'] }}</span>
        @foreach($information as $symbol => $href)
          <a href="{{ $href }}">@include('homepage.footer-icon') {{ $copy[$symbol] }}</a>
        @endforeach
      </div>
      <div class="fade-up" data-reveal-duration="800">
        <h2>{{ $copy['support'] }}</h2>
        <p>{{ $copy['help'] }}</p>
        <a class="cf-donate" href="{{ $directory }}">{{ $copy['donate'] }} @include('homepage.footer-icon', ['symbol' => 'heart'])</a>
      </div>
    </div>
    <div class="cf-base">
      <p>{{ __('footer.copyright', ['year' => now()->year], $locale) }}</p>
      <div>
        <button type="button" aria-controls="mission-privacy" aria-haspopup="dialog">{{ $copy['privacy'] }}</button>
        <a lang="en" href="{{ route('home.localized', 'en') }}">English</a>
        <a lang="ar" href="{{ route('home.localized', 'ar') }}">العربية</a>
        <button type="button" class="cf-top">{{ $copy['top'] }} @include('homepage.footer-icon', ['symbol' => 'up'])</button>
      </div>
    </div>
  </div>
</footer>
<script defer src="{{ asset('js/homepage-footer.js') }}"></script>
