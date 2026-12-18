<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" id="htmlRoot">
<head>
  <meta charset="UTF-8"/>
  <link rel="preload" as="image" href="{{ asset('images/hero/education.webp') }}" fetchpriority="high">
  <link rel="stylesheet" href="{{ asset('css/homepage-hero.css') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</title>

  <!-- ═══════════════════════════════════════════════
       BOOTSTRAP 5.3 — loaded dynamically via JS
       (LTR default; JS swaps to RTL build when Arabic)
  ═══════════════════════════════════════════════ -->
  <link id="bootstrapCSS"
        rel="stylesheet"
        href="{{ $locale === 'ar' ? 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css' : 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' }}"/>

  <!-- FONT AWESOME 6 -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

  <!-- GOOGLE FONTS: Montserrat (EN) + Cairo + Amiri (AR) -->
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@300;400;600;700;900&family=Montserrat:wght@300;400;600;700;900&display=swap"
        rel="stylesheet"/>

  <style>
    /* ╔══════════════════════════════════════╗
       ║         CSS CUSTOM PROPERTIES        ║
       ╚══════════════════════════════════════╝ */
    :root {
      --primary:       #63C1E7;
      --primary-dark:  #3a9dc7;
      --accent:        #F4773F;
      --accent-dark:   #d4611a;
      --navy:          #0d2b45;
      --navy-light:    #163d60;
      --light-gray:    #f5f7fa;
      --mid-gray:      #e2e8f0;
      --text-dark:     #1a2533;
      --text-muted:    #6b7a90;
      --white:         #ffffff;

      /* Typography — swapped by JS */
      --font-main:    'Montserrat', sans-serif;
      --font-display: 'Montserrat', sans-serif;
    }

    /* Arabic font override — applied to <html> when lang=ar */
    html[lang="ar"] {
      --font-main:    'Cairo', sans-serif;
      --font-display: 'Amiri', serif;
    }

    /* ╔══════════════════════════════════════╗
       ║              GLOBAL RESET            ║
       ╚══════════════════════════════════════╝ */
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font-main);
      color: var(--text-dark);
      background: var(--white);
      overflow-x: hidden;
      transition: font-family 0.3s;
    }
    h1,h2,h3,h4,h5,h6 { font-family: var(--font-main); font-weight: 700; }
    a { text-decoration: none; }

    /* Smooth language transition */
    body * { transition: font-family 0.2s; }

    /* ╔══════════════════════════════════════╗
       ║           SECTION COMMON             ║
       ╚══════════════════════════════════════╝ */
    .section-label {
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--primary-dark);
      text-transform: uppercase;
      margin-bottom: 6px;
    }
    html[lang="ar"] .section-label { letter-spacing: 0; font-size: 0.82rem; }
    .section-title {
      font-size: clamp(1.6rem, 3vw, 2.3rem);
      font-weight: 900;
      color: var(--navy);
      margin-bottom: 6px;
    }
    .section-divider {
      width: 52px; height: 4px;
      background: linear-gradient(90deg, var(--accent), var(--primary));
      border-radius: 4px;
      margin: 0 auto 14px;
    }

    /* ╔══════════════════════════════════════╗
       ║          DONATION CASES              ║
       ╚══════════════════════════════════════╝ */
    #donationCases {
      background: var(--light-gray);
      padding: 80px 0;
    }
    .cases-scroll-wrapper {
      overflow-x: auto;
      padding: 10px 4px 22px;
      scrollbar-width: none;
    }
    .cases-scroll-wrapper::-webkit-scrollbar { display: none; }
    .cases-row { display: flex; gap: 22px; width: max-content; margin-inline: auto; }

    .case-card {
      background: var(--white);
      border-radius: 18px;
      overflow: hidden;
      width: 295px;
      flex-shrink: 0;
      box-shadow: 0 4px 24px rgba(0,0,0,0.07);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .case-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 14px 40px rgba(0,0,0,0.12);
    }
    .case-img-wrap {
      display: block;
      position: relative;
      height: 178px;
      overflow: hidden;
    }
    .case-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.5s;
    }
    .case-card:hover .case-img-wrap img { transform: scale(1.06); }
    .case-icon-badge {
      position: absolute;
      bottom: -20px;
      right: 18px;
      width: 44px; height: 44px;
      background: var(--accent);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: var(--white);
      font-size: 1.05rem;
      box-shadow: 0 4px 14px rgba(242,124,49,0.42);
      z-index: 2;
    }
    html[dir="ltr"] .case-icon-badge { right: auto; left: 18px; }
    .case-tag {
      position: absolute;
      top: 12px; right: 12px;
      background: var(--primary);
      color: var(--white);
      font-size: 0.7rem;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 100px;
      letter-spacing: 0.5px;
    }
    html[dir="ltr"] .case-tag { right: auto; left: 12px; }
    .case-body { padding: 30px 18px 18px; }
    .case-title { font-size: 0.97rem; font-weight: 700; color: var(--navy); margin-bottom: 10px; }
    .case-progress-label, #donationCases .progress-label {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.73rem;
      color: var(--text-muted);
      margin-bottom: 5px;
    }
    .case-progress-label .pct, #donationCases .progress-label > span:last-child { color: var(--accent); font-weight: 700; white-space: nowrap; }
    #donationCases .case-body > p[role="status"] { color: var(--text-muted); font-size: 0.8rem; margin-bottom: 14px; text-align: start; }
    #donationCases .case-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .progress {
      height: 7px;
      border-radius: 10px;
      background: var(--mid-gray);
      margin-bottom: 13px;
      overflow: visible;
    }
    .progress-bar {
      background: linear-gradient(90deg, var(--accent), #f5a55a);
      border-radius: 10px;
      position: relative;
      transition: width 1.2s ease;
    }
    .progress-bar::after {
      content: '';
      position: absolute;
      left: -5px; top: 50%;
      transform: translateY(-50%);
      width: 14px; height: 14px;
      background: var(--accent);
      border-radius: 50%;
      border: 2px solid var(--white);
      box-shadow: 0 0 0 3px rgba(242,124,49,0.22);
    }
    html[dir="ltr"] .progress-bar::after { left: auto; right: -5px; }
    .case-meta {
      display: flex;
      gap: 10px;
      font-size: 0.73rem;
      color: var(--text-muted);
      margin-bottom: 14px;
      flex-wrap: wrap;
    }
    .case-meta span { display: flex; align-items: center; gap: 4px; }
    .case-meta strong { color: var(--navy); font-weight: 700; }
    .btn-details, .btn-case {
      display: inline-block;
      background: var(--accent);
      color: var(--white);
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-family: var(--font-main);
      font-weight: 700;
      font-size: 0.8rem;
      cursor: pointer;
      transition: all 0.25s;
      white-space: nowrap;
    }
    .btn-case:hover { background: var(--accent-dark); transform: scale(1.04); }

    /* ╔══════════════════════════════════════╗
       ║              SERVICES                ║
       ╚══════════════════════════════════════╝ */
    #services { background: var(--light-gray); padding: 80px 0; }
    .service-card {
      background: var(--white);
      border-radius: 16px;
      padding: 36px 22px;
      text-align: center;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      border: 1.5px solid transparent;
      transition: all 0.3s;
      height: 100%;
    }
    .service-card:hover {
      border-color: var(--primary);
      transform: translateY(-5px);
      box-shadow: 0 10px 32px rgba(99,193,231,0.18);
    }
    .service-icon {
      width: 68px; height: 68px;
      border-radius: 18px;
      background: linear-gradient(135deg, rgba(99,193,231,0.12), rgba(99,193,231,0.22));
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 18px;
      font-size: 1.75rem;
      color: var(--primary-dark);
      transition: all 0.3s;
    }
    .service-card:hover .service-icon {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: var(--white);
    }
    .service-title { font-size: 1rem; font-weight: 700; color: var(--navy); margin-bottom: 9px; }
    .service-desc { font-size: 0.83rem; color: var(--text-muted); line-height: 1.72; }
    .service-link {
      display: inline-flex; align-items: center; gap: 6px;
      font-size: 0.8rem; font-weight: 700;
      color: var(--accent); margin-top: 14px;
      transition: gap 0.2s;
    }
    .service-link:hover { gap: 10px; color: var(--accent-dark); }

    /* ╔══════════════════════════════════════╗
       ║           BACK TO TOP BTN            ║
       ╚══════════════════════════════════════╝ */
    #backToTop {
      position: fixed;
      bottom: 28px; left: 28px;
      width: 46px; height: 46px;
      background: var(--accent);
      color: var(--white);
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      cursor: pointer;
      box-shadow: 0 4px 18px rgba(242,124,49,0.42);
      opacity: 0;
      pointer-events: none;
      transition: all 0.3s;
      z-index: 999;
    }
    #backToTop.visible { opacity: 1; pointer-events: all; }
    #backToTop:hover { background: var(--accent-dark); transform: translateY(-3px); }


    /* ╔══════════════════════════════════════╗
       ║           RESPONSIVE                 ║
       ╚══════════════════════════════════════╝ */
    @media (max-width: 767px) {
    }
    @media (max-width: 480px) {
      .case-card { width: 268px; }
    }
    /* Desktop homepage carousels; unenhanced content keeps its existing layout. */
    #impactAreas .homepage-carousel, #donationCases .homepage-carousel { position: relative; min-width: 0; }
    #impactAreas [hidden], #donationCases [hidden] { display: none !important; }
    #impactAreas .homepage-carousel-arrow, #donationCases .homepage-carousel-arrow {
      position: absolute; top: 45%; width: 36px; height: 44px; z-index: 2;
      border: 0; border-radius: 12px; background: var(--primary); color: var(--navy);
      font-size: 30px; line-height: 1; box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    #impactAreas .carousel-previous, #donationCases .carousel-previous { inset-inline-start: 0; }
    #impactAreas .carousel-next, #donationCases .carousel-next { inset-inline-end: 0; }
    #impactAreas .homepage-carousel-arrow:disabled, #donationCases .homepage-carousel-arrow:disabled { opacity: 0.4; cursor: default; }
    #impactAreas .homepage-carousel-arrow:focus-visible, #donationCases .homepage-carousel-arrow:focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; }
    #impactAreas .homepage-carousel-status, #donationCases .homepage-carousel-status { text-align: center; color: var(--text-muted); font-size: 0.85rem; }
    @media (min-width: 1200px) {
      #impactAreas .has-controls, #donationCases .has-controls { padding-inline: 48px; }
      #donationCases .is-enhanced .case-body { overflow-wrap: anywhere; }
    }
  </style>
  @include('homepage.layout-styles')
  <link rel="stylesheet" href="{{ asset('css/homepage-categories.css') }}">
  <link rel="stylesheet" href="{{ asset('css/public-navigation.css') }}">
  @include('homepage.reveal')
  <link rel="stylesheet" href="{{ asset('css/homepage-mission.css') }}">
  <link rel="stylesheet" href="{{ asset('css/reviews.css') }}">
  <link rel="stylesheet" href="{{ asset('css/homepage-footer.css') }}">
