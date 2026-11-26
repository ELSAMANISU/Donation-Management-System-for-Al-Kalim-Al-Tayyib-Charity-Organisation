@if($case->has_public_impact)
<a class="donate-button" href="{{ route('cases.impact', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">{{ $locale === 'ar' ? 'استعراض تقرير الأثر' : 'View impact report' }}</a>
@else
<p class="impact-pending">{{ $locale === 'ar' ? 'تقرير الأثر قيد الإعداد' : 'Impact report in preparation' }}</p>
@endif
