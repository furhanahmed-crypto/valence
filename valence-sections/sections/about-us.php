<?php
/**
 * Section:   ABOUT – About Us
 * Shortcode: [premium_bat_about]
 * Used on:   About Us (#357)
 * From:      WPCode snippet #356 "About Us Shortcode"
 */

/**
 * 1. ABOUT US STORY SHORTCODE
 * Shortcode: [premium_bat_about]
 */
function premium_bat_about_us_shortcode() {
    ob_start();
    ?>
    <style>
        .premium-about-container {
            font-family: 'Montserrat', 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .premium-about-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .premium-about-header h2 {
            font-size: 2.2rem;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }
        .premium-about-header h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background-color: #d4af37; /* Gold Accent */
            margin: 10px auto 0;
        }
        .premium-about-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            align-items: stretch;
        }
        @media (max-width: 768px) {
            .premium-about-grid {
                grid-template-columns: 1fr;
            }
        }
        .premium-about-content h3 {
            font-size: 1.6rem;
            color: #111;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .premium-about-content p {
            margin-bottom: 15px;
            font-size: 1rem;
            color: #555;
        }
        .premium-highlight-card {
            background: #111; 
            color: #fff; 
            padding: 35px; 
            border-radius: 8px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .premium-highlight-card h3 {
            color: #d4af37;
            margin-top: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.4rem;
        }
        .premium-highlight-card p {
            color: #ccc;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .premium-highlight-card .btn-explore {
            display: inline-block;
            align-self: flex-start;
            margin-top: 15px;
            padding: 10px 22px;
            background-color: #d4af37;
            color: #111;
            text-decoration: none;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.8rem;
            border-radius: 4px;
            letter-spacing: 1px;
            transition: background 0.3s;
        }
        .premium-highlight-card .btn-explore:hover {
            background-color: #fff;
            color: #111;
        }
    </style>

    <div class="premium-about-container">
        <!-- Header Section -->
        <div class="premium-about-header">
            <h2>About Valence Asta Sports</h2>
            <p style="font-style: italic; color: #777; font-size: 1rem; margin-top: 5px;">Forged for performance on the 22 yards.</p>
        </div>

        <!-- Story Grid -->
        <div class="premium-about-grid">
            <div class="premium-about-content">
                <h3>Our Journey & Craftsmanship</h3>
                <p>At Valence Asta Sports, cricket is more than just a sport—it's our passion and way of life. Founded over 8 years ago, we are committed to delivering premium-quality cricket equipment to players around the world, combining craftsmanship, performance, and trust.</p>
                
                <p>Our journey begins in England, where our experienced team personally handpicks the finest English willow clefts to ensure exceptional quality and performance. These carefully selected willows are brought to India and transformed into high-performance cricket bats designed to meet the demands of modern cricketers at every level.</p>
                
                <p>From aspiring youngsters to professional players, we take pride in supplying world-class cricket gear backed by expert knowledge and attention to detail. With our manufacturing and operations based in Hyderabad, India, and a growing global customer base, we proudly ship worldwide, ensuring cricketers everywhere have access to equipment they can rely on.</p>
            </div>
            
            <div class="premium-highlight-card">
                <h3>Our Philosophy</h3>
                <p>Whether you're stepping onto the field for the first time or competing at the highest level, Valence Asta Sports is dedicated to helping you perform with confidence, precision, and passion for the game.</p>
                <a href="/english-willow" class="btn-explore">Explore Our Bats</a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('premium_bat_about', 'premium_bat_about_us_shortcode');