</head>

<body>

<!-- ═══════════════════════════════════════
     SECTION: NAVBAR
═══════════════════════════════════════ -->
@include('homepage.navigation', ['overHero' => true])

@include('homepage.sidebar')

<!-- ═══════════════════════════════════════
     SECTION: HERO SLIDER
═══════════════════════════════════════ -->
@include('homepage.hero')
<section id="platformMessage" aria-label="{{ $locale === 'ar' ? 'رسالتنا' : 'Our message' }}"><div class="container"><p>{{ $locale === 'ar' ? 'معًا نحوّل العطاء إلى أثر واضح' : 'Together, we turn giving into visible impact.' }}</p></div></section>


<!-- ═══════════════════════════════════════
     SECTION: DONATION CASES
═══════════════════════════════════════ -->
<section id="donationCases">
  <div class="container">

    <div class="text-center section-intro">
      <p class="section-label"
         data-en="Explore assistance campaigns"
         data-ar="استعرض حملات المساعدة">{{ $locale === 'ar' ? 'استعرض حملات المساعدة' : 'Explore assistance campaigns' }}</p>
      <h2 class="section-title"
          data-en="Donation Cases"
          data-ar="حالات التبرع">{{ $locale === 'ar' ? 'حالات التبرع' : 'Donation Cases' }}</h2>
      <div class="section-divider"></div>
      <p class="text-muted"
         data-en="View published campaign information and progress before making a simulated donation."
         data-ar="استعرض معلومات الحملات المنشورة وتقدمها قبل تقديم تبرع تجريبي.">
        {{ $locale === 'ar' ? 'استعرض معلومات الحملات المنشورة وتقدمها قبل تقديم تبرع تجريبي.' : 'View published campaign information and progress before making a simulated donation.' }}
      </p>
    </div>

    <div class="homepage-carousel" data-home-carousel data-page-size="4" data-wide-page-size="5" data-step="1" data-batch-size="20" data-batch-url="{{ route('home.campaigns.batch', ['locale' => $locale]) }}" data-next-cursor="{{ $campaignCursor ?? '' }}" role="region" aria-roledescription="{{ $locale === 'ar' ? 'عرض شرائح' : 'carousel' }}" aria-label="{{ $locale === 'ar' ? 'الحملات' : 'Campaigns' }}">
      @include('homepage-carousel-controls', ['track' => 'homepage-campaign-track'])
      <p class="homepage-carousel-status" data-carousel-status hidden role="status" aria-live="polite" aria-atomic="true" data-loading-text="{{ $locale === 'ar' ? 'جارٍ التحميل…' : 'Loading…' }}" data-error-text="{{ $locale === 'ar' ? 'تعذر التحميل. اضغط التالي للمحاولة مجدداً.' : 'Could not load more. Select Next to retry.' }}"></p>
    <div class="cases-scroll-wrapper">
      <span class="visually-hidden" data-carousel-position hidden aria-live="polite"></span>
      <div class="cases-row" id="homepage-campaign-track" data-carousel-track>

        @forelse($cases as $case)
        @include('homepage.campaign-card')
        @empty
        <p role="status">{{ $locale === 'ar' ? 'لا توجد حملات منشورة حالياً.' : 'No published Campaigns at the moment.' }}</p>
        @endforelse
      </div><!-- /.cases-row -->
    </div><!-- /.cases-scroll-wrapper -->
    </div>
    <div class="text-center campaigns-directory-action"><a class="btn-details" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'عرض جميع الحملات' : 'View all campaigns' }}</a></div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SECTION: PUBLISHED IMPACT
