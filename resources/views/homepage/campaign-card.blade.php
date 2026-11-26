@php
    $percentage = \App\Services\CampaignProgress::percentage($case->raised_amount, $case->target_amount);
    $remaining = \App\Services\DonationMoney::remaining($case);
    $currency = $locale === 'ar' ? 'ج.س' : 'SDG';
    $detailsUrl = route(\App\Services\DonationMoney::eligible($case) && config('donations.driver') === 'sandbox' ? 'donations.create' : 'cases.show', ['locale' => $locale, 'campaign' => $case->slug]);
@endphp
<article class="case-card compact-campaign" data-carousel-item data-carousel-key="{{ $case->slug }}">
  <a class="case-img-wrap" href="{{ $detailsUrl }}"><img src="{{ route('cases.image', ['locale'=>$locale, 'campaign'=>$case->slug]) }}" alt="{{ $case->{'image_alt_'.$locale} }}" loading="lazy"></a>
  <div class="compact-progress">
    <div class="compact-progress-track" role="progressbar" aria-label="{{ $locale === 'ar' ? 'تقدم الحملة' : 'Campaign progress' }}" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $percentage }}%"></span></div>
    <span class="compact-percentage"><bdi>{{ $percentage }}%</bdi></span>
  </div>
  <div class="case-body">
    <span class="compact-category">{{ $case->category->{'name_'.$locale} }}</span>
    <h3 class="case-title"><a href="{{ $detailsUrl }}">{{ $case->{'title_'.$locale} }}</a></h3>
    <dl class="compact-finances">
      <div><dt>{{ $locale === 'ar' ? 'تم جمع' : 'Raised' }}</dt><dd><bdi>{{ $case->raised_amount }} {{ $currency }}</bdi></dd></div>
      <div><dt>{{ $locale === 'ar' ? 'المتبقي' : 'Remaining' }}</dt><dd><bdi>{{ $remaining === null ? ($locale === 'ar' ? 'غير متاح' : 'Unavailable') : $remaining.' '.$currency }}</bdi></dd></div>
    </dl>
    <div class="compact-donation">@include('cases.donate')</div>
    <a class="compact-details" href="{{ $detailsUrl }}">{{ $locale === 'ar' ? 'عرض التفاصيل' : 'View details' }}</a>
  </div>
</article>
