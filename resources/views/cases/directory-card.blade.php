@php
    $percentage = \App\Services\CampaignProgress::percentage($case->raised_amount, $case->target_amount);
    $remaining = \App\Services\DonationMoney::remaining($case);
    $currency = $locale === 'ar' ? 'ج.س' : 'SDG';
@endphp
<article class="case-card" data-campaign="{{ $case->slug }}">
  <a class="case-img-wrap" href="{{ route('cases.show', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">
    <img src="{{ route('cases.image', ['locale'=>$locale, 'campaign'=>$case->slug]) }}" alt="{{ $case->{'image_alt_'.$locale} }}" loading="lazy" onerror="this.onerror=null; this.hidden=true;">
  </a>
  <div class="campaign-progress" role="progressbar" aria-label="{{ $locale === 'ar' ? 'تقدم الحملة' : 'Campaign progress' }}" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $percentage }}%"></span></div>
  <div class="case-body">
    <span class="case-category">{{ $case->category->{'name_'.$locale} }}</span>
    <h2 class="case-title"><a href="{{ route('cases.show', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">{{ $case->{'title_'.$locale} }}</a></h2>
    <p class="case-summary">{{ $case->{'summary_'.$locale} }}</p>
    <div class="card-finances">
      <div class="progress-label"><span>{{ $locale === 'ar' ? 'تقدم الحملة' : 'Campaign progress' }}</span><strong>{{ $percentage }}%</strong></div>
      <dl class="case-amounts">
        <div><dt>{{ $locale === 'ar' ? 'تم جمع' : 'Raised' }}</dt><dd><bdi class="money">{{ $case->raised_amount }} {{ $currency }}</bdi></dd></div>
        <div><dt>{{ $locale === 'ar' ? 'المتبقي' : 'Remaining' }}</dt><dd><bdi class="money">{{ $remaining }} {{ $currency }}</bdi></dd></div>
      </dl>
    </div>
    <div class="case-actions">
      <a class="donate-button" data-campaign-cta href="{{ route('donations.create', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">{{ $locale === 'ar' ? 'تبرع الآن' : 'Donate now' }}</a>
      <a class="details-link" href="{{ route('donations.create', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">{{ $locale === 'ar' ? 'عرض التفاصيل' : 'View details' }}</a>
    </div>
  </div>
</article>
