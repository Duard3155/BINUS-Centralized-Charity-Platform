<header class="site-header">

    {{-- TOP SECTION --}}
    <div class="header-top">

        {{-- LEFT --}}
        <div class="header-brand">
            <h1>CHARITY HUB</h1>

            <div class="binus-brand">
                <span class="powered-by">Powered by</span>

                <img
                    src="{{ asset('images/binus_icon.png') }}"
                    alt="BINUS University"
                    class="binus-logo"
                >
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="header-actions">       
          
            <form action="{{ url('/') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="q"
                    placeholder="{{ __('header.search_placeholder') }}"
                    value="{{ request('q') }}"
                >

                <button type="submit" aria-label="{{ __('header.search_aria') }}">
                    <img src="{{ asset('images/search_icon.svg') }}" alt="{{ __('general.search') }}">
                </button>
            </form>

            @php
                $loggedInStudent = Auth::guard('student')->check();
                $loggedInAdmin = Auth::guard('admin')->check();
            @endphp

            <a href="{{ $loggedInStudent
                    ? route('profile')
                    : ($loggedInAdmin ? route('admin.dashboard') : route('login')) }}"
                class="profile-button"
                aria-label="{{ __('header.profile') }}">

                <img
                    src="{{ asset('images/user_icon.svg') }}"
                    alt="{{ __('header.profile') }}"
                >
            </a>

            {{-- for light/dark mode --}}
            <button
                type="button"
                id="theme-toggle"
                class="theme-button"
                data-light-icon="{{ asset('images/light_icon.svg') }}"
                data-dark-icon="{{ asset('images/dark_icon.svg') }}"
                data-light-alt="{{ __('header.switch_to_light') }}"
                data-dark-alt="{{ __('header.switch_to_dark') }}"
            >
                <img
                    id="theme-icon"
                    src="{{ asset('images/dark_icon.svg') }}"
                    alt="{{ __('header.switch_to_dark') }}"
                >
            </button>

            <div class="language-switcher" aria-label="Language selection">
                <form action="{{ route('language.switch', 'id') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="{{ app()->getLocale() === 'id' ? 'active' : '' }}"
                        aria-pressed="{{ app()->getLocale() === 'id' ? 'true' : 'false' }}">
                        ID
                    </button>
                </form>

                <form action="{{ route('language.switch', 'en') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="{{ app()->getLocale() === 'en' ? 'active' : '' }}"
                        aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">
                        EN
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- BOTTOM SECTION: BREADCRUMBS --}}
    <nav class="header-breadcrumb">

        <a href="{{ url('/') }}" class="breadcrumb-home">
            <img src="{{ asset('images/home_icon.svg') }}" alt="{{ __('general.home') }}">
            <span>{{ __('general.home') }}</span>
        </a>

        @foreach (($breadcrumbs ?? []) as $breadcrumb)
            <span class="breadcrumb-separator">&gt;</span>

            @if (!empty($breadcrumb['url']))
                <a href="{{ $breadcrumb['url'] }}">
                    {{ $breadcrumb['label'] }}
                </a>
            @else
                <span class="breadcrumb-current">
                    {{ $breadcrumb['label'] }}
                </span>
            @endif
        @endforeach

    </nav>

</header>