═══════════════════════════════════════ -->
<section id="publishedImpact" aria-labelledby="published-impact-title">
  <div class="impact-banner-content">
    <div>
      <h2 id="published-impact-title">{{ $locale === 'ar' ? 'أثر العطاء' : 'The Impact of Giving' }}</h2>
      <p>{{ $locale === 'ar' ? 'عطاؤك يصنع الفرق ويزرع الأمل في نفوس المحتاجين.' : 'Your generosity makes a difference and brings hope to those who need it most.' }}</p>
      <a class="btn-details" href="{{ route('cases.index', ['locale' => $locale, 'status' => 'completed']) }}">{{ $locale === 'ar' ? 'استعرض أثر التبرعات' : 'View published impact' }}</a>
    </div>
  </div>
    <img src="{{ asset('impact-seedling.webp') }}" alt="" loading="lazy" width="1100" height="550">

</section>


<!-- ═══════════════════════════════════════
     SECTION: IMPACT AREAS GRID
═══════════════════════════════════════ -->
<section id="impactAreas">
  <div class="container">
    <div class="text-center section-intro">
      <h2>{{ __('homepage_categories.heading', [], $locale) }}</h2>
      <p>{{ __('homepage_categories.intro', [], $locale) }}</p>
    </div>
    <div class="homepage-carousel" data-home-carousel data-page-size="8" data-step="8" data-batch-size="8" data-batch-url="{{ route('home.categories.batch', ['locale' => $locale]) }}" data-next-cursor="{{ $categoryCursor ?? '' }}" role="region" aria-roledescription="{{ $locale === 'ar' ? 'عرض شرائح' : 'carousel' }}" aria-label="{{ __('homepage_categories.heading', [], $locale) }}">
      @include('homepage-carousel-controls', ['track' => 'homepage-category-track'])
      <p class="homepage-carousel-status" data-carousel-status hidden role="status" aria-live="polite" aria-atomic="true" data-loading-text="{{ $locale === 'ar' ? 'جارٍ التحميل…' : 'Loading…' }}" data-error-text="{{ $locale === 'ar' ? 'تعذر التحميل. اضغط التالي للمحاولة مجدداً.' : 'Could not load more. Select Next to retry.' }}"></p>
    <div class="impact-grid" id="homepage-category-track" data-carousel-track>
      @forelse($categories ?? [] as $category)
      @include('homepage.category-card')
      @empty
      <a class="btn-details" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
      @endforelse
    </div>
    </div>
  </div>
