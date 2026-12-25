<nav class="main-header navbar navbar-expand-lg">
    <div class="container-fluid app-navbar">
        <div class="app-navbar__brand-wrap">
            <button class="app-navbar__icon-btn d-md-none" type="button" onclick="toggleSidebar()" title="{{ __('general.toggle_sidebar') }}" aria-label="{{ __('general.toggle_sidebar') }}">
                <i class="fas fa-bars"></i>
            </button>

            <a class="navbar-brand app-navbar__brand" href="{{ url('/') }}">
                <span class="app-navbar__brand-mark"><i class="fa-solid fa-compass-drafting"></i></span>
                <span class="app-navbar__brand-name">{{ __('general.system_name') }}</span>
            </a>
        </div>

        <button class="navbar-toggler app-navbar__toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse app-navbar__collapse" id="navbarNav">
            <ul class="navbar-nav app-navbar__nav {{ ($currentLocale ?? session('locale', app()->getLocale())) == 'ar' ? 'me-auto' : 'ms-auto' }}">
                @can('dailyprogress-create')
                    <li class="nav-item">
                        <a class="app-navbar__link" href="{{ route('daily-progress.create') }}">
                            <i class="fas fa-calendar-day"></i>
                            <span>{{ __('general.daily_progress') }}</span>
                        </a>
                    </li>
                @endcan
            </ul>

            <div class="app-navbar__actions">
                @auth
                    <div class="app-navbar__user" title="{{ Auth::user()->name }}">
                        <span class="app-navbar__user-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                        <span class="app-navbar__user-name">{{ Auth::user()->name }}</span>
                    </div>

                    <span class="app-navbar__divider d-none d-lg-block"></span>
                @endauth

                <div class="dropdown">
                    <button class="app-navbar__control dropdown-toggle" type="button" id="languageDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-globe"></i>
                        <span class="app-navbar__control-label">
                            @php($loc = $currentLocale ?? session('locale', app()->getLocale()))
                            @switch($loc)
                                @case('ar') العربية @break
                                @case('ur') اردو @break
                                @case('hi') हिन्दी @break
                                @default English
                            @endswitch
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end app-navbar__dropdown" aria-labelledby="languageDropdown">
                        <li><a class="dropdown-item {{ ($currentLocale ?? session('locale', app()->getLocale())) == 'ar' ? 'active' : '' }}" href="{{ route('lang.switch', 'ar') }}"><span class="lang-code">AR</span> العربية</a></li>
                        <li><a class="dropdown-item {{ ($currentLocale ?? session('locale', app()->getLocale())) == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}"><span class="lang-code">EN</span> English</a></li>
                        <li><a class="dropdown-item {{ ($currentLocale ?? session('locale', app()->getLocale())) == 'ur' ? 'active' : '' }}" href="{{ route('lang.switch', 'ur') }}"><span class="lang-code">UR</span> اردو</a></li>
                        <li><a class="dropdown-item {{ ($currentLocale ?? session('locale', app()->getLocale())) == 'hi' ? 'active' : '' }}" href="{{ route('lang.switch', 'hi') }}"><span class="lang-code">HI</span> हिन्दी</a></li>
                    </ul>
                </div>

                <button id="darkModeToggle" class="app-navbar__control app-navbar__control--icon" type="button" title="Toggle dark mode" aria-label="Toggle dark mode">
                    <i class="fas fa-moon" id="darkModeIcon"></i>
                </button>

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="app-navbar__control app-navbar__control--logout" title="{{ __('general.logout') }}">
                            <i class="fas fa-arrow-right-from-bracket"></i>
                            <span class="app-navbar__control-label">{{ __('general.logout') }}</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>
