@auth
<!-- ═══════════════════════════════════════
     USER SIDEBAR (authenticated users)
═══════════════════════════════════════ -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="userSidebar" aria-labelledby="userSidebarLabel">
  <!-- Sidebar Header -->
  <div class="sidebar-header">
    <div class="sidebar-avatar">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
    <div class="sidebar-user-name" id="userSidebarLabel">{{ Auth::user()->name }}</div>
    <div class="sidebar-user-email">{{ Auth::user()->email }}</div>
    <button type="button" class="sidebar-close-btn" data-bs-dismiss="offcanvas" aria-label="{{ $locale === 'ar' ? 'إغلاق' : 'Close' }}">
      @include('homepage.navigation-icon', ['icon' => 'close'])
    </button>
  </div>

  <!-- Sidebar Navigation -->
  <ul class="sidebar-nav-list">
    <li>
      <a href="{{ route('donations.index', ['locale'=>$locale]) }}">@include('homepage.navigation-icon', ['icon' => 'hand-heart'])<span data-en="My Donations" data-ar="تبرعاتي">{{ $locale === 'ar' ? 'تبرعاتي' : 'My Donations' }}</span>
      </a>
    </li>
    @can('viewAny', \App\Models\HelpApplication::class)
    <li>
      <a href="{{ route('help-applications.index') }}">
        @include('homepage.navigation-icon', ['icon' => 'document'])
        <span data-en="My Help Application" data-ar="طلب المساعدة الخاص بي">{{ $locale === 'ar' ? 'طلب المساعدة الخاص بي' : 'My Help Application' }}</span>
      </a>
    </li>
    @endcan
    <li>
      <a href="{{ route('profile.edit') }}">
        @include('homepage.navigation-icon', ['icon' => 'circle-user'])
        <span data-en="Profile" data-ar="الملف الشخصي">{{ $locale === 'ar' ? 'الملف الشخصي' : 'Profile' }}</span>
      </a>
    </li>
    <li><hr class="sidebar-divider"></li>
    <li class="sidebar-logout-item">
      <form method="POST" action="{{ route('logout') }}" id="sidebar-logout-form">
        @csrf
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
          @include('homepage.navigation-icon', ['icon' => 'log-out'])
          <span data-en="Logout" data-ar="تسجيل الخروج">{{ $locale === 'ar' ? 'تسجيل الخروج' : 'Logout' }}</span>
        </a>
      </form>
    </li>
  </ul>
</div>
@endauth