</section>


@include('homepage.mission')
@include('homepage.reviews')

<section id="services">
  <div class="container">
    <div class="text-center section-intro">
      <p class="section-label">{{ $locale === 'ar' ? 'خطوة بخطوة' : 'Step by step' }}</p>
      <h2 class="section-title">{{ $locale === 'ar' ? 'كيف تعمل المنصة؟' : 'How the Platform Works' }}</h2>
      <div class="section-divider"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4 col-sm-6 fade-up">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></div>
          <h5 class="service-title">{{ $locale === 'ar' ? 'استعرض حملات المساعدة' : 'Explore assistance campaigns' }}</h5>
          <p class="service-desc">{{ $locale === 'ar' ? 'استعرض حملات المساعدة المنشورة وتابع تقدمها.' : 'View published assistance campaigns and follow their progress.' }}</p>
          <a class="service-link" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns' }}</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 fade-up">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i></div>
          <h5 class="service-title">{{ $locale === 'ar' ? 'قدّم تبرعًا' : 'Make a donation' }}</h5>
          <p class="service-desc">{{ $locale === 'ar' ? 'اختر حملة متاحة وقدّم تبرعًا عبر مسار الدفع التجريبي.' : 'Choose an available campaign and enter a donation through the simulated payment flow.' }}</p>
          <a class="service-link" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'اختر حملة' : 'Choose a campaign' }}</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 fade-up">
        <div class="service-card">
          <div class="service-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></div>
          <h5 class="service-title">{{ $locale === 'ar' ? 'تابع التقدم والأثر المنشور' : 'Follow progress and published impact' }}</h5>
          <p class="service-desc">{{ $locale === 'ar' ? 'تابع تقدم الحملات واطّلع على تحديثات الأثر المراجعة عندما ينشرها المسؤولون.' : 'Follow campaign progress and view reviewed impact updates when administrators publish them.' }}</p>
          <a class="service-link" href="{{ route('cases.index', ['locale' => $locale]) }}">{{ $locale === 'ar' ? 'تابع الحملات' : 'Follow campaigns' }}</a>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SECTION: FOOTER
