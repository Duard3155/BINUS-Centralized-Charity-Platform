
<footer class="site-footer">

    <div class="footer-content">

        {{-- PLATFORM DESCRIPTION --}}
        <div class="footer-about">
            <h3>CHARITY HUB</h3>

            <p>
                Charity Hub is a centralized charity platform
                supported by BINUS University, allowing students
                to discover and contribute to various charity
                initiatives.
            </p>
        </div>


        {{-- CONTACT INFORMATION --}}
        <div class="footer-contact">
            <h3>Contact Us</h3>

            <p>
                For questions, assistance, or further information
                about the platform, please contact the platform
                administrator.
            </p>
        </div>


        {{-- ADDITIONAL LINKS --}}
        <div class="footer-links">
            <h3>Quick Links</h3>

            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/profile') }}">User Profile</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} Charity Hub - BINUS University.
            All Rights Reserved.
        </p>
    </div>

</footer>
