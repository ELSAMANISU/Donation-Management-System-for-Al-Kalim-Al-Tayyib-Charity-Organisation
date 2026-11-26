@extends('cases.completion-layout')
@section('title'){{ $case->{'title_'.$locale} }}@endsection
@section('content')
<div class="completion-grid">
  <article class="completion-panel">
    <div class="case-img-wrap"><img src="{{ route('cases.image', ['locale'=>$locale, 'campaign'=>$case->slug]) }}" alt="{{ $case->{'image_alt_'.$locale} }}" onerror="this.onerror=null; this.hidden=true;"></div>
    @if($summary['coherent'])<div class="campaign-progress" role="progressbar" aria-label="{{ $locale === 'ar' ? 'تقدم الحملة' : 'Campaign progress' }}" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"><span style="width:100%"></span></div>@endif
    <div class="panel-content">
      <span class="case-category">{{ $case->category->{'name_'.$locale} }}</span>
      <h1>{{ $case->{'title_'.$locale} }}</h1>
      @if($summary['coherent'])<p class="completion-progress">100%</p>@endif
      <p>{{ $case->{'summary_'.$locale} }}</p><p class="completion-story">{{ $case->{'story_'.$locale} }}</p>
      @include('cases.completion-facts')
      @if($case->has_public_impact)
      <section aria-label="{{ $locale === 'ar' ? 'الأثر المنشور' : 'Published impact' }}"><h2>{{ $locale === 'ar' ? 'الأثر المنشور' : 'Published impact' }}</h2><p class="impact-narrative">{{ $case->public_impact }}</p></section>
      @endif
      @include('cases.impact-action')
    </div>
  </article>
  <aside class="completion-panel panel-content completion-summary">
    @include('cases.completion-seal')
    <h2>{{ $locale === 'ar' ? 'اكتملت هذه الحملة' : 'This campaign is complete' }}</h2>
    <p>{{ $locale === 'ar' ? 'شكرًا لمساهماتكم' : 'Thank you for your support' }}</p>
    <dl class="stat-grid">
      <div><dt>{{ $locale === 'ar' ? 'تاريخ الاكتمال' : 'Completed on' }}</dt><dd>{{ $case->completed_at?->format('Y-m-d') ?? ($locale === 'ar' ? 'غير متاح' : 'Unavailable') }}</dd></div>
      <div><dt>{{ $locale === 'ar' ? 'آخر تبرع ناجح' : 'Latest successful donation' }}</dt><dd>{{ $summary['latest']?->locale($locale)->diffForHumans() ?? ($summary['count'] === 0 ? ($locale === 'ar' ? 'لا توجد تبرعات ناجحة' : 'No successful donations') : ($locale === 'ar' ? 'غير متاح' : 'Unavailable')) }}</dd></div>
      <div><dt>{{ $locale === 'ar' ? 'عدد التبرعات الناجحة' : 'Successful donations' }}</dt><dd>{{ $summary['count'] }}</dd></div>
      @if($case->has_public_impact)<div><dt>{{ $locale === 'ar' ? 'تاريخ نشر الأثر' : 'Impact published' }}</dt><dd>{{ $case->impact_published_at->format('Y-m-d') }}</dd></div>@endif
    </dl>
  </aside>
</div>
@if($suggestions->isNotEmpty())
<section class="suggestions" aria-label="{{ $locale === 'ar' ? 'حملات نشطة مقترحة' : 'Suggested active campaigns' }}"><h2>{{ $locale === 'ar' ? 'حملات نشطة مقترحة' : 'Suggested active campaigns' }}</h2><div class="campaign-grid">
  @foreach($suggestions as $suggested)@include('cases.directory-card', ['case'=>$suggested])@endforeach
</div></section>
@endif
@endsection
