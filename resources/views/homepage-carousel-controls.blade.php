<button type="button" class="homepage-carousel-arrow carousel-previous" data-carousel-previous hidden disabled aria-controls="{{ $track }}" aria-label="{{ $locale === 'ar' ? 'السابق' : 'Previous' }} / {{ $locale === 'ar' ? 'Previous' : 'السابق' }}">
  @include('cases.chevron', ['next' => false])
</button>
<button type="button" class="homepage-carousel-arrow carousel-next" data-carousel-next hidden aria-controls="{{ $track }}" aria-label="{{ $locale === 'ar' ? 'التالي' : 'Next' }} / {{ $locale === 'ar' ? 'Next' : 'التالي' }}">
  @include('cases.chevron', ['next' => true])
</button>
