<?php
/**
 * Section:   HOME – Intro
 * Shortcode: [vas_home_intro]
 * Used on:   Home (#95)
 * From:      WPCode snippet #596 "Home Intro Section"
 */

function vas_h1_banner_section_shortcode() {
    // Start output buffering
    ob_start();
    ?>
    <section class="vas-intro-section">
        <div class="vas-intro-container">
            <!-- Left Column: H1 & Description -->
            <div class="vas-intro-content">
                <h1 class="vas-intro-h1">Handcrafted English Willow Cricket Bats Custom-Built in Hyderabad</h1>
                <p class="vas-intro-desc">Experience elite-grade performance tailored to your exact specifications. From grain structure and balance to pickup and weight, every bat is individually hand-carved by our master craftsmen in Hyderabad to match your unique playing style.</p>
                <div class="vas-intro-actions">
                    <a href="/custom-bat" class="vas-btn-primary">Build Your Custom Bat</a>
                    <a href="/shop/bats/english-willow" class="vas-btn-secondary">Shop All Bats</a>
                </div>
            </div>
            
            <!-- Right Column: Image -->
            <div class="vas-intro-image">
                <img src="/wp-content/uploads/2026/06/happy-customer-img-12.jpeg" alt="Handcrafted English Willow Cricket Bat in Hyderabad" loading="lazy" />
            </div>
        </div>
    </section>

    <style>
        .vas-intro-section {
            padding: 60px 20px;
            background-color: #f9f9f9;
            font-family: inherit;
        }
        .vas-intro-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }
        .vas-intro-content {
            flex: 1;
        }
        .vas-intro-h1 {
            font-size: 2.5rem;
            line-height: 1.2;
            color: #111;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .vas-intro-desc {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #555;
            margin-bottom: 25px;
        }
        .vas-intro-actions {
            display: flex;
            gap: 15px;
        }
        .vas-btn-primary, .vas-btn-secondary {
            display: inline-block;
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 4px;
            text-decoration: none;
            transition: background 0.2s ease;
        }
        .vas-btn-primary {
            background-color: #111;
            color: #fff;
        }
        .vas-btn-primary:hover {
            background-color: #333;
            color: #fff;
        }
        .vas-btn-secondary {
            background-color: transparent;
            color: #111;
            border: 2px solid #111;
        }
        .vas-btn-secondary:hover {
            background-color: #111;
            color: #fff;
        }
        .vas-intro-image {
            flex: 1;
            display: flex;
            justify-content: center;
        }
        .vas-intro-image img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        /* Responsive layout for mobile */
        @media (max-width: 768px) {
            .vas-intro-container {
                flex-direction: column;
            }
            .vas-intro-h1 {
                font-size: 2rem;
            }
        }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('vas_home_intro', 'vas_h1_banner_section_shortcode');
