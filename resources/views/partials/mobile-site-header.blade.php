{{-- Mobile header + drawer (menu). Hidden on desktop by `mobile-site-header-assets`. --}}
<header class="tmh-header" role="banner">
    <div class="tmh-inner">
        <a href="/" class="tmh-logo" aria-label="Toonga home">
            <img src="{{ asset('image/logo.png') }}" alt="Toonga Logo">
            <span class="tmh-logo-text">
                <span class="tmh-logo-main">Toonga</span>
                <span class="tmh-logo-sub">Marketplace</span>
            </span>
        </a>

        <div class="tmh-actions">
            <button type="button" class="tmh-nav-toggle" aria-label="Menu" aria-controls="tmhDrawer" aria-expanded="false">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

<div class="tmh-drawer-mask" id="tmhDrawerMask" hidden></div>

<aside class="tmh-drawer" id="tmhDrawer" aria-hidden="true">
    <div class="tmh-drawer-scroller">
        <div class="tmh-drawer-title">Toonga menu</div>

        <div class="tmh-section" role="navigation" aria-label="Menu">
            <div class="tmh-section-heading">Quick Links</div>

            <a class="tmh-link" href="/">
                <span class="tmh-icon"><i class="fas fa-home" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Home</span>
                    <span class="tmh-caption">Browse all categories</span>
                </span>
            </a>

            <a class="tmh-link" href="/reels">
                <span class="tmh-icon"><i class="fas fa-martini-glass" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Nightlife</span>
                    <span class="tmh-caption">Reels, tickets, events</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('team.access') }}">
                <span class="tmh-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Team Access</span>
                    <span class="tmh-caption">Vendor, sales, driver, partner</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('cart.index') }}">
                <span class="tmh-icon"><i class="fas fa-shopping-cart" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Cart</span>
                    <span class="tmh-caption">Review your cart</span>
                </span>
            </a>

            @guest
                <a class="tmh-link" href="{{ route('login') }}">
                    <span class="tmh-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
                    <span class="tmh-text">
                        <span class="tmh-title">Sign in</span>
                        <span class="tmh-caption">Login to your account</span>
                    </span>
                </a>
            @else
                <a class="tmh-link" href="/account">
                    <span class="tmh-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
                    <span class="tmh-text">
                        <span class="tmh-title">Account</span>
                        <span class="tmh-caption">Orders, profile, settings</span>
                    </span>
                </a>

                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="tmh-link" style="border:0;">
                        <span class="tmh-icon"><i class="fas fa-sign-out-alt" aria-hidden="true"></i></span>
                        <span class="tmh-text">
                            <span class="tmh-title">Logout</span>
                            <span class="tmh-caption">Sign out</span>
                        </span>
                    </button>
                </form>
            @endguest

            <div class="tmh-section-heading">Information</div>

            <a class="tmh-link" href="{{ route('legal') }}">
                <span class="tmh-icon"><i class="fas fa-scale-balanced" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Legal</span>
                    <span class="tmh-caption">Policies and key info</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('privacy') }}">
                <span class="tmh-icon"><i class="fas fa-user-shield" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Privacy Policy</span>
                    <span class="tmh-caption">How we use your data</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('terms') }}">
                <span class="tmh-icon"><i class="fas fa-file-signature" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Terms of Service</span>
                    <span class="tmh-caption">Rules for using Toonga</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('cookies') }}">
                <span class="tmh-icon"><i class="fas fa-cookie-bite" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Cookie Policy</span>
                    <span class="tmh-caption">Cookies and tracking</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('data.deletion') }}">
                <span class="tmh-icon"><i class="fas fa-trash" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Request Data Deletion</span>
                    <span class="tmh-caption">Ask us to delete your data</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('support') }}">
                <span class="tmh-icon"><i class="fas fa-life-ring" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Support</span>
                    <span class="tmh-caption">Get help and contact us</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('about') }}">
                <span class="tmh-icon"><i class="fas fa-circle-info" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">About Us</span>
                    <span class="tmh-caption">What Toonga is building</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('contact') }}">
                <span class="tmh-icon"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">Contact</span>
                    <span class="tmh-caption">Reach our team</span>
                </span>
            </a>

            <a class="tmh-link" href="{{ route('faq') }}">
                <span class="tmh-icon"><i class="fas fa-circle-question" aria-hidden="true"></i></span>
                <span class="tmh-text">
                    <span class="tmh-title">FAQ</span>
                    <span class="tmh-caption">Common questions</span>
                </span>
            </a>
        </div>
    </div>
</aside>

<script>
    (function () {
        const toggle = document.querySelector('.tmh-nav-toggle');
        const drawer = document.getElementById('tmhDrawer');
        const mask = document.getElementById('tmhDrawerMask');
        if (!toggle || !drawer || !mask) return;

        function open() {
            drawer.classList.add('is-open');
            drawer.setAttribute('aria-hidden', 'false');
            toggle.setAttribute('aria-expanded', 'true');
            mask.hidden = false;
            mask.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function close() {
            drawer.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            toggle.setAttribute('aria-expanded', 'false');
            mask.classList.remove('is-open');
            document.body.style.overflow = '';
            setTimeout(() => { mask.hidden = true; }, 220);
        }

        toggle.addEventListener('click', function () {
            if (drawer.classList.contains('is-open')) close();
            else open();
        });

        mask.addEventListener('click', close);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && drawer.classList.contains('is-open')) close();
        });
    })();
</script>
