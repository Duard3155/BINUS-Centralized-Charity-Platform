<footer class="site-footer">

    <div class="footer-content">

        {{-- PLATFORM DESCRIPTION --}}
        <div class="footer-about">
            <h3>CHARITY HUB</h3>

            <p>{{ __('footer.description') }}</p>
        </div>

        {{-- CONTACT INFORMATION --}}
        <div class="footer-contact">
            <h3>{{ __('footer.contact_title') }}</h3>

            <p>{{ __('footer.contact_description') }}</p>
        </div>

        {{-- ADDITIONAL LINKS --}}
        <div class="footer-links">
            <h3>{{ __('footer.quick_links') }}</h3>

            <a href="{{ url('/') }}">{{ __('general.home') }}</a>
            <a href="{{ url('/profile') }}">{{ __('header.profile') }}</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} {{ __('footer.copyright') }}
        </p>
    </div>

</footer>
