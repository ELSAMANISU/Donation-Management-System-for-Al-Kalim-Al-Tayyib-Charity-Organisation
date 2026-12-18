@php($hero = __('hero', [], $locale))
<section id="heroCarousel" aria-roledescription="{{ $hero['carousel'] }}" aria-label="{{ $hero['region'] }}">
  <div class="hero-overlay"></div>
  @foreach($hero['slides'] as $photo => [$label, $title, $accent, $description])
    <div class="hero-slide{{ $loop->first ? ' active' : '' }}" @unless($loop->first) inert @endunless>
      <div class="hero-photo">
        <img src="{{ asset('images/hero/'.$photo.'.webp') }}" alt="" decoding="async"
             fetchpriority="{{ $loop->first ? 'high' : 'auto' }}" draggable="false">
      </div>
      <div class="hero-content">
        <p class="hero-label">{{ $label }}</p>
        <h1 class="hero-title"><span>{{ $title }}</span> <span>{{ $accent }}</span></h1>
        <p class="hero-subtitle">{{ $description }}</p>
        <div class="hero-actions">
          <a class="btn-hero" href="{{ route('cases.index', $locale) }}">
            {{ $hero['donate'] }}
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22C-12 6 8-3 12 6 16-3 36 6 12 22Z"/></svg>
          </a>
          <a class="btn-hero" href="#mission">
            {{ $hero['learn'] }}
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18m-7-7 7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  @endforeach
  <div class="hero-dots">
    @foreach($hero['slides'] as $slide)
      <button type="button" data-hero-slide="{{ $loop->index }}" @if($loop->first) aria-current="true" @endif
              aria-label="{{ __('hero.slide', ['number' => $loop->iteration], $locale) }} — {{ $slide[1] }} {{ $slide[2] }}"></button>
    @endforeach
  </div>
  <button class="hero-playback" type="button" data-hero-playback hidden aria-controls="heroCarousel"
          data-play="{{ $hero['play'] }}" data-pause="{{ $hero['pause'] }}" aria-label="{{ $hero['play'] }}">
    <svg aria-hidden="true" viewBox="0 0 16 16" fill="currentColor">
      <path d="M3 2h3v12H3zm7 0h3v12h-3z"/>
      <path d="M4 2l10 6-10 6Z"/>
    </svg>
  </button>
</section>
