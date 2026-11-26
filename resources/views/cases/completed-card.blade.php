@php
    $target = \App\Services\ReportMoney::stored((string) $case->getRawOriginal('target_amount'));
    $raised = \App\Services\ReportMoney::stored((string) $case->getRawOriginal('raised_amount'));
    $balanced = $target !== null && $target !== '0.00' && $target === $raised;
@endphp
<article class="case-card" data-campaign="{{ $case->slug }}">
  <div class="completed-image">
    <a class="case-img-wrap" href="{{ route('cases.show', ['locale'=>$locale, 'campaign'=>$case->slug]) }}"><img src="{{ route('cases.image', ['locale'=>$locale, 'campaign'=>$case->slug]) }}" alt="{{ $case->{'image_alt_'.$locale} }}" loading="lazy" onerror="this.onerror=null; this.hidden=true;"></a>
    @include('cases.completion-seal')
  </div>
  @if($balanced)<div class="campaign-progress" role="progressbar" aria-label="{{ $locale === 'ar' ? 'تقدم الحملة' : 'Campaign progress' }}" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"><span style="width:100%"></span></div>@endif
  <div class="case-body">
    <span class="case-category">{{ $case->category->{'name_'.$locale} }}</span>
    <h2 class="case-title">{{ $case->{'title_'.$locale} }}</h2>
    <dl class="completion-meta">
      <div><dt>{{ $locale === 'ar' ? 'مرجع الحملة' : 'Campaign reference' }}</dt><dd><bdi>{{ $case->slug }}</bdi></dd></div>
      <div><dt>{{ $locale === 'ar' ? 'تاريخ الاكتمال' : 'Completed on' }}</dt><dd>{{ $case->completed_at->format('Y-m-d') }}</dd></div>
    </dl>
    <p class="completion-progress">{{ $balanced ? '100%' : ($locale === 'ar' ? 'الأرقام المالية غير متاحة' : 'Financial figures unavailable') }}</p>
    <div class="case-actions">
      @include('cases.impact-action')
      <a class="details-link" href="{{ route('cases.show', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">{{ $locale === 'ar' ? 'عرض التفاصيل' : 'View details' }}</a>
    </div>
  </div>
</article>
