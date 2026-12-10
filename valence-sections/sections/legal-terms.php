<?php
/**
 * Section:   LEGAL – Terms and Conditions
 * Shortcode: [terms_conditions]
 * Used on:   Terms and Conditions (#300)
 * From:      WPCode snippet #285 "Terms and conditions short code"
 */

// Shortcode for Terms & Conditions: [terms_conditions]
add_shortcode('terms_conditions', function() {
    ob_start(); ?>
    <style>
        .terms-container {
            line-height: 1.8;
            color: #3a3a3a;
            max-width: 860px;
            margin: 40px auto;
            font-family: 'Segoe UI', sans-serif;
            padding: 0 20px;
        }
        .terms-hero {
            background: black;
            border-radius: 12px;
            padding: 48px 40px;
            margin-bottom: 40px;
            text-align: center;
        }
        .terms-hero h1 {
            color: #ffffff;
            font-size: 2.2rem;
            margin: 0 0 10px 0;
            letter-spacing: 0.5px;
        }
        .terms-hero p {
            color: #a0aec0;
            margin: 0;
            font-size: 0.95rem;
        }
        .terms-badge {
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
        .terms-section {
            background: #ffffff;
            border: 1px solid #e8ecf0;
            border-radius: 10px;
            padding: 28px 32px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s ease;
        }
        .terms-section:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .terms-section h2 {
            color: #1a1a2e;
            font-size: 1.15rem;
            margin: 0 0 14px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .terms-section h2 .section-num {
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
        .terms-section p {
            margin: 0 0 12px 0;
            color: #555;
            font-size: 0.95rem;
        }
        .terms-section p:last-child {
            margin-bottom: 0;
        }
        .terms-section ul {
            margin: 8px 0 12px 0;
            padding-left: 20px;
            color: #555;
            font-size: 0.95rem;
        }
        .terms-section ul li {
            margin-bottom: 6px;
        }
        .terms-highlight {
            background: #f0f4ff;
            border-left: 4px solid #1a1a2e;
            border-radius: 0 8px 8px 0;
            padding: 14px 18px;
            margin-top: 12px;
            font-size: 0.9rem;
            color: #444;
        }
        .terms-warning {
            background: #fff8f0;
            border-left: 4px solid #e67e22;
            border-radius: 0 8px 8px 0;
            padding: 14px 18px;
            margin-top: 12px;
            font-size: 0.9rem;
            color: #7a4a1e;
        }
        .terms-contact-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
            border: 1px solid #d0d8ff;
            border-radius: 10px;
            padding: 24px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .terms-contact-card .contact-icon {
            font-size: 2rem;
            flex-shrink: 0;
        }
        .terms-contact-card .contact-info strong {
            display: block;
            color: #1a1a2e;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .terms-contact-card .contact-info a {
            color: #3a56d4;
            text-decoration: none;
            font-size: 0.95rem;
        }
        .terms-contact-card .contact-info a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .terms-hero { padding: 32px 20px; }
            .terms-hero h1 { font-size: 1.6rem; }
            .terms-section { padding: 20px 18px; }
        }
    </style>

    <div class="terms-container">

        <!-- Hero Header -->
        <div class="terms-hero">
            <span class="terms-badge">Legal</span>
            <h1>Terms &amp; Conditions</h1>
            <p>Last Updated: <?php echo date('F j, Y'); ?></p>
        </div>

        <!-- Intro -->
        <div class="terms-section">
            <p>Welcome to <strong>Valence Asta Sports</strong>. By accessing or using our website at <strong>valenceasta.com</strong>, browsing our products, or placing an order, you agree to be bound by these Terms &amp; Conditions. Please read them carefully before using our site.</p>
            <p>If you do not agree to any part of these terms, please discontinue use of our website immediately.</p>
        </div>

        <!-- 1. Use of Site -->
        <div class="terms-section">
            <h2><span class="section-num">1</span> Use of Website</h2>
            <p>The content on this website is provided for your general information and use only. By using this site, you agree that you will not:</p>
            <ul>
                <li>Use the site for any unlawful or fraudulent purpose</li>
                <li>Attempt to gain unauthorised access to any part of the website or its related systems</li>
                <li>Reproduce, duplicate, or redistribute any content without our prior written consent</li>
                <li>Transmit any harmful, offensive, or disruptive material through the site</li>
            </ul>
            <p>We reserve the right to restrict or terminate access to the site for any user who violates these terms.</p>
        </div>

        <!-- 2. Products & Pricing -->
        <div class="terms-section">
            <h2><span class="section-num">2</span> Products &amp; Pricing</h2>
            <p>All Valence Asta bats are handcrafted and subject to availability. We reserve the right to:</p>
            <ul>
                <li>Modify, discontinue, or update any product or its specifications at any time without prior notice</li>
                <li>Adjust pricing on any product at any time</li>
                <li>Limit quantities of any product available for purchase</li>
            </ul>
            <p>While we make every effort to ensure accuracy, we are not liable for any typographical errors in product descriptions, specifications, or pricing. In the event of a pricing error, we reserve the right to cancel the affected order and issue a full refund.</p>
            <div class="terms-highlight">
                🏏 Product images are for illustrative purposes only. Due to the handcrafted nature of our bats, minor variations in grain pattern, colour, and finish are expected and are not grounds for return.
            </div>
        </div>

        <!-- 3. Orders & Payments -->
        <div class="terms-section">
            <h2><span class="section-num">3</span> Orders &amp; Payments</h2>
            <p>By placing an order on our website, you confirm that:</p>
            <ul>
                <li>You are legally capable of entering into a binding contract</li>
                <li>The payment details provided are accurate and belong to you</li>
                <li>You authorise us to charge the total order amount including applicable taxes and shipping</li>
            </ul>
            <p>All orders are subject to acceptance and availability. We reserve the right to refuse or cancel any order at our discretion. You will be notified and fully refunded if this occurs.</p>
            <p>Payments are processed securely via our payment gateway. Valence Asta does not store your card or banking details on our servers.</p>
        </div>

        <!-- 4. Custom Bat Orders -->
        <div class="terms-section">
            <h2><span class="section-num">4</span> Custom Bat Orders</h2>
            <p>Custom bat orders are built to your individual specifications and are therefore <strong>non-cancellable and non-refundable</strong> once production has commenced.</p>
            <ul>
                <li>You will be asked to confirm all specifications (weight, handle type, toe shape, etc.) before we begin crafting your bat.</li>
                <li>Any changes to specifications after confirmation may not be possible and could incur additional charges.</li>
                <li>Lead times for custom orders will be communicated at the time of order and are estimates, not guarantees.</li>
            </ul>
            <div class="terms-warning">
                ⚠️ Please review all custom specifications carefully before confirming your order. We cannot accept responsibility for errors in specifications submitted by the customer.
            </div>
        </div>

        <!-- 5. Intellectual Property -->
        <div class="terms-section">
            <h2><span class="section-num">5</span> Intellectual Property</h2>
            <p>All content on this website — including but not limited to the Valence Asta logo, product names, photographs, design elements, graphics, and written content — is the exclusive intellectual property of <strong>Valence Asta</strong> and is protected under applicable copyright and trademark laws.</p>
            <p>You may not:</p>
            <ul>
                <li>Copy, reproduce, or republish any content from this site without prior written permission</li>
                <li>Use the Valence Asta name, logo, or branding in any manner that implies endorsement or affiliation</li>
                <li>Use our product images for commercial purposes without explicit consent</li>
            </ul>
            <p>Unauthorised use of our intellectual property may result in legal action.</p>
        </div>

        <!-- 6. Limitation of Liability -->
        <div class="terms-section">
            <h2><span class="section-num">6</span> Limitation of Liability</h2>
            <p>To the fullest extent permitted by law, <strong>Valence Asta</strong> shall not be liable for any:</p>
            <ul>
                <li>Indirect, incidental, or consequential damages arising from the use of our website or products</li>
                <li>Loss of data, revenue, or profits resulting from use of or inability to use this site</li>
                <li>Injuries arising from improper use, inadequate maintenance, or unauthorised modification of our cricket bats</li>
                <li>Damage caused by third-party courier services during transit (subject to our Shipping &amp; Returns policy)</li>
            </ul>
            <div class="terms-highlight">
                🏏 Cricket is a physical sport. All Valence Asta bats are designed and tested for standard cricket use. We strongly recommend following proper bat care guidelines — knocking in, oiling, and use of a bat cover — to maintain the longevity of your bat.
            </div>
        </div>

        <!-- 7. Governing Law -->
        <div class="terms-section">
            <h2><span class="section-num">7</span> Governing Law</h2>
            <p>These Terms &amp; Conditions are governed by and construed in accordance with the laws of <strong>India</strong>. Any disputes arising from your use of this website or purchase of our products shall be subject to the exclusive jurisdiction of the courts of <strong>Hyderabad, Telangana</strong>.</p>
        </div>

        <!-- 8. Changes to Terms -->
        <div class="terms-section">
            <h2><span class="section-num">8</span> Changes to These Terms</h2>
            <p>We reserve the right to update or modify these Terms &amp; Conditions at any time without prior notice. Changes will be effective immediately upon being posted to this page. The "Last Updated" date at the top will reflect the most recent revision.</p>
            <p>We encourage you to review these terms periodically. Continued use of the website following any changes constitutes your acceptance of the revised terms.</p>
        </div>

        <!-- 9. Contact -->
        <div class="terms-section">
            <h2><span class="section-num">9</span> Contact Us</h2>
            <p>If you have any questions about these Terms &amp; Conditions, please get in touch:</p>
            <div class="terms-contact-card">
                <span class="contact-icon">✉️</span>
                <div class="contact-info">
                    <strong>Valence Asta</strong>
                    <a href="mailto:hello@valenceasta.com">hello@valenceasta.com</a>
                    <span style="display:block; color:#666; font-size:0.85rem; margin-top:4px;">Hyderabad, Telangana, India</span>
                </div>
            </div>
        </div>

    </div>
    <?php
    return ob_get_clean();
});
