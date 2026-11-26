@if($paginator->hasPages())
<nav class="pagination" aria-label="{{ $locale === 'ar' ? 'صفحات الحملات' : 'Campaign pages' }}">
  @if($paginator->onFirstPage())
    <span aria-disabled="true">{{ $locale === 'ar' ? 'السابق' : 'Previous' }}</span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ $locale === 'ar' ? 'السابق' : 'Previous' }}</a>
  @endif
  @foreach($elements as $element)
    @if(is_string($element))
      <span class="ellipsis">{{ $element }}</span>
    @else
      @foreach($element as $page => $url)
        @if($page === $paginator->currentPage())
          <span aria-current="page">{{ $page }}</span>
        @else
          <a href="{{ $url }}" aria-label="{{ $locale === 'ar' ? 'الصفحة '.$page : 'Page '.$page }}">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach
  @if($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ $locale === 'ar' ? 'التالي' : 'Next' }}</a>
  @else
    <span aria-disabled="true">{{ $locale === 'ar' ? 'التالي' : 'Next' }}</span>
  @endif
</nav>
@endif
