<?php
/**
 * Section:   SERVICES – Handle Replacement
 * Shortcode: [service_handle_replacement]
 * Used on:   Handle Replacement (#385)
 * From:      WPCode snippet #363 "Handle Replacement Shortcode"
 */

function premium_handle_replacement_shortcode() {
    ob_start();
    ?>
    <style>
        .service-page-container {
            font-family: 'Montserrat', Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            color: #333;
            line-height: 1.6;
        }
        .service-hero {
            background: #111;
            color: #fff;
            padding: 50px 30px;
            border-radius: 8px;
            margin-bottom: 40px;
            border-left: 5px solid #d4af37;
        }
        .service-hero h1 {
            color: #d4af37;
            text-transform: uppercase;
            font-size: 2.2rem;
            margin: 0 0 10px 0;
            letter-spacing: 1.5px;
        }
        .service-hero p {
            font-size: 1.1rem;
            color: #ccc;
            margin: 0;
        }
        .service-details-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 45px;
        }
        @media (max-width: 768px) {
            .service-details-grid {
                grid-template-columns: 1fr;
            }
        }
        .process-steps h3, .sidebar-info h3 {
            text-transform: uppercase;
            color: #111;
            font-size: 1.4rem;
            letter-spacing: 1px;
            margin-top: 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .step-item {
            margin-bottom: 25px;
        }
        .step-number {
            font-weight: bold;
            color: #d4af37;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .sidebar-info {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #eee;
            align-self: start;
        }
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
        }
        .info-list li {
            margin-bottom: 12px;
            font-size: 0.95rem;
            border-bottom: 1px solid #eef;
            padding-bottom: 8px;
        }
        .info-list li strong {
            color: #111;
        }
        .pricing-table {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            margin-bottom: 25px;
            overflow: hidden;
        }
        .pricing-header {
            background: #111;
            color: #d4af37;
            padding: 10px 15px;
            font-weight: bold;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .pricing-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 0.95rem;
        }
        .pricing-row:last-child {
            border-bottom: none;
        }
        .pricing-label {
            color: #333;
            font-weight: 500;
        }
        .pricing-cost {
            color: #111;
            font-weight: bold;
        }
        .btn-action {
            display: block;
            text-align: center;
            padding: 12px 20px;
            background-color: #111;
            color: #fff;
            text-transform: uppercase;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
            border-radius: 4px;
            border: 1px solid #111;
            transition: all 0.3s;
        }
        .btn-action:hover {
            background-color: #d4af37;
            color: #111;
            border-color: #d4af37;
        }
    </style>

    <div class="service-page-container">
        <div class="service-hero">
            <h1>Handle Replacement</h1>
            <p>Restore structural strength, dynamic flexibility, and shock absorption to your favorite blade.</p>
        </div>

        <div class="service-details-grid">
            <div>
                <p>A damaged or broken handle severely dampens your bat's ping and can transmit painful vibrations to your hands. Rather than retiring a great piece of English Willow, our professional replacement service restores the blade's structural integrity.</p>
                
                <div class="process-steps">
                    <h3>Our Process</h3>
                    
                    <div class="step-item">
                        <div class="step-number">01. Precision Extraction</div>
                        <p>We carefully bore out and extract the old, damaged handle from the splice without compromising the shoulders or the core of the blade.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">02. Singapore Cane Selection</div>
                        <p>A new, premium multi-piece treble spring cane handle is selected. The layered design integrates rubber inserts to absorb impact and maximize whip.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">03. Alignment & Binding</div>
                        <p>The handle is aligned inside the splice using flexible epoxy resins, then securely bound under tension with high-strength thread before a fresh premium grip is fitted.</p>
                    </div>
                </div>
            </div>

            <div class="sidebar-info">
                <h3>Pricing & Details</h3>
                
                <div class="pricing-table">
                    <div class="pricing-header">Handle & Grip Pricing</div>
                    <div class="pricing-row">
                        <span class="pricing-label">Premium Handle Replacement</span>
                        <span class="pricing-cost">₹ 1500/-</span>
                    </div>
                    <div class="pricing-row">
                        <span class="pricing-label">New Grip Fitting</span>
                        <span class="pricing-cost">₹ 300/-</span>
                    </div>
                </div>

                <ul class="info-list">
                    <li><strong>Typical Turnaround:</strong> 3 - 5 Business Days</li>
                    <li><strong>Materials:</strong> Singapore Treble Spring Cane</li>
                </ul>
                <a class="btn-action" href="javascript:void(0)" onclick="window.valanceOpenBookingModal('Handle Replacement')">Book This Service</a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('service_handle_replacement', 'premium_handle_replacement_shortcode');
