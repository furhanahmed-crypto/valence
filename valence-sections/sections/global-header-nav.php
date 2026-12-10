<?php
/**
 * Section:   GLOBAL – Header Nav
 * Shortcode: [vas_header_nav]
 * Used on:   Elementor Header template #66 (every page)
 * From:      WPCode snippet #316 "Header Shortcode"
 */

add_shortcode('vas_header_nav', function () {
    $cart_count = 0;
    if ( function_exists('WC') && WC()->cart ) {
        $cart_count = WC()->cart->get_cart_contents_count();
    }

    $logo_url = get_home_url();
    $logo_src = esc_url( wp_get_attachment_image_url(
        get_theme_mod( 'custom_logo' ), 'full'
    ) );

    ob_start(); ?>

    <style>
    /* ── Sticky Fixed Outer Header ── */
    .vas-fixed-header {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        z-index: 99999 !important;
        background: #000;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    }

    /* ── Promo Top Bar ── */
    .vas-top-info-bar {
        position: relative !important;
        width: 100% !important;
        height: 38px !important;
        background: #111;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #d4af37;
        font-size: 0.8rem;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        box-sizing: border-box;
        font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        overflow: hidden;
    }

    /* ── Top Bar Fading Ticker Slides ── */
    .vas-ticker-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
        padding: 0 12px;
        box-sizing: border-box;
    }

    .vas-ticker-slide.active {
        opacity: 1;
        visibility: visible;
    }

    .vas-top-info-bar .code {
        color: #FFFFFF;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .vas-top-info-bar a {
        color: #FFFFFF;
        text-decoration: underline;
        margin: 0 4px;
        transition: color 0.25s ease;
    }

    .vas-top-info-bar a:hover {
        color: #d4af37;
    }

    /* ── Header Spacer Placeholder ── */
    .vas-header-placeholder {
        display: block !important;
        width: 100%;
        height: 152px; /* CSS Fallback height until JS dynamically calculates exact header height */
    }

    /* ── WordPress Admin Bar Adjustments ── */
    .admin-bar .vas-fixed-header {
        top: 46px !important;
    }

    @media (min-width: 783px) {
        .admin-bar .vas-fixed-header {
            top: 32px !important;
        }
    }

    /* ── Main Header Wrap ── */
    .vas-header-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        background: #000;
        padding: 0 24px;
        box-sizing: border-box;
        font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        min-height: 64px;
        position: relative;
    }

    /* ── Logo ── */
    .vas-logo-link {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        text-decoration: none;
        padding: 20px 0;
    }
    .vas-logo-link img {
        height: 74px;
        width: auto;
        object-fit: contain;
        display: block;
    }

    /* ── Nav ── */
    .vas-nav {
        flex: 1;
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 36px;
        align-items: center;
        justify-content: center;
    }
    .vas-nav-item { position: relative; }
    .vas-nav-link {
        position: relative;
        text-decoration: none;
        color: rgba(255,255,255,0.92);
        font-size: 0.9rem;
        font-weight: 500;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: color 0.25s ease;
        padding: 8px 0;
    }
    .vas-nav-link:hover,
    .vas-nav-item:hover > .vas-nav-link { color: #fff; }
    .vas-nav-link::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #c9a227, #f5e6a8);
        transition: width 0.25s ease;
    }
    .vas-nav-item:hover > .vas-nav-link::after { width: 100%; }

    .vas-dropdown-arrow { font-size: 0.65rem; opacity: 0.85; }
    .vas-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        background: #141414;
        min-width: 240px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.45);
        border-radius: 6px;
        border: 1px solid rgba(255,255,255,0.08);
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: opacity 0.25s ease, visibility 0.25s ease, transform 0.25s ease;
        overflow: hidden;
        z-index: 1001;
    }
    .vas-nav-item:hover .vas-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .vas-dropdown a {
        display: block;
        padding: 14px 20px;
        color: rgba(255,255,255,0.88);
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        letter-spacing: 0.3px;
        transition: background 0.2s ease, color 0.2s ease, padding-left 0.2s ease;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .vas-dropdown a:last-child { border-bottom: none; }
    .vas-dropdown a:hover {
        background: rgba(201,162,39,0.12);
        color: #fff;
        padding-left: 24px;
    }

    /* ── Icons ── */
    .vas-header-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
    }
    .vas-header-icons {
        display: flex;
        gap: 18px;
        align-items: center;
    }
    .vas-icon-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        position: relative;
        transition: transform 0.2s ease, opacity 0.2s ease;
        color: rgba(255,255,255,0.9);
        border-radius: 8px;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .vas-icon-btn:hover {
        transform: scale(1.08);
        background: rgba(255,255,255,0.08);
        color: #fff;
    }
    .vas-icon-btn svg {
        width: 24px;
        height: 24px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
    }
    .vas-cart-badge {
        position: absolute;
        top: 2px;
        right: 2px;
        background: #c62828;
        color: #fff;
        font-size: 0.65rem;
        font-weight: 600;
        min-width: 18px;
        height: 18px;
        padding: 0 4px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* ── Hamburger ── */
    .vas-mobile-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        flex-direction: column;
        gap: 5px;
        padding: 8px;
        border-radius: 6px;
        margin-left: 4px;
    }
    .vas-mobile-toggle:hover { background: rgba(255,255,255,0.08); }
    .vas-mobile-toggle span {
        width: 24px;
        height: 2px;
        background: #fff;
        border-radius: 2px;
        display: block;
    }

    /* ── Mobile & Tablet Layout Alterations ── */
    @media (max-width: 768px) {
        .vas-header-placeholder { height: 118px; }
        .vas-header-wrap {
            padding: 0 16px;
            min-height: 56px;
        }
        .vas-logo-link img { height: 40px; }
        .vas-header-actions { gap: 2px; }
        .vas-header-icons { gap: 10px; }
        .vas-mobile-toggle { display: flex; }

        .vas-nav {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 85%;
            max-width: 320px;
            height: 100vh;
            background: #0a0a0a;
            flex-direction: column;
            gap: 0;
            padding: 88px 28px 28px;
            box-shadow: 4px 0 24px rgba(0,0,0,0.5);
            align-items: flex-start;
            border-right: 1px solid rgba(255,255,255,0.08);
            z-index: 100000 !important;
            justify-content: flex-start;
            overflow-y: auto;
        }
        .vas-nav.vas-nav--open { 
            display: flex !important; 
        }
        .vas-nav-item { width: 100%; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .vas-nav-link { width: 100%; padding: 16px 0; justify-content: space-between; }
        .vas-nav-link::after { display: none; }
        .vas-dropdown {
            position: static;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            margin-top: 0;
            max-height: 0;
            overflow: hidden;
            border: none;
            background: #111;
            transition: max-height 0.25s ease;
        }
        .vas-nav-item.vas-open .vas-dropdown { max-height: 400px; }
        .vas-dropdown a { padding-left: 24px; color: rgba(255,255,255,0.85); }
        .vas-dropdown a:hover { padding-left: 28px; }
    }
    </style>

    <!-- Complete Fixed Outer Header -->
    <header class="vas-fixed-header">

        <!-- Promo Info Top Bar with Fading Slides -->
        <div class="vas-top-info-bar">
            <div class="vas-ticker-slide active">
                <span>⚡ Get 10% off on all products and services | Use coupon code: <span class="code">VAS10</span> ⚡</span>
            </div>
            <div class="vas-ticker-slide">
                <span>Visit our social handles: <a href="https://www.facebook.com/valenceastasports/" target="_blank" rel="noopener noreferrer">Facebook</a> | <a href="https://www.instagram.com/valenceastasports?igsh=MWY2aXR2OTN6dnYxOA==" target="_blank" rel="noopener noreferrer">Instagram</a></span>
            </div>
        </div>

        <!-- Main Nav Header -->
        <div class="vas-header-wrap">

            <!-- Logo -->
            <a href="<?php echo esc_url( $logo_url ); ?>" class="vas-logo-link" aria-label="Valence Asta Home">
                <?php if ( $logo_src ) : ?>
                    <img src="<?php echo $logo_src; ?>" alt="Valence Asta" />
                <?php else : ?>
                    <span style="color:#fff;font-size:1.2rem;font-weight:700;letter-spacing:1px;">VALENCE ASTA</span>
                <?php endif; ?>
            </a>

            <!-- Nav Menu -->
            <ul class="vas-nav" id="vasMainNav">
                <li class="vas-nav-item">
                    <a href="/" class="vas-nav-link">Home</a>
                </li>
                <!-- About Us Link -->
                <li class="vas-nav-item">
                    <a href="/about-us" class="vas-nav-link">About Us</a>
                </li>
                <!-- Services Dropdown Menu -->
                <li class="vas-nav-item">
                    <a href="/services" class="vas-nav-link">
                        Services <span class="vas-dropdown-arrow" aria-hidden="true">▼</span>
                    </a>
                    <div class="vas-dropdown">
                        <a href="/services">All Services Overview</a>
                        <a href="/handle-replacement">Handle Replacement</a>
                        <a href="/weight-balancing">Weight & Pickup Tuning</a>
                        <a href="/bat-repair">Repairs & Refurbishment</a>
                    </div>
                </li>
                <li class="vas-nav-item">
                    <a href="/english-willow" class="vas-nav-link">
                        Bats <span class="vas-dropdown-arrow" aria-hidden="true">▼</span>
                    </a>
                    <div class="vas-dropdown">
                        <a href="/bats/english-willow">English Willow Bats</a>
                    </div>
                </li>
                <li class="vas-nav-item">
                    <a href="/custom-bat" class="vas-nav-link">Custom Bat</a>
                </li>
				<li class="vas-nav-item">
                    <a href="/blog" class="vas-nav-link">Blog</a>
                </li>
            </ul>

            <!-- Icons + Hamburger -->
            <div class="vas-header-actions">
                <div class="vas-header-icons">
                    <a href="/my-account" class="vas-icon-btn" aria-label="My account">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </a>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="vas-icon-btn" aria-label="Shopping cart">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <span class="vas-cart-badge"><?php echo esc_html( $cart_count ); ?></span>
                    </a>
                </div>
                <button type="button" class="vas-mobile-toggle" id="vasNavToggle" aria-label="Open menu" aria-expanded="false" aria-controls="vasMainNav">
                    <span></span><span></span><span></span>
                </button>
            </div>

        </div>

    </header>

    <!-- Spacing Placeholder to prevent content overlap under fixed header -->
    <div class="vas-header-placeholder"></div>

    <script>
    (function(){
        function updatePlaceholderHeight() {
            var fixedHeader = document.querySelector('.vas-fixed-header');
            var placeholder = document.querySelector('.vas-header-placeholder');
            if (fixedHeader && placeholder) {
                placeholder.style.height = fixedHeader.offsetHeight + 'px';
            }
        }

        function initTicker() {
            var slides = document.querySelectorAll('.vas-top-info-bar .vas-ticker-slide');
            if (slides.length <= 1) return;

            var currentIndex = 0;
            setInterval(function() {
                slides[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % slides.length;
                slides[currentIndex].classList.add('active');
            }, 4000); // Transitions every 4 seconds
        }

        function initNav() {
            initTicker();
            updatePlaceholderHeight();

            // Recalculate spacer height when window resizes or images finish loading
            window.addEventListener('resize', updatePlaceholderHeight);
            window.addEventListener('load', updatePlaceholderHeight);

            var toggle = document.getElementById('vasNavToggle');
            var nav    = document.getElementById('vasMainNav');
            if(!toggle || !nav) return;

            // Prevent duplicate event binding
            if(toggle.getAttribute('data-nav-bound')) return;
            toggle.setAttribute('data-nav-bound', 'true');

            function openNav(){
                nav.classList.add('vas-nav--open');
                toggle.setAttribute('aria-expanded','true');
            }
            function closeNav(){
                nav.classList.remove('vas-nav--open');
                toggle.setAttribute('aria-expanded','false');
            }

            // Primary Toggle Interaction
            toggle.addEventListener('click', function(e){
                e.preventDefault();
                nav.classList.contains('vas-nav--open') ? closeNav() : openNav();
            });

            // Resilient Click-Outside handler
            document.addEventListener('click', function(e){
                if(nav.classList.contains('vas-nav--open')) {
                    var clickInsideNav = nav.contains(e.target);
                    var clickInsideToggle = toggle.contains(e.target);
                    if(!clickInsideNav && !clickInsideToggle) {
                        closeNav();
                    }
                }
            });

            // Mobile dropdown accordion (tap to expand / collapse)
            var items = nav.querySelectorAll('.vas-nav-item');
            items.forEach(function(item){
                var link = item.querySelector('.vas-nav-link');
                var dropdown = item.querySelector('.vas-dropdown');
                if(!link || !dropdown) return;
                
                link.addEventListener('click', function(e){
                    if(window.innerWidth > 768) return;
                    e.preventDefault();
                    
                    var isOpen = item.classList.contains('vas-open');
                    
                    // close all siblings
                    items.forEach(function(i){ i.classList.remove('vas-open'); });
                    
                    if(!isOpen) {
                        item.classList.add('vas-open');
                    } else {
                        item.classList.remove('vas-open');
                    }
                });
            });
        }

        // Initialize safely depending on current page loaded state
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initNav);
        } else {
            initNav();
        }
    })();
    </script>

    <?php
    return ob_get_clean();
});

// Live cart badge update on AJAX add-to-cart
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $cart_count = 0;
    if ( function_exists('WC') && WC()->cart ) {
        $cart_count = WC()->cart->get_cart_contents_count();
    }
    $fragments['.vas-cart-badge'] = '<span class="vas-cart-badge">' . esc_html( $cart_count ) . '</span>';
    return $fragments;
});