═══════════════════════════════════════ -->
@include('homepage.footer')

<!-- Back to Top -->
<button id="backToTop" onclick="window.scrollTo({top:0,behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'})" title="{{ $locale === 'ar' ? 'العودة إلى الأعلى' : 'Back to top' }}">
  <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ════════════════════════════════════════════════════════════
   LANGUAGE SWITCHER ENGINE
   - Swaps Bootstrap CSS (LTR <-> RTL)
   - Toggles html[lang] and html[dir]
   - Updates all [data-en] / [data-ar] text nodes
   - Swaps input placeholders
   - Persists choice to localStorage
════════════════════════════════════════════════════════════ */

const BOOTSTRAP_LTR = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
const BOOTSTRAP_RTL = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css';

let currentLang = @json($locale);

function setLang(lang) {
  if (lang !== @json($locale)) { window.location.assign('/' + lang); return; }
  currentLang = lang;
  try { localStorage.setItem('alkLang', lang); } catch { /* Storage is optional. */ }

  const html = document.getElementById('htmlRoot');
  const bsCSS = document.getElementById('bootstrapCSS');

  // 1. Update <html> attributes
  html.setAttribute('lang', lang);
  html.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');

  // 2. Swap Bootstrap CSS for RTL/LTR
  bsCSS.href = lang === 'ar' ? BOOTSTRAP_RTL : BOOTSTRAP_LTR;

  // 3. Update all translatable text elements
  document.querySelectorAll('[data-en], [data-ar]').forEach(el => {
    const val = el.getAttribute('data-' + lang);
    if (val !== null) {
      // Use innerHTML for elements that may contain HTML tags
      el.innerHTML = val;
    }
  });

  // 4. Swap input placeholders
  document.querySelectorAll('[data-en-placeholder]').forEach(el => {
    el.placeholder = el.getAttribute('data-' + lang + '-placeholder') || '';
  });

  // 5. Update lang switcher button states
  document.getElementById('btnEN').classList.toggle('active', lang === 'en');
  document.getElementById('btnAR').classList.toggle('active', lang === 'ar');
}

// ════════════════════════════════════════════════════════════
// NAVBAR: Scroll behaviour
// ════════════════════════════════════════════════════════════
window.addEventListener('scroll', () => {
  document.getElementById('backToTop').classList.toggle('visible', window.scrollY > 420);
}, { passive: true });

// ════════════════════════════════════════════════════════════
// INIT: Apply persisted language on page load
// ════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
  // Small delay so Bootstrap CSS can parse first
  setTimeout(() => setLang(currentLang), 60);
});
</script>

<script src="{{ asset('js/homepage-carousels.js') }}" defer></script>
<script src="{{ asset('js/homepage-hero.js') }}" defer></script>
<script src="{{ asset('js/public-navigation.js') }}" defer></script>
</body>
</html>
