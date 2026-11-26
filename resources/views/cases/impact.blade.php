@extends('cases.completion-layout')
@section('title', $locale === 'ar' ? 'تقرير الأثر' : 'Impact Report')
@section('head')
<link rel="canonical" href="{{ route('cases.impact', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">
<script type="module" src="{{ asset('js/impact-report.js') }}"></script>
@include('cases.impact-styles')
@endsection
@section('content')
<nav class="report-breadcrumbs no-print" aria-label="{{ $locale === 'ar' ? 'مسار التنقل' : 'Breadcrumbs' }}"><ol>
<li><a href="{{ route('home.localized', ['locale'=>$locale]) }}">{{ $locale === 'ar' ? 'الرئيسية' : 'Home' }}</a></li>
<li><a href="{{ route('cases.index', ['locale'=>$locale]) }}">{{ $locale === 'ar' ? 'الحملات' : 'Campaigns' }}</a></li>
<li><a href="{{ route('cases.index', ['locale'=>$locale, 'status'=>'completed']) }}">{{ $locale === 'ar' ? 'الحملات المكتملة' : 'Completed campaigns' }}</a></li>
<li><a href="{{ route('cases.show', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">{{ $case->{'title_'.$locale} }}</a></li>
<li aria-current="page">{{ $locale === 'ar' ? 'تقرير الأثر' : 'Impact report' }}</li>
</ol></nav>
<article class="report-card formal-report">
  <header class="formal-report-header">
    <div class="formal-brand">{{ config('app.public_brand.'.$locale) }}</div>
    <h1>{{ $locale === 'ar' ? 'تقرير الأثر' : 'Impact Report' }}</h1>
    <p class="formal-date">{{ $locale === 'ar' ? 'تاريخ التقرير' : 'Report date' }}<time datetime="{{ $case->impact_published_at->toIso8601String() }}">{{ $case->impact_published_at->format('Y-m-d') }}</time></p>
  </header>
  <div class="formal-thanks"><p>{{ $locale === 'ar' ? 'شكرًا لعطائكم' : 'Thank you for your support' }}</p><p>{{ $locale === 'ar' ? 'اكتملت هذه الحملة بفضل مساهماتكم' : 'This campaign was completed with your contributions' }}</p></div>
  <section class="formal-impact" aria-labelledby="impact-summary">
    <h2 id="impact-summary">{{ $locale === 'ar' ? 'ملخص الأثر' : 'Impact summary' }}</h2>
    <h3>{{ $case->{'title_'.$locale} }}</h3>
    <p class="impact-narrative">{{ $case->public_impact }}</p>
  </section>
  @include('cases.impact-tables')
<div class="report-tools formal-actions" data-impact-tools data-report-url="{{ route('cases.impact', ['locale'=>$locale, 'campaign'=>$case->slug]) }}" data-success="{{ $locale === 'ar' ? 'تمت مشاركة رابط التقرير أو نسخه.' : 'Report link shared or copied.' }}" data-failure="{{ $locale === 'ar' ? 'تعذر نسخ الرابط. استخدم أمر المشاركة في المتصفح.' : 'Could not copy the link. Use the browser Share command.' }}">
  <button type="button" data-share-report hidden>{{ $locale === 'ar' ? 'مشاركة التقرير' : 'Share report' }}</button>
  <button type="button" data-print-report hidden>{{ $locale === 'ar' ? 'طباعة أو حفظ التقرير' : 'Print or save report' }}</button>
  <p class="feedback" role="status" aria-live="polite" data-report-feedback></p>
  <noscript><p>{{ $locale === 'ar' ? 'استخدم أمر المشاركة أو الطباعة في المتصفح لمشاركة التقرير أو حفظه بصيغة PDF.' : 'Use the browser Share or Print command to share the report or save as PDF.' }}</p></noscript>
</div>
</article>
@endsection
