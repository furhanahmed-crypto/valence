<?php
/**
 * Section:   HOME – Happy Customers
 * Shortcode: [happy_customers]
 * Used on:   Home (#95)
 * From:      WPCode snippet #332 "happy customers shortcode"
 */

function happy_customers_carousel_shortcode($atts) {
    // Enqueue Swiper JS and CSS from CDN for the carousel functionality
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true);

    // Support shortcode attributes with "Happy Customers" set as the default title
    $atts = shortcode_atts(array(
        'title' => 'Happy Customers',
    ), $atts);

    // Array containing your 12 customer images
    $images = array(
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-1.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-2.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-3.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-4.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-5.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-6.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-7.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-8.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-9.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-10.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-11.jpeg',
        'http://valence.local/wp-content/uploads/2026/06/happy-customer-img-12.jpeg',
    );

    // Start output buffering to safely return the shortcode HTML
    ob_start();
    ?>
    <style>
        /* Carousel Container Styling */
        .happy-customers-container {
            position: relative;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 24px 0px 24px;
            box-sizing: border-box;
        }

        /* Responsive padding matching the hotsellers structure */
        @media (max-width: 1024px) {
            .happy-customers-container {
                padding: 60px 24px;
            }
        }
        @media (max-width: 600px) {
            .happy-customers-container {
                padding: 40px 16px;
            }
        }
        
        /* Carousel Header */
        .happy-customers__header {
            display: flex;
            justify-content: center;
            text-align: center;
            align-items: center;
            margin-bottom: 40px;
        }

        .happy-customers__title {
            font-family: inherit;
            font-size: clamp(24px, 4vw, 36px);
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #111;
            margin: 0;
        }

        /* Carousel Layout Styles */
        .happy-customers-carousel {
            width: 100%;
            overflow: hidden;
        }
        .happy-customers-carousel .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        /* Forces identical height and crops images cleanly without distortion */
        .happy-customers-carousel img {
            width: 100%;
            height: 400px; /* Default desktop height */
            object-fit: cover; /* Crops image dynamically to fill space */
            border-radius: 8px;
            display: block;
        }
        
        /* Adjust height proportionally on smaller screens */
        @media (max-width: 768px) {
            .happy-customers-carousel img {
                height: 300px;
            }
        }
        
        /* Style navigation buttons */
        .happy-customers-container .swiper-button-next,
        .happy-customers-container .swiper-button-prev {
            color: #333;
        }
    </style>

    <div class="happy-customers-container">
        <?php if (!empty($atts['title'])) : ?>
            <div class="happy-customers__header">
                <h2 class="happy-customers__title"><?php echo esc_html($atts['title']); ?></h2>
            </div>
        <?php endif; ?>

        <div class="swiper happy-customers-carousel">
            <div class="swiper-wrapper">
                <?php foreach ($images as $index => $image_url) : ?>
                    <div class="swiper-slide">
                        <img src="<?php echo esc_url($image_url); ?>" alt="Happy Customer <?php echo esc_attr($index + 1); ?>" />
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Carousel Navigation and Pagination -->
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Verify Swiper is loaded before initializing
            if (typeof Swiper !== 'undefined') {
                new Swiper('.happy-customers-carousel', {
                    slidesPerView: 1, // Mobile (Default view)
                    spaceBetween: 15,
                    loop: true,
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    // Responsive breakpoints matching your requested column configurations
                    breakpoints: {
                        // When screen width is >= 768px (Tablets)
                        768: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        // When screen width is >= 1024px (Desktop)
                        1024: {
                            slidesPerView: 4,
                            spaceBetween: 30,
                        }
                    }
                });
            }
        });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('happy_customers', 'happy_customers_carousel_shortcode');
