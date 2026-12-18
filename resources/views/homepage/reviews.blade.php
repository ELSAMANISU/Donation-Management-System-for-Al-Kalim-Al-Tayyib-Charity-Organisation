@php
    $rv = __('reviews', [], $locale);
    $reviews ??= [];
    $ownReview ??= null;
@endphp
<section id="reviews" class="fade-up" aria-labelledby="reviews-heading">
  <h2 id="reviews-heading">{{ $rv['title'] }}</h2>
  @if(count($reviews))
    <div class="rv-window" tabindex="0" role="region" aria-labelledby="reviews-heading" dir="ltr">
      @foreach($reviews as $entry)
        <article dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
          <div class="rv-quote">
            <span aria-hidden="true">“</span>
            <p dir="auto">{{ $entry['comment'] }}</p>
            <button type="button" hidden>{{ $rv['more'] }}</button>
          </div>
          <div class="rv-by">
            @isset($entry['photo'])
              <img width="34" height="34" src="{{ asset($entry['photo']) }}" alt="">
            @else
              <span aria-hidden="true">{{ mb_strtoupper(mb_substr($entry['display_name'],0,1)) }}</span>
            @endisset
            <div><bdi>{{ $entry['display_name'] }}</bdi>@unless(isset($entry['photo']))<small>{{ $rv['user'] }}</small>@endunless</div>
            <span class="rv-score" role="img" aria-label="{{ __('reviews.stars',['n'=>$entry['rating']],$locale) }}">{{ str_repeat('★',$entry['rating']) }}<span>{{ str_repeat('★',5-$entry['rating']) }}</span></span>
          </div>
        </article>
      @endforeach
    </div>
  @else
    <p>{{ $rv['empty'] }}</p>
  @endif
  <div class="rv-controls">
    <button type="button" hidden class="rv-motion" data-pause="{{ $rv['pause'] }}" data-play="{{ $rv['play'] }}"></button>
    <a class="rv-button" href="{{ auth()->check() ? '#review-editor' : route('reviews.login',$locale) }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 4l4 4M4 20l5-1L22 6l-4-4L5 15z"/></svg>
      {{ $rv[$ownReview ? 'mine' : 'write'] }}
    </a>
  </div>
  @if(collect($reviews)->contains(fn ($entry) => isset($entry['photo'])))
    <p class="rv-disclosure">{{ $rv['demo'] }}</p>
  @endif
  @if(session('review_notice'))
    <p role="status">{{ $rv[session('review_notice')] }}</p>
  @endif
  <dialog id="review-full" aria-labelledby="review-author">
    <h3 id="review-author"></h3><p dir="auto"></p>
    <form method="dialog"><button class="rv-button">{{ $rv['close'] }}</button></form>
  </dialog>
  @auth
    <dialog id="review-editor" aria-labelledby="review-title" @if($errors->review->any()) data-invalid @endif>
      <button type="button" class="rv-close" data-close aria-label="{{ $rv['close'] }}">×</button>
      <h3 id="review-title">{{ $rv[$ownReview ? 'mine' : 'share'] }}</h3>
      @if($ownReview)<strong>{{ $rv[$ownReview->status] }}</strong>@endif
      <p>{{ $rv['notice'] }}</p>
      @foreach($errors->review->all() as $message)<p role="alert">{{ $message }}</p>@endforeach
      <form method="post" action="{{ $ownReview ? route('reviews.update',[$locale,$ownReview]) : route('reviews.store',$locale) }}">
        @csrf
        @if($ownReview) @method('PUT') @endif
        <label>{{ $rv['name'] }}
          <input type="text" name="display_name" dir="auto" required maxlength="60" value="{{ is_string(old('display_name')) ? old('display_name') : ($ownReview?->display_name ?? \App\Models\Review::publicName(auth()->user())) }}">
        </label>
        <fieldset>
          <legend>{{ $rv['rating'] }}</legend>
          <div class="rv-stars">
            @foreach(range(1,5) as $n)
              <label><input type="radio" name="rating" value="{{ $n }}" required aria-label="{{ __('reviews.stars',['n'=>$n],$locale) }}" @checked(old('rating',$ownReview?->rating)==$n)><span aria-hidden="true">★</span></label>
            @endforeach
          </div>
        </fieldset>
        <label>{{ $rv['text'] }}
          <textarea name="comment" rows="4" required minlength="10" maxlength="500" dir="auto">{{ is_string(old('comment')) ? old('comment') : $ownReview?->comment }}</textarea>
        </label>
        <output></output>
        <button class="rv-button">{{ $rv[$ownReview ? 'save' : 'submit'] }}</button>
        <button type="button" data-close>{{ $rv['cancel'] }}</button>
      </form>
      @if($ownReview)
        <form method="post" action="{{ route('reviews.destroy',[$locale,$ownReview]) }}" data-confirm="{{ $rv['confirm'] }}">
          @csrf @method('DELETE')
          <button>{{ $rv['delete'] }}</button>
        </form>
      @endif
    </dialog>
  @endauth
</section>
<script defer src="{{ asset('js/reviews.js') }}"></script>
