<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $mode === 'completed' ? ($locale === 'ar' ? 'الحملات المكتملة' : 'Completed campaigns') : ($locale === 'ar' ? 'الحملات النشطة' : 'Active Campaigns') }} — {{ config('app.public_brand.'.$locale) }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;family=Montserrat:wght@400;600;700&amp;display=swap" rel="stylesheet">
  @include('cases.public-styles')
</head>
<body>
<nav class="directory-nav" aria-label="{{ $locale === 'ar' ? 'التنقل' : 'Navigation' }}"><div class="container">
  <a class="brand" href="{{ route('home.localized', ['locale'=>$locale]) }}">{{ config('app.public_brand.'.$locale) }}</a>
  <div class="language-links"><a href="{{ route('cases.index', array_filter(['locale'=>'en', 'status'=>$mode === 'completed' ? $mode : null, 'category'=>$category?->slug])) }}" lang="en" @if($locale === 'en') aria-current="page" @endif>English</a><a href="{{ route('cases.index', array_filter(['locale'=>'ar', 'status'=>$mode === 'completed' ? $mode : null, 'category'=>$category?->slug])) }}" lang="ar" @if($locale === 'ar') aria-current="page" @endif>العربية</a></div>
</div></nav>
<main>
  <header id="pageHeader"><div class="container">
    <h1 class="header-title">{{ $mode === 'completed' ? ($locale === 'ar' ? 'الحملات المكتملة' : 'Completed campaigns') : ($locale === 'ar' ? 'الحملات النشطة' : 'Active Campaigns') }}</h1>
    <p class="header-subtitle">{{ $mode === 'completed' ? ($locale === 'ar' ? 'استعرض الحملات المكتملة وتقارير الأثر المنشورة.' : 'Explore completed campaigns and their published impact reports.') : ($locale === 'ar' ? 'اختر حملة وساهم في تقديم المساعدة لمن يحتاجها.' : 'Explore active campaigns and help bring assistance to those who need it.') }}</p>
    <div class="brand-accent" aria-hidden="true"></div>
  </div></header>
  <section id="casesSection" aria-label="{{ $locale === 'ar' ? 'تصفح الحملات' : 'Browse campaigns' }}"><div class="container">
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
          <p>{{ $mode === 'completed' ? ($locale === 'ar' ? 'لا توجد حملات مكتملة في هذه الصفحة أو الفئة حالياً.' : 'There are no completed campaigns on this page or in this category right now.') : ($category ? ($locale === 'ar' ? 'لا توجد حملات متاحة للتبرع في هذه الفئة حالياً.' : 'There are no campaigns accepting donations in this category right now.') : ($locale === 'ar' ? 'لم يتم العثور على حملات في هذه الصفحة. يرجى العودة لاحقاً أو تصفح الصفحة الأولى.' : 'No campaigns were found on this page. Please check back later or browse the first page.')) }}</p>
          @if($category || $cases->currentPage() > 1)<a href="{{ route('cases.index', array_filter(['locale'=>$locale, 'status'=>$mode === 'completed' ? $mode : null])) }}">{{ $locale === 'ar' ? 'عرض جميع الحملات' : 'View all campaigns' }}</a>@endif
        </div>
      @endforelse
    </div>
    {{ $cases->onEachSide(1)->links('cases.pagination', ['locale'=>$locale]) }}
  </div></section>
</main>
</body>
</html>
