@php
    $design = config('homepage_categories.'.$category->slug);
    $icon = $design['icon'] ?? 'community';
    $description = $design ? $category->slug : 'other';
@endphp
<div class="impact-tile" data-carousel-item data-carousel-key="{{ $category->slug }}">
  <a class="category-card" href="{{ route('cases.index', ['locale' => $locale, 'category' => $category->slug]) }}">
    <div class="category-photo">
      <img src="{{ route('categories.image', ['locale' => $locale, 'category' => $category->slug]) }}" alt="" loading="lazy" onerror="this.onerror=null; this.hidden=true;">
    </div>
    <span class="category-badge" data-category-icon="{{ $icon }}" style="background-color: {{ $design['color'] ?? '#39786C' }}">
      @include('homepage.category-icon')
    </span>
    <h3>{{ $category->{'name_'.$locale} }}</h3>
    <p>{{ __('homepage_categories.descriptions.'.$description, [], $locale) }}</p>
    <span class="category-explore">
      {{ __('homepage_categories.explore', [], $locale) }}
      <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 12h16m-7-7 7 7-7 7"/>
      </svg>
    </span>
  </a>
</div>
