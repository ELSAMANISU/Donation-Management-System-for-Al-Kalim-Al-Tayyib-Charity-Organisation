@if($paginator->hasPages())
<nav class="pagination" aria-label="{{ $locale === 'ar' ? 'صفحات الحملات' : 'Campaign pages' }}">
  @foreach(['prev' => $paginator->previousPageUrl(), 'next' => $paginator->nextPageUrl()] as $rel => $url)
    @php
      $next = $rel === 'next';
      $label = $next ? ($locale === 'ar' ? 'الصفحة التالية' : 'Next page') : ($locale === 'ar' ? 'الصفحة السابقة' : 'Previous page');
    @endphp
    @if($url)
      <a href="{{ $url }}" rel="{{ $rel }}" aria-label="{{ $label }}">@include('cases.chevron')</a>
    @else
      <button type="button" disabled aria-label="{{ $label }}">@include('cases.chevron')</button>
    @endif
  @endforeach
</nav>
@endif
