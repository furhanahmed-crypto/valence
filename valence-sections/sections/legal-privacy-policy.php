<?php
/**
 * Section:   LEGAL – Privacy Policy
 * Shortcode: [privacy_policy]
 * Used on:   Privacy Policy (#291), WooCommerce privacy text
 * From:      WPCode snippet #284 "privacy policy shortcode"
 */

// Shortcode for Privacy Policy: [privacy_policy]
add_shortcode('privacy_policy', function() {
    ob_start(); ?>
    <style>
        .policy-container {
            line-height: 1.8;
            color: #3a3a3a;
            max-width: 860px;
            margin: 40px auto;
            font-family: 'Segoe UI', sans-serif;
            padding: 0 20px;
        }
        .policy-hero {
            background: black;
            border-radius: 12px;
            padding: 48px 40px;
            margin-bottom: 40px;
            text-align: center;
        }
        .policy-hero h1 {
            color: #ffffff;
            font-size: 2.2rem;
            margin: 0 0 10px 0;
            letter-spacing: 0.5px;
        }
        .policy-hero p {
            color: #a0aec0;
            margin: 0;
            font-size: 0.95rem;
        }
        .policy-badge {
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
        .policy-section {
            background: #ffffff;
            border: 1px solid #e8ecf0;
            border-radius: 10px;
            padding: 28px 32px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s ease;
        }
        .policy-section:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .policy-section h2 {
            color: #1a1a2e;
            font-size: 1.15rem;
            margin: 0 0 14px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .policy-section h2 .section-num {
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
        .policy-section p {
            margin: 0 0 12px 0;
            color: #555;
            font-size: 0.95rem;
        }
        .policy-section p:last-child {
            margin-bottom: 0;
        }
        .policy-section ul {
            margin: 8px 0 12px 0;
            padding-left: 20px;
            color: #555;
            font-size: 0.95rem;
        }
        .policy-section ul li {
            margin-bottom: 6px;
        }
        .policy-highlight {
            background: #f0f4ff;
            border-left: 4px solid #1a1a2e;
            border-radius: 0 8px 8px 0;
            padding: 14px 18px;
            margin-top: 12px;
            font-size: 0.9rem;
            color: #444;
        }
        .policy-contact-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
            border: 1px solid #d0d8ff;
            border-radius: 10px;
            padding: 24px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .policy-contact-card .contact-icon {
            font-size: 2rem;
            flex-shrink: 0;
        }
        .policy-contact-card .contact-info strong {
            display: block;
            color: #1a1a2e;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .policy-contact-card .contact-info a {
            color: #3a56d4;
            text-decoration: none;
            font-size: 0.95rem;
        }
        .policy-contact-card .contact-info a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .policy-hero { padding: 32px 20px; }
            .policy-hero h1 { font-size: 1.6rem; }
            .policy-section { padding: 20px 18px; }
        }
    </style>

    <div class="policy-container">

        <!-- Hero Header -->
        <div class="policy-hero">
            <span class="policy-badge">Legal</span>
            <h1>Privacy Policy</h1>
            <p>Last Updated: <?php echo date('F j, Y'); ?></p>
        </div>

        <!-- Intro -->
        <div class="policy-section">
            <p>Welcome to <strong>Valence Asta Sports</strong>. We are committed to protecting your personal information and your right to privacy. This Privacy Policy explains how we collect, use, and safeguard your information when you visit <strong>valenceasta.com</strong> and make purchases from our store.</p>
            <p>By using our website, you agree to the collection and use of information in accordance with this policy. If you do not agree, please discontinue use of our services.</p>
        </div>

        <!-- 1. Information We Collect -->
        <div class="policy-section">
            <h2><span class="section-num">1</span> Information We Collect</h2>
            <p>We collect information you provide directly when you:</p>
            <ul>
                <li>Create an account or place an order</li>
                <li>Fill out a contact or custom bat enquiry form</li>
                <li>Subscribe to our newsletter or promotions</li>
                <li>Communicate with us via email or social media</li>
            </ul>
            <p>This may include your <strong>name, email address, phone number, shipping address, billing address,</strong> and <strong>payment information</strong>. Payment transactions are processed securely through our payment gateway and we do not store your full card details.</p>
            <p>We also automatically collect certain data when you browse our site, including your IP address, browser type, pages visited, and time spent on pages, via cookies and analytics tools.</p>
        </div>

        <!-- 2. How We Use Your Data -->
        <div class="policy-section">
            <h2><span class="section-num">2</span> How We Use Your Data</h2>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Process and fulfil your orders and send order confirmations</li>
                <li>Handle custom bat enquiries and communicate build updates</li>
                <li>Provide customer support and respond to your queries</li>
                <li>Send promotional emails and offers (only if you have opted in)</li>
                <li>Improve our website, products, and user experience</li>
                <li>Comply with legal obligations</li>
            </ul>
            <div class="policy-highlight">
                🔒 We <strong>never sell, rent, or trade</strong> your personal data to third parties. Your trust is our priority.
            </div>
        </div>

        <!-- 3. Sharing Your Information -->
        <div class="policy-section">
            <h2><span class="section-num">3</span> Sharing Your Information</h2>
            <p>We may share your information with trusted third-party service providers who assist us in operating our website and delivering our services, including:</p>
            <ul>
                <li><strong>Shipping & logistics partners</strong> — to deliver your order</li>
                <li><strong>Payment processors</strong> — to securely handle transactions</li>
                <li><strong>Email marketing platforms</strong> — to send newsletters (only with your consent)</li>
                <li><strong>Analytics providers</strong> — to understand site usage</li>
            </ul>
            <p>All third-party providers are contractually obligated to keep your data confidential and use it only for the specific services they provide to us.</p>
        </div>

        <!-- 4. Cookies -->
        <div class="policy-section">
            <h2><span class="section-num">4</span> Cookies & Tracking</h2>
            <p>We use cookies and similar tracking technologies to enhance your browsing experience, remember your preferences, and analyse site traffic. Types of cookies we use include:</p>
            <ul>
                <li><strong>Essential cookies</strong> — required for the website to function (e.g., shopping cart)</li>
                <li><strong>Analytics cookies</strong> — help us understand how visitors interact with our site</li>
                <li><strong>Marketing cookies</strong> — used to deliver relevant promotions (only with consent)</li>
            </ul>
            <p>You can manage or disable cookies at any time through your browser settings. Note that disabling certain cookies may affect site functionality.</p>
        </div>

        <!-- 5. Data Retention -->
        <div class="policy-section">
            <h2><span class="section-num">5</span> Data Retention</h2>
            <p>We retain your personal data only as long as necessary to fulfil the purposes outlined in this policy, or as required by law. Order data is typically retained for 7 years for accounting and legal compliance. You may request deletion of your personal data at any time (subject to legal requirements) by contacting us.</p>
        </div>

        <!-- 6. Your Rights -->
        <div class="policy-section">
            <h2><span class="section-num">6</span> Your Rights</h2>
            <p>You have the right to:</p>
            <ul>
                <li><strong>Access</strong> the personal data we hold about you</li>
                <li><strong>Correct</strong> any inaccurate information</li>
                <li><strong>Request deletion</strong> of your data (right to be forgotten)</li>
                <li><strong>Opt out</strong> of marketing communications at any time</li>
                <li><strong>Lodge a complaint</strong> with the relevant data protection authority</li>
            </ul>
            <p>To exercise any of these rights, please reach out to us using the contact details below.</p>
        </div>

        <!-- 7. Security -->
        <div class="policy-section">
            <h2><span class="section-num">7</span> Data Security</h2>
            <p>We take data security seriously. Our website uses SSL encryption to protect information transmitted between your browser and our servers. We implement appropriate technical and organisational measures to safeguard your data against unauthorised access, alteration, or disclosure.</p>
            <p>However, no method of transmission over the internet is 100% secure. We encourage you to use strong passwords and keep your account credentials confidential.</p>
        </div>

        <!-- 8. Changes to Policy -->
        <div class="policy-section">
            <h2><span class="section-num">8</span> Changes to This Policy</h2>
            <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. When we do, we will revise the "Last Updated" date at the top of this page. We encourage you to review this policy periodically.</p>
        </div>

        <!-- 9. Contact -->
        <div class="policy-section">
            <h2><span class="section-num">9</span> Contact Us</h2>
            <p>If you have any questions, concerns, or requests regarding this Privacy Policy, please don't hesitate to get in touch:</p>
            <div class="policy-contact-card">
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
