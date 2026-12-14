<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        @if ($accountShell)
                            <span class="profile-brand">{{ __('account_profile.brand') }}</span>
                        @else
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        @endif
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" :aria-current="$personalPage && request()->routeIs('dashboard') ? 'page' : null">
                        {{ $accountShell ? __('account_profile.dashboard') : __('Dashboard') }}
                    </x-nav-link>
                    @can('viewAny', \App\Models\HelpApplication::class)
                        <x-nav-link :href="route('help-applications.index')" :active="request()->routeIs('help-applications.*')" :aria-current="$personalPage && request()->routeIs('help-applications.index') ? 'page' : null">
                            @if ($accountShell) {{ __('account_profile.help') }} @else My Help Application / <span lang="ar" dir="rtl">طلب المساعدة الخاص بي</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('viewAny', \App\Models\User::class)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            @if ($accountShell) {{ __('account_profile.admin_dashboard') }} @else Administration Dashboard / <span lang="ar" dir="rtl">لوحة الإدارة</span> @endif
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            @if ($accountShell) {{ __('account_profile.users') }} @else Users / <span lang="ar" dir="rtl">المستخدمون</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('reviewPendingAny', \App\Models\HelpApplication::class)
                        <x-nav-link :href="route('admin.help-applications.index')" :active="request()->routeIs('admin.help-applications.index', 'admin.help-applications.show', 'admin.help-applications.start-review')">
                            @if ($accountShell) {{ __('account_profile.applications') }} @else Help Applications / <span lang="ar" dir="rtl">طلبات المساعدة</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('reviewInProgressAny', \App\Models\HelpApplication::class)
                        <x-nav-link :href="route('admin.help-applications.in-review.index')" :active="request()->routeIs('admin.help-applications.in-review.*')">
                            @if ($accountShell) {{ __('account_profile.in_review') }} @else In-review Applications / <span lang="ar" dir="rtl">الطلبات قيد المراجعة</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('viewDecidedAny', \App\Models\HelpApplication::class)
                        <x-nav-link :href="route('admin.help-applications.decided.index')" :active="request()->routeIs('admin.help-applications.decided.*')">
                            @if ($accountShell) {{ __('account_profile.decided') }} @else Decided Applications / <span lang="ar" dir="rtl">الطلبات المحسومة</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('viewAny', \App\Models\Category::class)
                        <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                            @if ($accountShell) {{ __('account_profile.categories') }} @else Categories / <span lang="ar" dir="rtl">الفئات</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('viewAny', \App\Models\Campaign::class)
                        <x-nav-link :href="route('admin.campaigns.index')" :active="request()->routeIs('admin.campaigns.*')">
                            @if ($accountShell) {{ __('account_profile.campaigns') }} @else Campaigns / <span lang="ar" dir="rtl">الحملات</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('viewReports')
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                            @if ($accountShell) {{ __('account_profile.reports') }} @else Reports / <span lang="ar" dir="rtl">التقارير</span> @endif
                        </x-nav-link>
                    @endcan
                    @can('manageAdministrators', \App\Models\User::class)
                        <x-nav-link :href="route('admin.administrators.index')" :active="request()->routeIs('admin.administrators.*')">
                            @if ($accountShell) {{ __('account_profile.administrators') }} @else Administrators / <span lang="ar" dir="rtl">المسؤولون</span> @endif
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @can('viewAny', \App\Models\HelpApplication::class)
                            <x-dropdown-link :href="route('help-applications.index')">
                                @if ($accountShell) {{ __('account_profile.help') }} @else My Help Application / <span lang="ar" dir="rtl">طلب المساعدة الخاص بي</span> @endif
                            </x-dropdown-link>
                        @endcan
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ $accountShell ? __('account_profile.title') : __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ $accountShell ? __('account_profile.logout') : __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @if ($accountShell) aria-label="{{ __('account_profile.toggle_navigation') }}" x-bind:aria-expanded="open.toString()" @endif @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" :aria-current="$personalPage && request()->routeIs('dashboard') ? 'page' : null">
                {{ $accountShell ? __('account_profile.dashboard') : __('Dashboard') }}
            </x-responsive-nav-link>
            @can('viewAny', \App\Models\HelpApplication::class)
                <x-responsive-nav-link :href="route('help-applications.index')" :active="request()->routeIs('help-applications.*')" :aria-current="$personalPage && request()->routeIs('help-applications.index') ? 'page' : null">
                    @if ($accountShell) {{ __('account_profile.help') }} @else My Help Application / <span lang="ar" dir="rtl">طلب المساعدة الخاص بي</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('viewAny', \App\Models\User::class)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    @if ($accountShell) {{ __('account_profile.admin_dashboard') }} @else Administration Dashboard / <span lang="ar" dir="rtl">لوحة الإدارة</span> @endif
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    @if ($accountShell) {{ __('account_profile.users') }} @else Users / <span lang="ar" dir="rtl">المستخدمون</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('reviewPendingAny', \App\Models\HelpApplication::class)
                <x-responsive-nav-link :href="route('admin.help-applications.index')" :active="request()->routeIs('admin.help-applications.index', 'admin.help-applications.show', 'admin.help-applications.start-review')">
                    @if ($accountShell) {{ __('account_profile.applications') }} @else Help Applications / <span lang="ar" dir="rtl">طلبات المساعدة</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('reviewInProgressAny', \App\Models\HelpApplication::class)
                <x-responsive-nav-link :href="route('admin.help-applications.in-review.index')" :active="request()->routeIs('admin.help-applications.in-review.*')">
                    @if ($accountShell) {{ __('account_profile.in_review') }} @else In-review Applications / <span lang="ar" dir="rtl">الطلبات قيد المراجعة</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('viewDecidedAny', \App\Models\HelpApplication::class)
                <x-responsive-nav-link :href="route('admin.help-applications.decided.index')" :active="request()->routeIs('admin.help-applications.decided.*')">
                    @if ($accountShell) {{ __('account_profile.decided') }} @else Decided Applications / <span lang="ar" dir="rtl">الطلبات المحسومة</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('viewAny', \App\Models\Category::class)
                <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    @if ($accountShell) {{ __('account_profile.categories') }} @else Categories / <span lang="ar" dir="rtl">الفئات</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('viewAny', \App\Models\Campaign::class)
                <x-responsive-nav-link :href="route('admin.campaigns.index')" :active="request()->routeIs('admin.campaigns.*')">
                    @if ($accountShell) {{ __('account_profile.campaigns') }} @else Campaigns / <span lang="ar" dir="rtl">الحملات</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('viewReports')
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                    @if ($accountShell) {{ __('account_profile.reports') }} @else Reports / <span lang="ar" dir="rtl">التقارير</span> @endif
                </x-responsive-nav-link>
            @endcan
            @can('manageAdministrators', \App\Models\User::class)
                <x-responsive-nav-link :href="route('admin.administrators.index')" :active="request()->routeIs('admin.administrators.*')">
                    @if ($accountShell) {{ __('account_profile.administrators') }} @else Administrators / <span lang="ar" dir="rtl">المسؤولون</span> @endif
                </x-responsive-nav-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                @can('viewAny', \App\Models\HelpApplication::class)
                    <x-responsive-nav-link :href="route('help-applications.index')">
                        @if ($accountShell) {{ __('account_profile.help') }} @else My Help Application / <span lang="ar" dir="rtl">طلب المساعدة الخاص بي</span> @endif
                    </x-responsive-nav-link>
                @endcan
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ $accountShell ? __('account_profile.title') : __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ $accountShell ? __('account_profile.logout') : __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
