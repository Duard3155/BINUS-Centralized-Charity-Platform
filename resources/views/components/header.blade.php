
<header class="site-header">

    {{-- TOP SECTION --}}
    <div class="header-top">

        {{-- LEFT: TITLE AND BINUS LOGO --}}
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

        {{-- RIGHT: SEARCH AND PROFILE --}}
        <div class="header-actions">

            <form action="{{ url('/') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="q"
                    placeholder="Search charities..."
                    value="{{ request('q') }}"
                >

                <button type="submit" aria-label="Search charities">
                    <img
                        src="{{ asset('images/search_icon.svg') }}"
                        alt="Search"
                    >
                </button>
            </form>

            <a href="{{ url('/profile') }}" class="profile-button">
                <img
                    src="{{ asset('images/user_icon.svg') }}"
                    alt="User Profile"
                >
            </a>

            <!-- for light/dark mode -->
            <button
                type="button"
                id="theme-toggle"
                class="theme-button"
                data-light-icon="{{ asset('images/light_icon.svg') }}"
                data-dark-icon="{{ asset('images/dark_icon.svg') }}"
            >
                <img
                    id="theme-icon"
                    src="{{ asset('images/dark_icon.svg') }}"
                    alt="Switch to dark mode"
                >
            </button>

        </div>
    </div>


    {{-- BOTTOM SECTION: BREADCRUMBS --}}
    <nav class="header-breadcrumb">

        <a href="{{ url('/') }}" class="breadcrumb-home">
            <img
                src="{{ asset('images/home_icon.svg') }}"
                alt="Home"
            >
            <span>Home</span>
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
