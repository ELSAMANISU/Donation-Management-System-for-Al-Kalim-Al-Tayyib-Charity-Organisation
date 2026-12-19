<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $mode === 'completed' ? ($locale === 'ar' ? 'الحملات المكتملة' : 'Completed Campaigns') : ($locale === 'ar' ? 'الحملات النشطة' : 'Active Campaigns') }} — {{ config('app.public_brand.'.$locale) }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet">
  @include('cases.public-styles')
  @auth
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  @endauth
  <link rel="stylesheet" href="{{ asset('css/campaign-buttons.css') }}">
</head>
<body>
@include('cases.navigation')
<main>
  <header id="pageHeader"><div class="container">
    <h1 class="header-title">{{ $mode === 'completed' ? ($locale === 'ar' ? 'الحملات المكتملة' : 'Completed Campaigns') : ($locale === 'ar' ? 'الحملات النشطة' : 'Active Campaigns') }}</h1>
    <p class="header-subtitle">{{ $mode === 'completed' ? ($locale === 'ar' ? 'اكتشف الحملات التي بلغت أهدافها وتعرّف على أثر عطائك.' : 'Discover the campaigns that reached their goals and explore the impact of your generosity.') : ($locale === 'ar' ? 'اختر قضية تهمّك وساهم في إحداث فرق حقيقي.' : 'Choose a cause that matters to you and help make a meaningful difference.') }}</p>
    <div class="brand-accent" aria-hidden="true"></div>
  </div></header>
  <section id="casesSection" aria-label="{{ $locale === 'ar' ? 'تصفح الحملات' : 'Browse campaigns' }}"><div class="container">
    @if($mode === 'active')
      @include('donations.steps', ['stage' => 1])
    @endif
    <nav class="directory-modes" aria-label="{{ $locale === 'ar' ? 'حالة الحملات' : 'Campaign status' }}">
      @foreach(['active', 'completed'] as $status)
      <a href="{{ route('cases.index', array_filter(['locale'=>$locale, 'status'=>$status, 'category'=>$category?->slug])) }}" @if($mode === $status) aria-current="page" @endif>{{ $status === 'active' ? ($locale === 'ar' ? 'الحملات النشطة' : 'Active campaigns') : ($locale === 'ar' ? 'الحملات المكتملة' : 'Completed campaigns') }}</a>
      @endforeach
    </nav>
    <nav class="category-filters" aria-label="{{ $locale === 'ar' ? 'تصفية حسب الفئة' : 'Filter by category' }}">
      <a class="filter-pill" href="{{ route('cases.index', array_filter(['locale'=>$locale, 'status'=>$mode === 'completed' ? $mode : null])) }}" @if(!$category) aria-current="page" @endif>{{ $locale === 'ar' ? 'جميع الحملات' : 'All campaigns' }}</a>
      @foreach($categories as $item)
      <a class="filter-pill" href="{{ route('cases.index', array_filter(['locale'=>$locale, 'status'=>$mode === 'completed' ? $mode : null, 'category'=>$item->slug])) }}" @if($category?->id === $item->id) aria-current="page" @endif>{{ $item->{'name_'.$locale} }}</a>
      @endforeach
    </nav>
    <div class="campaign-grid">
      @forelse($cases as $case)
        @include($mode === 'completed' ? 'cases.completed-card' : 'cases.directory-card')
      @empty
        <div class="empty-state" role="status">
          <h2>{{ $mode === 'completed' ? ($locale === 'ar' ? 'لا توجد حملات مكتملة حالياً' : 'No completed campaigns right now') : ($locale === 'ar' ? 'لا توجد حملات نشطة حالياً' : 'No active campaigns right now') }}</h2>
          @if($category && $cases->total() === 0)
            <p>{{ $locale === 'ar' ? 'لا توجد حملات متاحة حالياً في هذه الفئة.' : 'No campaigns are currently available in this category.' }}</p>
          @else
            <p>{{ $locale === 'ar' ? 'لم يتم العثور على حملات في هذه الصفحة. يرجى العودة لاحقاً أو تصفح الصفحة الأولى.' : 'No campaigns were found on this page. Please check back later or browse the first page.' }}</p>
          @endif
          @if($category || $cases->currentPage() > 1)<a href="{{ route('cases.index', array_filter(['locale'=>$locale, 'status'=>$mode === 'completed' ? $mode : null])) }}">{{ $locale === 'ar' ? 'عرض جميع الحملات' : 'View all campaigns' }}</a>@endif
        </div>
      @endforelse
    </div>
    {{ $cases->links('cases.pagination', ['locale'=>$locale]) }}
  </div></section>
</main>
</body>
</html>
