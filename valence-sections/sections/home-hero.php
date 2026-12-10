<?php
/**
 * Section:   HOME – Hero
 * Shortcode: [valence_hero_section]
 * Used on:   Home (#95)
 * From:      WPCode snippet #623 "hero-section snippet"
 */

/**
 * Valence Hero Section Shortcode (Brand Styled)
 * Shortcode: [valence_hero_section]
 */
function valence_hero_section_shortcode() {
    ob_start();
    ?>
    <style>
        .vh-hero-container {
            font-family: 'Montserrat', 'Helvetica Neue', Arial, sans-serif;
            background-color: #ffffff;
            color: #111111;
            padding: 60px 20px;
            box-sizing: border-box;
        }
        .vh-hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 50px;
            align-items: center;
        }
        @media (max-width: 900px) {
            .vh-hero-inner {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }
        
        /* Sub-tag & Accents */
        .vh-sub-tag {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #d4af37; /* Gold Accent */
            margin-bottom: 20px;
        }
        .vh-hero-title {
            font-size: 3.6rem;
            line-height: 1.08;
            font-weight: 900;
            text-transform: uppercase;
            color: #111111; /* Dark Accent */
            margin: 0 0 25px 0;
            letter-spacing: -0.5px;
        }
        @media (max-width: 768px) {
            .vh-hero-title {
                font-size: 2.5rem;
            }
        }
        .vh-hero-description {
            font-size: 1.05rem;
            line-height: 1.6;
            color: #555555;
            max-width: 520px;
            margin-bottom: 35px;
        }
        
        /* Buttons */
        .vh-cta-group {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .vh-btn-primary {
            background-color: #111111; /* Solid Dark */
            color: #ffffff;
            padding: 14px 28px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: 2px solid #111111;
        }
        .vh-btn-primary:hover {
            background-color: #d4af37; /* Gold Hover */
            border-color: #d4af37;
            color: #111111;
        }
        .vh-btn-secondary {
            background-color: transparent;
            color: #111111;
            padding: 14px 28px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 2px solid #111111;
            transition: all 0.3s ease;
        }
        .vh-btn-secondary:hover {
            background-color: #111111;
            color: #ffffff;
        }

        /* Bottom Feature Highlights */
        .vh-features-row {
            display: flex;
            gap: 20px;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
            font-size: 0.85rem;
            color: #555555;
            font-weight: 600;
            flex-wrap: wrap;
        }
        .vh-workshop-tag {
            margin-top: 10px;
            font-size: 0.85rem;
            color: #777777;
            font-weight: 500;
            font-style: italic;
        }

        /* Media Column */
        .vh-hero-media {
            position: relative;
            width: 100%;
            height: 520px;
            background-color: #f8f8f8;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #eee;
        }
        .vh-hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Price Badge */
        .vh-price-badge {
            position: absolute;
            bottom: 25px;
            left: 20px;
            background: #111111; /* Valence Dark Card Background */
            color: #ffffff;
            padding: 16px 22px;
            border-radius: 6px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            z-index: 2;
            min-width: 160px;
        }
        .vh-price-badge .label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #d4af37; /* Valence Gold */
            margin-bottom: 4px;
            font-weight: 700;
        }
        .vh-price-badge .price {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 6px;
            color: #ffffff;
        }
        .vh-price-badge .subtext {
            font-size: 0.75rem;
            color: #ccc;
            margin: 0;
        }
    </style>

    <div class="vh-hero-container">
        <div class="vh-hero-inner">
            
            <!-- Left Column Content -->
            <div class="vh-hero-content">
                <div class="vh-sub-tag">English Willow &bull; Hand-Carved in Hyderabad</div>
                <h1 class="vh-hero-title">Carved to your hands, not off a shelf.</h1>
                <p class="vh-hero-description">
                    Every Valence Asta bat starts as an English willow cleft handpicked in England, then is hand-carved by our craftsmen in Hyderabad to the weight, pickup and profile you play with.
                </p>
                
                <div class="vh-cta-group">
                    <a href="/english-willow" class="vh-btn-primary">Build your custom bat</a>
                    <a href="/shop" class="vh-btn-secondary">Shop by grade</a>
                </div>

                <div class="vh-features-row">
                    <span>8+ years making bats</span>
                    <span>Grade 5 to Player Edition</span>
                    <span>Ships worldwide</span>
                </div>
                <div class="vh-workshop-tag">Workshop in Jubilee Hills, Hyderabad</div>
            </div>

            <!-- Right Column Image Section -->
            <div class="vh-hero-media">
                <img src="http://valence.local/wp-content/uploads/2026/10/valenve-hero-image-e1792065664174.jpeg" alt="Valence Asta Bat Workshop">
                
                <div class="vh-price-badge">
                    <div class="label">From</div>
                    <div class="price">&#8377;13,125</div>
                    <div class="subtext">Valence Soar, Grade 5</div>
                </div>
            </div>

        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('valence_hero_section', 'valence_hero_section_shortcode');
