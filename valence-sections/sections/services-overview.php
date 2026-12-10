<?php
/**
 * Section:   SERVICES – Overview
 * Shortcode: [premium_bat_services]
 * Used on:   Services (#370)
 * From:      WPCode snippet #369 "Services Shortcode"
 */

/**
 * 2. SEPARATED SERVICES GRID SHORTCODE
 * Shortcode: [premium_bat_services]
 */
function premium_bat_services_shortcode() {
    ob_start();
    ?>
    <style>
        .premium-services-container {
            font-family: 'Montserrat', 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .premium-services-section {
            background-color: #fcfcfc;
            padding: 45px 30px;
            border-radius: 8px;
            border-left: 5px solid #d4af37;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }
        .premium-services-title {
            text-align: center;
            margin-bottom: 35px;
        }
        .premium-services-title h3 {
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #111;
            margin: 0;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        /* Style wrapper links */
        .service-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
            cursor: pointer;
        }
        .service-card {
            background: #fff;
            padding: 25px;
            border-radius: 6px;
            border: 1px solid #eee;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            height: 100%;
            box-sizing: border-box;
            cursor: pointer; /* Custom pointer style explicitly declared */
        }
        .service-card-link:hover .service-card {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border-color: #d4af37; /* Highlight with Gold on Hover */
        }
        .service-icon {
            font-size: 2rem;
            margin-bottom: 12px;
            display: inline-block;
        }
        .service-card h4 {
            font-size: 1.15rem;
            color: #111;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .service-card p {
            font-size: 0.9rem;
            color: #666;
            margin: 0;
            line-height: 1.5;
        }
    </style>

    <div class="premium-services-container">
        <div class="premium-services-section">
            <div class="premium-services-title">
                <h1>Cricket Bat Repair & Restoration Services</h1>
                <p style="color: #666; max-width: 600px; margin: 10px auto 0; font-size: 0.95rem;">Extend the life and enhance the performance of your favorite blade with our expert workshop services.</p>
            </div>

            <div class="services-grid">
                <!-- Service 1: Handle Replacement Link -->
                <a href="<?php echo esc_url(site_url('/handle-replacement/')); ?>" class="service-card-link">
                    <div class="service-card">
                        <span class="service-icon" aria-hidden="true">🏏</span>
                        <h4>Handle Replacement</h4>
                        <p>Restore power and reduce vibration. We install multi-piece cane handles bound with premium thread to give your bat its original flex and comfortable feel.</p>
                    </div>
                </a>

                <!-- Service 2: Weight & Pickup Tuning Link -->
                <a href="<?php echo esc_url(site_url('/weight-balancing/')); ?>" class="service-card-link">
                    <div class="service-card">
                        <span class="service-icon" aria-hidden="true">⚖️</span>
                        <h4>Weight & Pickup Balancing</h4>
                        <p>A heavy bat doesn't have to feel heavy. Our craftsmen shave and contour the blade to reduce physical weight while maintaining the sweet spot and optimal pickup.</p>
                    </div>
                </a>

                <!-- Service 3: Repairs & Maintenance Link -->
                <a href="<?php echo esc_url(site_url('/bat-repair/')); ?>" class="service-card-link">
                    <div class="service-card">
                        <span class="service-icon" aria-hidden="true">🛠️</span>
                        <h4>Repairs & Refurbishment</h4>
                        <p>From cleaning surface cracks and toe splits to oiling, sanding, and applying professional-grade anti-scuff sheets, we make tired blades look and feel brand new.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('premium_bat_services', 'premium_bat_services_shortcode');
