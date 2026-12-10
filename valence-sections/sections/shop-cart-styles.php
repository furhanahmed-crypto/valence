<?php
/**
 * Section:   SHOP – Cart Styles
 * Shortcode: none (hooks only)
 * Used on:   Cart (#34) (wp_head hook, no shortcode)
 * From:      WPCode snippet #200 "Cart page"
 */

/**
 * VALANCE - Premium Cart Page Styling
 * Makes WooCommerce cart page aesthetic and responsive
 * 
 * Add to Code Snippets plugin
 */

if (!defined('ABSPATH')) exit;

// Add custom cart page styles
add_action('wp_head', function() {
    if (!is_cart()) return;
    ?>
    <style>
    /* ==========================================
       VALANCE CART PAGE - PREMIUM STYLING
       ========================================== */
    
    :root {
        --vc-primary: #111;
        --vc-accent: #c41e3a;
        --vc-success: #10b981;
        --vc-bg: #f8f9fa;
        --vc-card: #fff;
        --vc-border: #e5e7eb;
        --vc-text: #111;
        --vc-muted: #6b7280;
        --vc-radius: 12px;
    }
    
    /* Page Container */
    .woocommerce-cart .woocommerce,
    .woocommerce-cart .entry-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    
    /* Page Title */
    .woocommerce-cart .entry-title,
    .woocommerce-cart .page-title,
    .woocommerce-cart h1.wp-block-post-title {
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 40px;
        color: var(--vc-text);
    }
    
    /* ==========================================
       EMPTY CART STATE
       ========================================== */
    
    .woocommerce-cart .cart-empty.woocommerce-info,
    .woocommerce-cart .wc-empty-cart-message {
        background: none !important;
        border: none !important;
        text-align: center;
        padding: 60px 20px !important;
        margin: 0 auto 40px !important;
        max-width: 500px;
    }
    
    .woocommerce-cart .cart-empty.woocommerce-info::before,
    .woocommerce-cart .wc-empty-cart-message::before {
        content: "🛒";
        font-size: 80px;
        display: block;
        margin-bottom: 24px;
        filter: grayscale(1);
        opacity: 0.3;
    }
    
    .woocommerce-cart .cart-empty,
    .woocommerce-cart .wc-empty-cart-message p {
        font-size: 28px !important;
        font-weight: 700 !important;
        color: var(--vc-text) !important;
        margin-bottom: 16px;
    }
    
    /* Return to shop button */
    .woocommerce-cart .return-to-shop,
    .woocommerce-cart .wc-backward {
        text-align: center;
        margin-top: 24px;
    }
    
    .woocommerce-cart .return-to-shop a,
    .woocommerce-cart a.wc-backward {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 32px;
        background: var(--vc-primary);
        color: #fff !important;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .woocommerce-cart .return-to-shop a:hover,
    .woocommerce-cart a.wc-backward:hover {
        background: #333;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    /* ==========================================
       CART TABLE (When cart has items)
       ========================================== */
    
    .woocommerce-cart table.shop_table {
        border: none !important;
        border-collapse: separate;
        border-spacing: 0;
        background: var(--vc-card);
        border-radius: var(--vc-radius);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        margin-bottom: 30px;
    }
    
    .woocommerce-cart table.shop_table thead {
        background: var(--vc-bg);
    }
    
    .woocommerce-cart table.shop_table th {
        padding: 18px 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--vc-muted);
        border: none !important;
    }
    
    .woocommerce-cart table.shop_table td {
        padding: 24px 20px;
        border: none !important;
        border-bottom: 1px solid var(--vc-border) !important;
        vertical-align: middle;
    }
    
    .woocommerce-cart table.shop_table tr:last-child td {
        border-bottom: none !important;
    }
    
    /* Product Image */
    .woocommerce-cart table.shop_table .product-thumbnail {
        width: 100px;
    }
    
    .woocommerce-cart table.shop_table .product-thumbnail img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        background: var(--vc-bg);
        border-radius: 8px;
        padding: 8px;
    }
    
    /* Product Name */
    .woocommerce-cart table.shop_table .product-name {
        font-weight: 600;
    }
    
    .woocommerce-cart table.shop_table .product-name a {
        color: var(--vc-text);
        text-decoration: none;
        font-size: 16px;
        transition: color 0.2s;
    }
    
    .woocommerce-cart table.shop_table .product-name a:hover {
        color: var(--vc-accent);
    }
    
    /* Product Price */
    .woocommerce-cart table.shop_table .product-price,
    .woocommerce-cart table.shop_table .product-subtotal {
        font-size: 16px;
        font-weight: 600;
        color: var(--vc-text);
    }
    
    /* Quantity Input */
    .woocommerce-cart table.shop_table .quantity {
        display: flex;
        align-items: center;
        gap: 0;
    }
    
    .woocommerce-cart table.shop_table .quantity .qty {
        width: 60px;
        height: 44px;
        text-align: center;
        border: 1px solid var(--vc-border);
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        -moz-appearance: textfield;
    }
    
    .woocommerce-cart table.shop_table .quantity .qty::-webkit-outer-spin-button,
    .woocommerce-cart table.shop_table .quantity .qty::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    /* Remove Button */
    .woocommerce-cart table.shop_table .product-remove a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: #fef2f2;
        color: #ef4444 !important;
        border-radius: 50%;
        font-size: 20px;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .woocommerce-cart table.shop_table .product-remove a:hover {
        background: #ef4444;
        color: #fff !important;
        transform: scale(1.1);
    }
    
    /* Actions Row */
    .woocommerce-cart table.shop_table td.actions {
        padding: 20px;
        background: var(--vc-bg);
    }
    
    /* Coupon */
    .woocommerce-cart .coupon {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .woocommerce-cart .coupon label {
        display: none;
    }
    
    .woocommerce-cart .coupon #coupon_code {
        flex: 1;
        min-width: 180px;
        padding: 12px 16px;
        border: 1px solid var(--vc-border);
        border-radius: 8px;
        font-size: 14px;
    }
    
    .woocommerce-cart .coupon #coupon_code:focus {
        outline: none;
        border-color: var(--vc-primary);
    }
    
    .woocommerce-cart .coupon button,
    .woocommerce-cart button[name="update_cart"] {
        padding: 12px 24px;
        background: var(--vc-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .woocommerce-cart .coupon button:hover,
    .woocommerce-cart button[name="update_cart"]:hover {
        background: #333;
    }
    
    .woocommerce-cart button[name="update_cart"]:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* ==========================================
       CART TOTALS
       ========================================== */
    
    .woocommerce-cart .cart_totals {
        float: none !important;
        width: 100% !important;
        max-width: 450px;
        margin-left: auto;
    }
    
    .woocommerce-cart .cart_totals > h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--vc-text);
    }
    
    .woocommerce-cart .cart_totals table {
        background: var(--vc-card);
        border-radius: var(--vc-radius);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: none !important;
    }
    
    .woocommerce-cart .cart_totals th,
    .woocommerce-cart .cart_totals td {
        padding: 18px 20px !important;
        border: none !important;
        border-bottom: 1px solid var(--vc-border) !important;
    }
    
    .woocommerce-cart .cart_totals th {
        font-size: 14px;
        font-weight: 600;
        color: var(--vc-muted);
        text-align: left;
        width: 40%;
    }
    
    .woocommerce-cart .cart_totals td {
        font-size: 16px;
        font-weight: 600;
        color: var(--vc-text);
        text-align: right;
    }
    
    .woocommerce-cart .cart_totals .order-total th,
    .woocommerce-cart .cart_totals .order-total td {
        font-size: 18px;
        font-weight: 700;
        border-bottom: none !important;
        background: var(--vc-bg);
    }
    
    /* Checkout Button */
    .woocommerce-cart .wc-proceed-to-checkout {
        padding: 0;
        margin-top: 20px;
    }
    
    .woocommerce-cart .wc-proceed-to-checkout a {
        display: block;
        width: 100%;
        padding: 18px 24px;
        background: var(--vc-primary);
        color: #fff !important;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s;
    }
    
    .woocommerce-cart .wc-proceed-to-checkout a:hover {
        background: #333;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    
    /* ==========================================
       CROSS-SELLS / NEW IN STORE
       ========================================== */
    
    .woocommerce-cart .cross-sells,
    .woocommerce-cart .products,
    .woocommerce-cart section.related {
        clear: both;
        padding-top: 60px;
        margin-top: 60px;
        border-top: 1px solid var(--vc-border);
    }
    
    .woocommerce-cart .cross-sells > h2,
    .woocommerce-cart section h2,
    .woocommerce-cart .related > h2 {
        font-size: 28px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 40px;
        color: var(--vc-text);
    }
    
    .woocommerce-cart .cross-sells ul.products,
    .woocommerce-cart ul.products {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    @media (max-width: 1024px) {
        .woocommerce-cart .cross-sells ul.products,
        .woocommerce-cart ul.products {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .woocommerce-cart .cross-sells ul.products,
        .woocommerce-cart ul.products {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
    }
    
    @media (max-width: 480px) {
        .woocommerce-cart .cross-sells ul.products,
        .woocommerce-cart ul.products {
            grid-template-columns: 1fr;
        }
    }
    
    .woocommerce-cart ul.products li.product {
        background: var(--vc-card);
        border-radius: var(--vc-radius);
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        position: relative;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    
    .woocommerce-cart ul.products li.product:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }
    
    /* Sale Badge */
    .woocommerce-cart ul.products li.product .onsale {
        position: absolute;
        top: 12px;
        left: 12px;
        background: var(--vc-primary);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 4px;
        text-transform: uppercase;
        z-index: 2;
        margin: 0;
        min-height: auto;
        min-width: auto;
        line-height: 1;
    }
    
    /* Product Image */
    .woocommerce-cart ul.products li.product a img,
    .woocommerce-cart ul.products li.product > a > img {
        width: 100% !important;
        height: 220px !important;
        object-fit: contain;
        padding: 20px;
        background: var(--vc-bg);
        margin: 0 !important;
        display: block;
    }
    
    @media (max-width: 768px) {
        .woocommerce-cart ul.products li.product a img,
        .woocommerce-cart ul.products li.product > a > img {
            height: 180px !important;
        }
    }
    
    /* Product Title */
    .woocommerce-cart ul.products li.product .woocommerce-loop-product__title,
    .woocommerce-cart ul.products li.product h2 {
        font-size: 15px !important;
        font-weight: 600 !important;
        margin: 16px 16px 8px !important;
        padding: 0 !important;
        color: var(--vc-text);
        line-height: 1.4;
        height: 42px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    /* Product Price */
    .woocommerce-cart ul.products li.product .price {
        margin: 0 16px 12px !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        color: var(--vc-text);
    }
    
    .woocommerce-cart ul.products li.product .price del {
        font-size: 14px;
        font-weight: 400;
        color: var(--vc-muted);
        margin-right: 8px;
    }
    
    .woocommerce-cart ul.products li.product .price ins {
        text-decoration: none;
        font-weight: 700;
    }
    
    /* Add to Cart Button */
    .woocommerce-cart ul.products li.product .button,
    .woocommerce-cart ul.products li.product a.add_to_cart_button {
        display: block;
        margin: 0 16px 16px !important;
        padding: 12px 16px !important;
        background: #fff !important;
        color: var(--vc-primary) !important;
        border: 2px solid var(--vc-primary) !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s !important;
        width: calc(100% - 32px) !important;
    }
    
    .woocommerce-cart ul.products li.product .button:hover,
    .woocommerce-cart ul.products li.product a.add_to_cart_button:hover {
        background: var(--vc-primary) !important;
        color: #fff !important;
    }
    
    .woocommerce-cart ul.products li.product .added_to_cart {
        display: block;
        margin: -8px 16px 16px;
        font-size: 12px;
        color: var(--vc-success);
        text-align: center;
        font-weight: 600;
    }
    
    /* ==========================================
       RESPONSIVE CART TABLE
       ========================================== */
    
    @media (max-width: 768px) {
        .woocommerce-cart table.shop_table,
        .woocommerce-cart table.shop_table thead,
        .woocommerce-cart table.shop_table tbody,
        .woocommerce-cart table.shop_table th,
        .woocommerce-cart table.shop_table td,
        .woocommerce-cart table.shop_table tr {
            display: block;
        }
        
        .woocommerce-cart table.shop_table thead {
            display: none;
        }
        
        .woocommerce-cart table.shop_table tr {
            margin-bottom: 16px;
            border: 1px solid var(--vc-border);
            border-radius: var(--vc-radius);
            overflow: hidden;
        }
        
        .woocommerce-cart table.shop_table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 16px;
            text-align: right;
            border-bottom: 1px solid var(--vc-border) !important;
        }
        
        .woocommerce-cart table.shop_table td::before {
            content: attr(data-title);
            font-weight: 600;
            color: var(--vc-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .woocommerce-cart table.shop_table td.product-thumbnail {
            justify-content: center;
            background: var(--vc-bg);
        }
        
        .woocommerce-cart table.shop_table td.product-thumbnail::before {
            display: none;
        }
        
        .woocommerce-cart table.shop_table .product-thumbnail img {
            width: 100px;
            height: 100px;
        }
        
        .woocommerce-cart table.shop_table td.product-remove {
            justify-content: center;
            background: #fef2f2;
        }
        
        .woocommerce-cart table.shop_table td.product-remove::before {
            display: none;
        }
        
        .woocommerce-cart table.shop_table td.actions {
            flex-direction: column;
            gap: 12px;
        }
        
        .woocommerce-cart table.shop_table td.actions::before {
            display: none;
        }
        
        .woocommerce-cart .coupon {
            width: 100%;
            flex-direction: column;
        }
        
        .woocommerce-cart button[name="update_cart"] {
            width: 100%;
        }
        
        .woocommerce-cart .cart_totals {
            max-width: 100%;
            margin-top: 20px;
        }
    }
    
    /* ==========================================
       NOTICES & MESSAGES
       ========================================== */
    
    .woocommerce-cart .woocommerce-message,
    .woocommerce-cart .woocommerce-info,
    .woocommerce-cart .woocommerce-error {
        padding: 16px 20px;
        margin-bottom: 24px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .woocommerce-cart .woocommerce-message {
        background: #d1fae5;
        color: #065f46;
    }
    
    .woocommerce-cart .woocommerce-info {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .woocommerce-cart .woocommerce-error {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .woocommerce-cart .woocommerce-message::before,
    .woocommerce-cart .woocommerce-info::before,
    .woocommerce-cart .woocommerce-error::before {
        display: none;
    }
    
    /* ==========================================
       LOADING STATE
       ========================================== */
    
    .woocommerce-cart .blockUI.blockOverlay {
        background: rgba(255,255,255,0.8) !important;
    }
    
    .woocommerce-cart .loader {
        display: none !important;
    }
    
    /* ==========================================
       ANIMATIONS
       ========================================== */
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .woocommerce-cart table.shop_table,
    .woocommerce-cart .cart_totals,
    .woocommerce-cart ul.products li.product {
        animation: fadeIn 0.4s ease;
    }
    </style>
    <?php
});

// Add data-title attributes for responsive table
add_filter('woocommerce_cart_item_name', function($name, $cart_item, $cart_item_key) {
    return $name;
}, 10, 3);

// Customize empty cart message
add_filter('wc_empty_cart_message', function($message) {
    return '<div style="text-align:center;">
        <div style="font-size:80px;margin-bottom:20px;opacity:0.2;">🛒</div>
        <p style="font-size:28px;font-weight:700;margin:0 0 10px;">Your cart is currently empty!</p>
        <p style="font-size:16px;color:#6b7280;margin:0;">Looks like you haven\'t added anything to your cart yet.</p>
    </div>';
});

// Add responsive data attributes via JS
add_action('wp_footer', function() {
    if (!is_cart()) return;
    ?>
    <script>
    jQuery(document).ready(function($) {
        // Add data-title attributes for responsive
        $('.woocommerce-cart table.shop_table td.product-thumbnail').attr('data-title', '');
        $('.woocommerce-cart table.shop_table td.product-name').attr('data-title', 'Product');
        $('.woocommerce-cart table.shop_table td.product-price').attr('data-title', 'Price');
        $('.woocommerce-cart table.shop_table td.product-quantity').attr('data-title', 'Quantity');
        $('.woocommerce-cart table.shop_table td.product-subtotal').attr('data-title', 'Subtotal');
        $('.woocommerce-cart table.shop_table td.product-remove').attr('data-title', '');
    });
    </script>
    <?php
});
