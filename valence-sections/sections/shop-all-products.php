<?php
/**
 * Section:   SHOP – All Products
 * Shortcode: [all_products]
 * Used on:   All Products (#76)
 * From:      WPCode snippet #75 "All Products Page"
 */


/**
 * All Products Display - WooCommerce
 * Usage: [all_products]
 * 
 * Displays all WooCommerce products in a grid
 * Clicking on any product redirects to its product page
 * 
 * Add this code to your theme's functions.php
 */

function display_all_products_shortcode($atts) {
    // Check if WooCommerce is active
    if (!class_exists('WooCommerce')) {
        return '<p>WooCommerce is not active.</p>';
    }
    
    // Shortcode attributes
    $atts = shortcode_atts(array(
        'per_page' => -1, // -1 means all products, or set a number like 12
        'columns' => 4,   // Number of columns in grid
        'orderby' => 'date', // date, title, price, popularity, rating
        'order' => 'DESC',   // ASC or DESC
    ), $atts);
    
    // Query arguments
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $atts['per_page'],
        'orderby' => $atts['orderby'],
        'order' => $atts['order'],
        'post_status' => 'publish',
    );
    
    // Get products
    $products = new WP_Query($args);
    
    if (!$products->have_posts()) {
        return '<p>No products found.</p>';
    }
    
    ob_start();
    ?>
    
    <div class="all-products-container">
        
        <!-- Products Grid -->
        <div class="products-grid" data-columns="<?php echo esc_attr($atts['columns']); ?>">
            
            <?php while ($products->have_posts()) : $products->the_post(); 
                global $product;
                
                // Get product data
                $product_id = get_the_ID();
                $product_name = get_the_title();
                $product_link = get_permalink();
                $product_price = $product->get_price_html();
                $product_image = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'medium');
                $image_url = $product_image ? $product_image[0] : wc_placeholder_img_src();
                
                // Check if on sale
                $is_on_sale = $product->is_on_sale();
                
                // Get stock status
                $stock_status = $product->get_stock_status();
            ?>
            
            <div class="product-card">
                <a href="<?php echo esc_url($product_link); ?>" class="product-link">
                    
                    <!-- Sale Badge -->
                    <?php if ($is_on_sale) : ?>
                        <span class="sale-badge">Sale</span>
                    <?php endif; ?>
                    
                    <!-- Stock Badge -->
                    <?php if ($stock_status === 'outofstock') : ?>
                        <span class="stock-badge out-of-stock">Out of Stock</span>
                    <?php endif; ?>
                    
                    <!-- Product Image -->
                    <div class="product-image">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product_name); ?>">
                    </div>
                    
                    <!-- Product Info -->
                    <div class="product-info">
                        <h3 class="product-title"><?php echo esc_html($product_name); ?></h3>
                        
                        <!-- Product Price -->
                        <div class="product-price">
                            <?php echo $product_price; ?>
                        </div>
                        
                        <!-- Product Rating -->
                        <?php if ($product->get_average_rating()) : ?>
                            <div class="product-rating">
                                <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                                <span class="rating-count">(<?php echo $product->get_review_count(); ?>)</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                </a>
            </div>
            
            <?php endwhile; wp_reset_postdata(); ?>
            
        </div>
        
    </div>
    
    <style>
        .all-products-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(<?php echo esc_attr($atts['columns']); ?>, 1fr);
            gap: 30px;
        }
        
        .product-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        .product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        /* Sale Badge */
        .sale-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #d32f2f;
            color: #fff;
            padding: 5px 15px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 4px;
            z-index: 10;
        }
        
        /* Stock Badge */
        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #666;
            color: #fff;
            padding: 5px 15px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 4px;
            z-index: 10;
        }
        
        /* Product Image */
        .product-image {
            width: 100%;
            height: 300px;
            background: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .product-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        /* Product Info */
        .product-info {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1rem;
            font-weight: 600;
            margin: 0 0 10px 0;
            line-height: 1.4;
            min-height: 45px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        
        .product-price del {
            color: #999;
            font-weight: 400;
            margin-right: 10px;
        }
        
        .product-price ins {
            text-decoration: none;
            color: #d32f2f;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
        }
        
        .product-rating .star-rating {
            font-size: 0.9rem;
        }
        
        .rating-count {
            color: #666;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 25px;
            }
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            
            .product-image {
                height: 250px;
            }
            
            .product-title {
                font-size: 0.95rem;
                min-height: 40px;
            }
        }
        
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .all-products-container {
                padding: 20px 15px;
            }
        }
    </style>
    
    <?php
    return ob_get_clean();
}
add_shortcode('all_products', 'display_all_products_shortcode');
