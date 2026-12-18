@php
    $mission = __('mission', [], $locale);
    $active = route('cases.index', ['locale' => $locale]);
    $destinations = [
        'transparency' => $active,
        'community' => '#impactAreas',
        'impact' => route('cases.index', ['locale' => $locale, 'status' => 'completed']),
    ];
@endphp
<section id="mission" class="fade-up" data-reveal-duration="2050" aria-labelledby="mission-title">
  <div class="mission-photo">
    <img src="{{ asset('images/homepage/mission-volunteer.png') }}"
         width="761" height="919" loading="lazy" alt="{{ $mission['photo'] }}">
  </div>
  <div class="mission-panel">
    <header>
      <p class="mission-label">{{ $mission['label'] }}</p>
      <h2 id="mission-title">{{ $mission['title'] }} <span>{{ $mission['highlight'] }}</span></h2>
      <p class="mission-intro">{{ $mission['intro'] }}</p>
    </header>
    <ul>
      @foreach($mission['features'] as $icon => [$title, $description])
        <li>
          @if($icon === 'dignity')
            <button type="button" class="mission-feature" aria-haspopup="dialog" aria-controls="mission-privacy"
                    commandfor="mission-privacy" command="show-modal">
          @else
            <a class="mission-feature" href="{{ $destinations[$icon] }}">
          @endif
            <span class="mission-icon">@include('homepage.mission-icon')</span>
            <span class="mission-copy"><strong>{{ $title }}</strong>{{ $description }}</span>
          @if($icon === 'dignity')
            </button>
          @else
            </a>
          @endif
        </li>
      @endforeach
    </ul>
    <div class="mission-cta"><a class="mission-action" href="{{ $active }}">{{ $mission['explore'] }}</a></div>
  </div>
  <dialog id="mission-privacy" aria-labelledby="mission-privacy-title" aria-describedby="mission-privacy-description">
    <form method="dialog">
      <button class="mission-dismiss" aria-label="{{ $mission['close'] }}">
        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M6 6l12 12M6 18 18 6"/>
        </svg>
      </button>
      @include('homepage.mission-icon', ['icon' => 'dignity'])
      <h3 id="mission-privacy-title">{{ $mission['privacy_title'] }}</h3>
      <p id="mission-privacy-description">{{ $mission['privacy_text'] }}</p>
      <button class="mission-action" autofocus>{{ $mission['close'] }}</button>
    </form>
  </dialog>
</section>
<script src="{{ asset('js/homepage-mission.js') }}" defer></script>
