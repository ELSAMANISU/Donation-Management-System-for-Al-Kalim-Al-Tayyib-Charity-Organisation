@extends('donations.entry-layout')
@section('content')
@php
    $ar = $locale === 'ar';
    $currency = $ar ? 'ج.س' : 'SDG';
    $remaining = \App\Services\DonationMoney::remaining($case);
    $percentage = (string) \Brick\Math\BigDecimal::of($case->raised_amount)->multipliedBy(100)->dividedBy($case->target_amount, 2, \Brick\Math\RoundingMode::HALF_UP);
@endphp
<ol class="donation-steps" aria-label="{{ $ar ? 'مراحل التبرع' : 'Donation steps' }}">
    <li aria-current="step"><span class="step-number">1</span>{{ $ar ? 'تفاصيل التبرع' : 'Donation details' }}</li>
    <li><span class="step-number">2</span>{{ $ar ? 'الدفع' : 'Payment' }}</li>
</ol>
<div class="donation-grid">
    <article class="entry-card campaign-details" aria-labelledby="campaign-title">
        <div class="campaign-image"><img src="{{ route('cases.image', ['locale'=>$locale, 'campaign'=>$case->slug]) }}" alt="{{ $case->{'image_alt_'.$locale} }}"></div>
        <div class="card-content">
            <span class="category-label">{{ $case->category->{'name_'.$locale} }}</span>
            <h1 id="campaign-title">{{ $case->{'title_'.$locale} }}</h1>
            <p class="campaign-summary">{{ $case->{'summary_'.$locale} }}</p>
            @if($case->{'story_'.$locale})<p class="campaign-story">{{ $case->{'story_'.$locale} }}</p>@endif
            <div class="progress-heading"><span>{{ $ar ? 'تقدم الحملة' : 'Campaign progress' }}</span><strong dir="ltr">{{ $percentage }}%</strong></div>
            <div class="campaign-progress" role="progressbar" aria-label="{{ $ar ? 'تقدم الحملة' : 'Campaign progress' }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percentage }}"><span style="width: {{ $percentage }}%"></span></div>
            <dl class="campaign-totals">
                <div><dt>{{ $ar ? 'المبلغ المحصل' : 'Raised' }}</dt><dd><bdi>{{ $case->raised_amount }} {{ $currency }}</bdi></dd></div>
                <div><dt>{{ $ar ? 'المبلغ المستهدف' : 'Target' }}</dt><dd><bdi>{{ $case->target_amount }} {{ $currency }}</bdi></dd></div>
                <div><dt>{{ $ar ? 'المبلغ المتبقي' : 'Remaining' }}</dt><dd><bdi>{{ $remaining }} {{ $currency }}</bdi></dd></div>
            </dl>
            <div class="donation-activity">
                <p><strong>{{ $successfulDonationCount }}</strong> {{ $ar ? 'تبرعات ناجحة' : 'Successful donations' }}</p>
                <p>@if($latestDonationAt){{ $ar ? 'آخر تبرع ناجح' : 'Latest successful donation' }}: <time datetime="{{ $latestDonationAt->toIso8601String() }}">{{ $latestDonationAt->copy()->locale($locale)->diffForHumans() }}</time>@elseif($successfulDonationCount === 0){{ $ar ? 'لا توجد تبرعات بعد' : 'No donations yet' }}@else{{ $ar ? 'وقت آخر تبرع غير متاح' : 'Latest donation time unavailable' }}@endif</p>
            </div>
        </div>
    </article>
    <section class="entry-card donation-form-card" aria-labelledby="donation-heading"><div class="card-content">
        <span class="form-eyebrow">{{ $ar ? 'ساهم في هذه الحملة' : 'Support this campaign' }}</span>
        <h2 id="donation-heading">{{ $ar ? 'اختر مبلغ التبرع' : 'Choose your donation amount' }}</h2>
        <form data-donation-entry method="post" action="{{ route('donations.store', ['locale'=>$locale, 'campaign'=>$case->slug]) }}">
            @csrf
            <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">
            <fieldset class="preset-amounts"><legend>{{ $ar ? 'اختر مبلغاً أو أدخل مبلغاً آخر' : 'Choose an amount or enter your own' }}</legend>
                <div class="preset-buttons">@foreach(['10', '15', '20'] as $preset)<button type="button" data-donation-amount="{{ $preset }}" aria-pressed="false"><bdi>{{ $preset }} {{ $currency }}</bdi></button>@endforeach</div>
            </fieldset>
            <label for="amount">{{ $ar ? 'مبلغ التبرع' : 'Donation amount' }}</label>
            <div class="amount-control"><input id="amount" name="amount" type="text" inputmode="decimal" required maxlength="19" @if($errors->any()) aria-describedby="donation-errors" @endif @error('amount') aria-invalid="true" @enderror><span>{{ $currency }}</span></div>
            @if($errors->any())<div class="error" role="alert" id="donation-errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @auth
                <input type="hidden" name="anonymous" value="0">
                <label class="anonymous-choice" for="anonymous"><input id="anonymous" name="anonymous" type="checkbox" value="1"><span>{{ $ar ? 'التبرع دون إظهار اسمي' : 'Donate anonymously' }}<small>{{ $ar ? 'يمكن للمسؤولين المخولين التعرف على الحساب.' : 'Authorized administrators can still identify the account.' }}</small></span></label>
            @endauth
            <button class="continue-button" type="submit">{{ $ar ? 'متابعة إلى الدفع' : 'Continue to payment' }} <span aria-hidden="true">{{ $ar ? '←' : '→' }}</span></button>
        </form>
    </div></section>
</div>
@endsection
