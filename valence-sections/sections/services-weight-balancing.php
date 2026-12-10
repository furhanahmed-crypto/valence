<?php
/**
 * Section:   SERVICES – Weight Balancing
 * Shortcode: [service_weight_balancing]
 * Used on:   Weight Balancing (#366)
 * From:      WPCode snippet #364 "Weight Balancing Shortcode"
 */

function weight_balancing_shortcode() {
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
            <h1>Weight & Pickup Balancing</h1>
            <p>Optimize your swing speed and pickup without sacrificing critical spine height or edge profiles.</p>
        </div>

        <div class="service-details-grid">
            <div>
                <p>Dead weight is a number, but pickup is a feeling. A bat that feels light in your hands allows for faster reactions and cleaner timing. Our reshaping service removes unnecessary weight from calculated regions of the blade to make the pickup feel significantly lighter than the actual weight on the scale.</p>
                
                <div class="process-steps">
                    <h3>Our Process</h3>
                    
                    <div class="step-item">
                        <div class="step-number">01. Dynamic Weight Analysis</div>
                        <p>We weigh your bat and evaluate its existing pickup center. We discuss your stance and style of play to determine where weight should be targeted.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">02. Precision Shaving</div>
                        <p>Using specialty wood planes, we carefully shave wood from non-critical areas, such as creating subtle scallops behind the shoulders or softening the spine near the toe.</p>
                    </div>

                    <div class="step-item">
                        <div class="step-number">03. Sanding & Protection</div>
                        <p>After reaching the targeted balance, the wood is finished with progressively finer sandpapers, hand-buffed, and protected with standard structural sheets.</p>
                    </div>
                </div>
            </div>

            <div class="sidebar-info">
                <h3>Pricing & Details</h3>
                
                <div class="pricing-table">
                    <div class="pricing-header">Weight Balancing Pricing</div>
                    <div class="pricing-row">
                        <span class="pricing-label">Weight Reduction (up to 100 gms)</span>
                        <span class="pricing-cost">₹ 2000/-</span>
                    </div>
                </div>

                <ul class="info-list">
                    <li><strong>Typical Turnaround:</strong> 2 - 4 Business Days</li>
                    <li><strong>Techniques:</strong> Spine contouring & shoulder weight-reduction</li>
                    <li><strong>Includes:</strong> Balance analysis & custom re-sanding</li>
                </ul>
                <a class="btn-action" href="javascript:void(0)" onclick="window.valanceOpenBookingModal('Weight & Pickup Balancing')">Book This Service</a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('service_weight_balancing', 'weight_balancing_shortcode');
