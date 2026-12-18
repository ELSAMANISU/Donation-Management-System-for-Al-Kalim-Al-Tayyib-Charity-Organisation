@php
    $homeUrl = route('home.localized', ['locale' => $locale]);
    $internal = $internal ?? false;
    $directory = $internal ? route('cases.index', ['locale' => $locale]) : '#donationCases';
    $sectionBase = $internal ? $homeUrl : '';
    $primaryLinks = [
        [$homeUrl, 'Home', 'الرئيسية'],
        [$directory, 'Donation Cases', 'حالات التبرع'],
        [$sectionBase.'#services', 'How It Works', 'آلية العمل'],
        [$sectionBase.'#impactAreas', 'Categories', 'الفئات'],
        [$sectionBase.'#reviews', __('reviews.nav', [], 'en'), __('reviews.nav', [], 'ar')],
    ];
@endphp

<nav id="mainNav" class="navbar navbar-expand-lg{{ ($overHero ?? false) ? ' public-nav-over-hero' : '' }}" aria-label="{{ $locale === 'ar' ? 'التنقل الرئيسي' : 'Main navigation' }}">
  <div class="container-fluid public-nav-inner">
    <a class="navbar-brand" href="{{ $homeUrl }}">
      @include('homepage.footer-icon', ['symbol' => 'plant', 'handId' => 'nav-hand'])
      <span class="brand-copy">
        <span class="brand-main" data-en="Al-Kalim Al-Tayyib Donation Platform" data-ar="جمعية الكلم الطيب الخيرية">{{ $locale === 'ar' ? 'جمعية الكلم الطيب الخيرية' : 'Al-Kalim Al-Tayyib Donation Platform' }}</span>
        <span class="brand-sub" data-en="For Good &amp; Giving" data-ar="للخير والعطاء">{{ $locale === 'ar' ? 'للخير والعطاء' : 'For Good & Giving' }}</span>
      </span>
    </a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="{{ $locale === 'ar' ? 'قائمة التنقل' : 'Toggle navigation' }}">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <span class="public-nav-indicator" aria-hidden="true" hidden></span>
      <ul class="navbar-nav public-nav-links">
        @foreach ($primaryLinks as [$url, $english, $arabic])
          <li class="nav-item">
            <a class="nav-link public-nav-control" href="{{ $url }}" data-nav-target="{{ $internal ? ($loop->index === 1 ? '' : $url) : ($loop->first ? '' : $url) }}">
              <span data-en="{{ $english }}" data-ar="{{ $arabic }}">{{ $locale === 'ar' ? $arabic : $english }}</span>
            </a>
          </li>
        @endforeach
      </ul>

      <div class="public-nav-actions">
        @guest
          <a class="public-nav-control" href="{{ route('login') }}">
            <span data-en="Login" data-ar="تسجيل الدخول">{{ $locale === 'ar' ? 'تسجيل الدخول' : 'Login' }}</span>
          </a>
          <a class="public-nav-control" href="{{ route('register') }}">
            <span data-en="Register" data-ar="إنشاء حساب">{{ $locale === 'ar' ? 'إنشاء حساب' : 'Register' }}</span>
          </a>
        @endguest

        <div class="lang-switcher" role="group" aria-label="{{ $locale === 'ar' ? 'اللغة' : 'Language' }}">
          @include('homepage.navigation-icon', ['icon' => 'globe'])
          @if($internal)
            @foreach(['en' => 'EN', 'ar' => 'العربية'] as $language => $label)
              <a class="lang-btn{{ $locale === $language ? ' active' : '' }}" href="{{ route(request()->route()->getName(), ['locale' => $language] + $parameters) }}" lang="{{ $language }}" aria-label="{{ $language === 'en' ? 'English' : 'العربية' }}">{{ $label }}</a>
            @endforeach
          @else
          <button class="lang-btn{{ $locale === 'en' ? ' active' : '' }}" type="button" id="btnEN" onclick="setLang('en')" lang="en" aria-label="English" aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}">EN</button>
          <button class="lang-btn{{ $locale === 'ar' ? ' active' : '' }}" type="button" id="btnAR" onclick="setLang('ar')" lang="ar" aria-pressed="{{ $locale === 'ar' ? 'true' : 'false' }}">العربية</button>
          @endif
        </div>

        @auth
          <button class="btn-user-menu public-nav-control" type="button"
                  data-bs-toggle="offcanvas" data-bs-target="#userSidebar"
                  aria-controls="userSidebar">
            <bdi class="user-name-label">{{ Auth::user()->name }}</bdi>
            @include('homepage.navigation-icon', ['icon' => 'chevron-down'])
          </button>
        @endauth
        <a href="{{ $directory }}" class="public-nav-control">
          <span data-en="Donate Now" data-ar="تبرع الآن">{{ $locale === 'ar' ? 'تبرع الآن' : 'Donate Now' }}</span>
        </a>
      </div>
    </div>
  </div>
</nav>
