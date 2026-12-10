<?php
/**
 * Section:   LEGAL – Shipping and Returns
 * Shortcode: [shipping_policy]
 * Used on:   Shipping and returns (#305)
 * From:      WPCode snippet #286 "Shipping and returns Shortcode"
 */

if ( ! shortcode_exists( 'shipping_policy' ) ) {
    add_shortcode('shipping_policy', function() {
        ob_start(); ?>
        <style>
            .shipping-container {
                line-height: 1.8;
                color: #3a3a3a;
                max-width: 860px;
                margin: 40px auto;
                font-family: 'Segoe UI', sans-serif;
                padding: 0 20px;
            }
            .shipping-hero {
                background: black;
                border-radius: 12px;
                padding: 48px 40px;
                margin-bottom: 40px;
                text-align: center;
            }
            .shipping-hero h1 {
                color: #ffffff;
                font-size: 2.2rem;
                margin: 0 0 10px 0;
                letter-spacing: 0.5px;
            }
            .shipping-hero p {
                color: #a0aec0;
                margin: 0;
                font-size: 0.95rem;
            }
            .shipping-badge {
                display: inline-block;
                background: rgba(255,255,255,0.1);
                color: #cbd5e0;
                font-size: 0.8rem;
                padding: 4px 14px;
                border-radius: 20px;
                margin-bottom: 16px;
                letter-spacing: 1px;
                text-transform: uppercase;
            }
            .shipping-section {
                background: #ffffff;
                border: 1px solid #e8ecf0;
                border-radius: 10px;
                padding: 28px 32px;
                margin-bottom: 20px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.04);
                transition: box-shadow 0.2s ease;
            }
            .shipping-section:hover {
                box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            }
            .shipping-section h2 {
                color: #1a1a2e;
                font-size: 1.15rem;
                margin: 0 0 14px 0;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .shipping-section h2 .section-num {
                background: #1a1a2e;
                color: #fff;
                font-size: 0.75rem;
                font-weight: 700;
                width: 26px;
                height: 26px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .shipping-section p {
                margin: 0 0 12px 0;
                color: #555;
                font-size: 0.95rem;
            }
            .shipping-section p:last-child {
                margin-bottom: 0;
            }
            .shipping-section ul {
                margin: 8px 0 12px 0;
                padding-left: 20px;
                color: #555;
                font-size: 0.95rem;
            }
            .shipping-section ul li {
                margin-bottom: 6px;
            }
            .shipping-highlight {
                background: #f0f4ff;
                border-left: 4px solid #1a1a2e;
                border-radius: 0 8px 8px 0;
                padding: 14px 18px;
                margin-top: 12px;
                font-size: 0.9rem;
                color: #444;
            }
            .shipping-warning {
                background: #fff8f0;
                border-left: 4px solid #e67e22;
                border-radius: 0 8px 8px 0;
                padding: 14px 18px;
                margin-top: 12px;
                font-size: 0.9rem;
                color: #7a4a1e;
            }
            .shipping-info-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                margin-top: 14px;
            }
            .shipping-info-card {
                background: #f8f9ff;
                border: 1px solid #e0e6ff;
                border-radius: 8px;
                padding: 16px;
                text-align: center;
            }
            .shipping-info-card .info-icon {
                font-size: 1.6rem;
                margin-bottom: 6px;
            }
            .shipping-info-card .info-label {
                font-size: 0.75rem;
                color: #888;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 4px;
            }
            .shipping-info-card .info-value {
                font-size: 0.95rem;
                font-weight: 600;
                color: #1a1a2e;
            }
            .shipping-contact-card {
                background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
                border: 1px solid #d0d8ff;
                border-radius: 10px;
                padding: 24px 28px;
                display: flex;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
            }
            .shipping-contact-card .contact-icon {
                font-size: 2rem;
                flex-shrink: 0;
            }
            .shipping-contact-card .contact-info strong {
                display: block;
                color: #1a1a2e;
                font-size: 1rem;
                margin-bottom: 4px;
            }
            .shipping-contact-card .contact-info a {
                color: #3a56d4;
                text-decoration: none;
                font-size: 0.95rem;
            }
            .shipping-contact-card .contact-info a:hover {
                text-decoration: underline;
            }
            @media (max-width: 600px) {
                .shipping-hero { padding: 32px 20px; }
                .shipping-hero h1 { font-size: 1.6rem; }
                .shipping-section { padding: 20px 18px; }
                .shipping-info-grid { grid-template-columns: 1fr 1fr; }
            }
        </style>

        <div class="shipping-container">

            <!-- Hero Header -->
            <div class="shipping-hero">
                <span class="shipping-badge">Shipping & Returns</span>
                <h1>Shipping & Returns Policy</h1>
                <p>Last Updated: <?php echo date('F j, Y'); ?></p>
            </div>

            <!-- Intro -->
            <div class="shipping-section">
                <p>At <strong>Valence Asta Sports</strong>, every bat is handcrafted with care and shipped with equal attention. Please read our shipping and returns policy carefully before placing your order. For any queries, our team is always happy to help.</p>
            </div>

            <!-- 1. Domestic Shipping -->
            <div class="shipping-section">
                <h2><span class="section-num">1</span> Domestic Shipping (India)</h2>
                <p>We deliver across India via trusted courier partners. Here's what to expect:</p>
                <div class="shipping-info-grid">
                    <div class="shipping-info-card">
                        <div class="info-icon">🏏</div>
                        <div class="info-label">Order Processing</div>
                        <div class="info-value">3–5 Business Days</div>
                    </div>
                    <div class="shipping-info-card">
                        <div class="info-icon">🚚</div>
                        <div class="info-label">Delivery Time</div>
                        <div class="info-value">5–7 Business Days</div>
                    </div>
                </div>
                <div class="shipping-highlight" style="margin-top:16px;">
                    📦 Custom bat orders may require additional lead time depending on the specifications. You will be notified via email once your order is dispatched with a tracking link.
                </div>
            </div>

            <!-- 2. International Shipping -->
            <div class="shipping-section">
                <h2><span class="section-num">2</span> International Shipping</h2>
                <p>We ship our handcrafted bats worldwide. Shipping rates and estimated delivery times are calculated at checkout based on your location and order weight.</p>
                <ul>
                    <li>International delivery typically takes <strong>10–21 business days</strong> depending on the destination country.</li>
                    <li>Customs duties, import taxes, or handling fees may apply — these are the responsibility of the buyer and are not included in our pricing.</li>
                    <li>We declare the accurate value of all shipments on customs forms as required by law.</li>
                </ul>
                <div class="shipping-warning">
                    ⚠️ Valence Asta is not responsible for any delays caused by customs clearance processes in the destination country.
                </div>
            </div>

            <!-- 3. Order Tracking -->
            <div class="shipping-section">
                <h2><span class="section-num">3</span> Order Tracking</h2>
                <p>Once your order is dispatched, you will receive a confirmation email with your tracking number and courier details. You can use this to monitor your shipment in real time.</p>
                <p>If you haven't received a dispatch email within the processing window, please check your spam folder or contact us at <a href="mailto:hello@valenceasta.com">hello@valenceasta.com</a>.</p>
            </div>

            <!-- 4. Returns & Replacements -->
            <div class="shipping-section">
                <h2><span class="section-num">4</span> Returns & Replacements</h2>
                <p>Due to the handcrafted nature of our cricket bats, we only accept returns in the case of a <strong>manufacturing defect</strong>. Defects must be reported within <strong>48 hours of delivery</strong> with supporting photos/video sent to <a href="mailto:hello@valenceasta.com">hello@valenceasta.com</a>.</p>
                <p>To be eligible for a return, the following conditions must be met:</p>
                <ul>
                    <li>The bat must be in its <strong>original, unused condition</strong> with all original packaging intact.</li>
                    <li>Bats that have been <strong>knocked-in, oiled, used in the nets, or played in a match</strong> are not eligible for return or exchange.</li>
                    <li>Custom bats are <strong>non-returnable</strong> unless a manufacturing defect is confirmed.</li>
                    <li>Return requests raised after 48 hours of delivery will not be accepted.</li>
                </ul>
                <div class="shipping-warning">
                    ⚠️ Natural willow characteristics such as grains, minor surface marks, or colour variation are not considered manufacturing defects and are not grounds for return.
                </div>
            </div>

            <!-- 5. Refund Process -->
            <div class="shipping-section">
                <h2><span class="section-num">5</span> Refund Process</h2>
                <p>Once your returned item is received and inspected by our team, we will notify you of the approval or rejection of your refund within <strong>3 business days</strong>.</p>
                <ul>
                    <li>If approved, refunds are processed to your <strong>original method of payment</strong> within <strong>7–10 business days</strong>.</li>
                    <li>Bank processing times may vary. Please allow a few additional days for the amount to reflect in your account.</li>
                    <li>Shipping charges are non-refundable unless the return is due to an error on our part.</li>
                </ul>
                <div class="shipping-highlight">
                    💳 If you paid via UPI, Net Banking, or Wallet, refunds will be credited to the same source account.
                </div>
            </div>

            <!-- 6. Damaged in Transit -->
            <div class="shipping-section">
                <h2><span class="section-num">6</span> Damaged in Transit</h2>
                <p>If your bat arrives damaged due to transit, please:</p>
                <ul>
                    <li>Do <strong>not</strong> discard the original packaging.</li>
                    <li>Take clear photos/video of the damage and the outer packaging.</li>
                    <li>Email us at <a href="mailto:hello@valenceasta.com">hello@valenceasta.com</a> within <strong>48 hours</strong> of delivery.</li>
                </ul>
                <p>We will raise a claim with the courier and arrange a replacement or refund as applicable.</p>
            </div>

            <!-- 7. Contact -->
            <div class="shipping-section">
                <h2><span class="section-num">7</span> Need Help?</h2>
                <p>For any shipping or returns related queries, reach out to us directly:</p>
                <div class="shipping-contact-card">
                    <span class="contact-icon">✉️</span>
                    <div class="contact-info">
                        <strong>Valence Asta Support</strong>
                        <a href="mailto:hello@valenceasta.com">hello@valenceasta.com</a>
                        <span style="display:block; color:#666; font-size:0.85rem; margin-top:4px;">Hyderabad, Telangana, India</span>
                    </div>
                </div>
            </div>

        </div>
        <?php
        return ob_get_clean();
    });
}
