<?php
/**
 * Section:   CONTACT – Contact Form
 * Shortcode: [valance_contact_form]
 * Used on:   Contact Us (#477), also called by the footer
 * From:      WPCode snippet #479 "Contact Us Shortcode"
 */

/**
 * VALANCE CUSTOM CONTACT FORM - RESPONSIVE MODAL POPUP (Static Booking Terminology)
 * Shortcode: [valance_contact_form]
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. FRONTEND: Shortcode Function
function valance_contact_form_shortcode_fn() {
    
    // Dynamic Parameter Parsing for Header Customization
    $service_slug = isset($_GET['service']) ? sanitize_text_field($_GET['service']) : '';
    $service_title = 'Book Your Service';
    if ( ! empty($service_slug) ) {
        $map = array(
            'handle-replacement'    => 'Handle Replacement',
            'weight-balancing'      => 'Weight & Pickup Tuning',
            'repairs-refurbishment' => 'Repairs & Refurbishment'
        );
        if ( isset($map[$service_slug]) ) {
            $service_title = 'Book ' . $map[$service_slug];
        }
    }

    ob_start();
    ?>
    <style>
        /* Modal Backdrop */
        .vcf-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999999 !important;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            box-sizing: border-box;
            padding: 20px;
        }
        .vcf-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Modal Content Window */
        .vcf-modal-content {
            background: #fff;
            width: 100%;
            max-width: 1100px;
            max-height: 90vh;
            border-radius: 12px;
            overflow-y: auto;
            position: relative;
            transform: scale(0.95);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            box-sizing: border-box;
        }
        .vcf-modal-overlay.active .vcf-modal-content {
            transform: scale(1);
        }

        /* Modal Close Button */
        .vcf-modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 2.2rem;
            color: #999;
            cursor: pointer;
            z-index: 100;
            line-height: 1;
            transition: color 0.2s ease;
        }
        .vcf-modal-close:hover {
            color: #d4af37;
        }

        /* Grid Layout inside Modal */
        .vcf-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            align-items: stretch;
            min-height: 550px;
        }
        @media (max-width: 900px) {
            .vcf-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Left Info Column */
        .vcf-info {
            background: #111;
            color: #fff;
            padding: 50px 40px;
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 900px) {
            .vcf-info {
                border-bottom-left-radius: 0;
                border-top-right-radius: 12px;
                padding: 40px 30px;
            }
        }
        .vcf-info h2 {
            color: #d4af37;
            text-transform: uppercase;
            font-size: 1.8rem;
            margin: 0 0 15px 0;
            letter-spacing: 1.5px;
            font-weight: 700;
        }
        .vcf-info p {
            color: #ccc;
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0 0 35px 0;
        }
        .vcf-details {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .vcf-details li {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }
        .vcf-details li:last-child {
            margin-bottom: 0;
        }
        .vcf-details-icon {
            font-size: 1.3rem;
            color: #d4af37;
            line-height: 1;
            margin-top: 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .vcf-details-icon svg {
            width: 1.3rem;
            height: 1.3rem;
            fill: currentColor;
            display: block;
        }
        .vcf-details-text strong {
            display: block;
            color: #fff;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .vcf-details-text span, .vcf-details-text a {
            color: #ccc;
            font-size: 0.9rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .vcf-details-text a:hover {
            color: #d4af37;
        }

        /* Right Form Column */
        .vcf-form-card {
            background: #fafafa;
            padding: 50px 45px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        @media (max-width: 900px) {
            .vcf-form-card {
                padding: 40px 30px;
            }
        }
        .vcf-form-card h2 {
            font-size: 1.6rem;
            text-transform: uppercase;
            color: #111;
            margin: 0 0 25px 0;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #eee;
            padding-bottom: 12px;
        }
        .vcf-fg {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }
        .vcf-fg label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
        }
        .vcf-fg input, .vcf-fg textarea {
            width: 100%;
            padding: 12px 16px;
            font-family: inherit;
            font-size: 0.95rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #fff;
            color: #111;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
            box-sizing: border-box;
        }
        .vcf-fg input:focus, .vcf-fg textarea:focus {
            border-color: #111;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }
        .vcf-fg input.error, .vcf-fg textarea.error {
            border-color: #c62828 !important;
            background: #fffdfd;
        }
        .vcf-submit {
            display: block;
            width: 100%;
            padding: 15px;
            background: #111;
            color: #fff;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 2px solid #111;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .vcf-submit:hover {
            background: #d4af37;
            border-color: #d4af37;
            color: #111;
        }
        .vcf-submit:disabled {
            background: #aaa;
            border-color: #aaa;
            cursor: not-allowed;
            color: #fff;
        }
        body.vcf-modal-open {
            overflow: hidden;
        }
    </style>

    <!-- Modal Backdrop Overlay -->
    <div class="vcf-modal-overlay" id="vcf-booking-modal" onclick="window.valanceCloseOnBackdrop(event)">
        <div class="vcf-modal-content">
            
            <!-- Close Button -->
            <button class="vcf-modal-close" onclick="window.valanceCloseBookingModal()">&times;</button>
            
            <div class="vcf-grid">
                
                <!-- Left Info Panel -->
                <div class="vcf-info">
                    <h2>Get In Touch</h2>
                    <p>Have questions about your bat or ready to book a restoration? Drop us a line and our custom bat craftsmen will get back to you shortly.</p>
                    
                    <ul class="vcf-details">
                        <li>
                            <span class="vcf-details-icon">📍</span>
                            <div class="vcf-details-text">
                                <strong>Our Workshop</strong>
                                <span>1295, Rd Number 63, Jubilee Hills,<br>Hyderabad, Telangana 500033</span>
                            </div>
                        </li>
                        <li>
                            <span class="vcf-details-icon">📞</span>
                            <div class="vcf-details-text">
                                <strong>Call / WhatsApp</strong>
                                <span><a href="tel:+919849476365">+91 98494 76365</a></span>
                            </div>
                        </li>
                        <li>
                            <span class="vcf-details-icon">📧</span>
                            <div class="vcf-details-text">
                                <strong>Email</strong>
                                <span><a href="mailto:ananthvss@gmail.com">ananthvss@gmail.com</a></span>
                            </div>
                        </li>
                        <li>
                            <span class="vcf-details-icon">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/>
                                </svg>
                            </span>
                            <div class="vcf-details-text">
                                <strong>Instagram</strong>
                                <span><a href="https://instagram.com/valanceastasports" target="_blank" rel="noopener">@valanceastasports</a></span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Right Form Box -->
                <div class="vcf-form-card" id="vcf-form-card-wrapper">
                    <h2 id="vcf-modal-title"><?php echo esc_html($service_title); ?></h2>
                    
                    <form id="vcf-contact-form" novalidate>
                        <!-- Spam Prevention Honeypot Field (Invisible to human users) -->
                        <div style="display:none !important;">
                            <input type="text" id="vcf-honeypot" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="vcf-fg">
                            <label for="vcf-name">Full Name *</label>
                            <input type="text" id="vcf-name" placeholder="Your Name" required>
                        </div>

                        <div class="vcf-fg">
                            <label for="vcf-email">Email Address *</label>
                            <input type="email" id="vcf-email" placeholder="Your Email Address" required>
                        </div>

                        <div class="vcf-fg">
                            <label for="vcf-phone">Phone Number</label>
                            <input type="tel" id="vcf-phone" placeholder="Your Mobile Number">
                        </div>

                        <div class="vcf-fg">
                            <label for="vcf-message">Message / Details</label>
                            <textarea id="vcf-message" rows="5" placeholder="Specify your bat model, service requirements, or special requests here..."></textarea>
                        </div>

                        <button type="submit" class="vcf-submit" id="vcf-submit-btn">Book Service Now</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
    (function(){
        "use strict";

        // Global Modal Controls
        window.valanceOpenBookingModal = function(serviceName) {
            var modal = document.getElementById("vcf-booking-modal");
            var title = document.getElementById("vcf-modal-title");
            if (modal) {
                if (serviceName) {
                    title.textContent = "Book " + serviceName;
                } else {
                    title.textContent = "Book Your Service";
                }
                modal.classList.add("active");
                document.body.classList.add("vcf-modal-open");
            }
        };

        window.valanceCloseBookingModal = function() {
            var modal = document.getElementById("vcf-booking-modal");
            if (modal) {
                modal.classList.remove("active");
                document.body.classList.remove("vcf-modal-open");
            }
        };

        window.valanceCloseOnBackdrop = function(e) {
            if (e.target.id === "vcf-booking-modal") {
                window.valanceCloseBookingModal();
            }
        };

        // Close on escape key press
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                window.valanceCloseBookingModal();
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            
            // Check if URL parameters request the modal to open on load
            var serviceParam = "<?php echo esc_js($service_slug); ?>";
            if (serviceParam) {
                setTimeout(function() {
                    window.valanceOpenBookingModal();
                }, 500);
            }

            // Simplified Submission Handling
            var form = document.getElementById("vcf-contact-form");
            if (form) {
                form.addEventListener("submit", function(e) {
                    e.preventDefault();

                    var nameInput = document.getElementById("vcf-name");
                    var emailInput = document.getElementById("vcf-email");
                    var phoneInput = document.getElementById("vcf-phone");
                    var messageInput = document.getElementById("vcf-message");
                    var honeyInput = document.getElementById("vcf-honeypot");
                    var modalTitle = document.getElementById("vcf-modal-title");
                    var submitBtn = document.getElementById("vcf-submit-btn");
                    var cardWrapper = document.getElementById("vcf-form-card-wrapper");

                    var hasError = false;

                    // Simple validation check
                    nameInput.classList.remove("error");
                    emailInput.classList.remove("error");

                    if (!nameInput.value.trim()) {
                        nameInput.classList.add("error");
                        hasError = true;
                    }
                    if (!emailInput.value.trim() || !emailInput.value.includes('@')) {
                        emailInput.classList.add("error");
                        hasError = true;
                    }

                    if (hasError) return;

                    // Disable Button to prevent double taps
                    submitBtn.disabled = true;
                    var originalBtnText = submitBtn.textContent;
                    submitBtn.textContent = "Sending...";

                    // Build Simple Form Data Payload
                    var formData = new FormData();
                    formData.append("action", "vcf_submit_booking");
                    formData.append("name", nameInput.value.trim());
                    formData.append("email", emailInput.value.trim());
                    formData.append("phone", phoneInput.value.trim());
                    formData.append("message", messageInput.value.trim());
                    formData.append("honey", honeyInput ? honeyInput.value : "");
                    formData.append("service_title", modalTitle ? modalTitle.textContent : "Book Your Service");

                    // Submit Request with fetch API
                    fetch("<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>", {
                        method: "POST",
                        body: formData
                    })
                    .then(function(response) {
                        return response.json();
                    })
                    .then(function(data) {
                        if (data.success) {
                            // Dynamic Success Screen replacing the Form Panel
                            cardWrapper.innerHTML = `
                                <div style="text-align: center; padding: 40px 10px;">
                                    <div style="font-size: 4rem; color: #d4af37; margin-bottom: 20px; line-height: 1;">✓</div>
                                    <h2 style="font-size: 1.8rem; text-transform: uppercase; color: #111; margin: 0 0 10px 0;">Booking Received!</h2>
                                    <p style="color: #555; font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                        Thank you, <strong>${nameInput.value.trim()}</strong>.<br>
                                        We have received your details and will contact you shortly.
                                    </p>
                                </div>
                            `;
                        } else {
                            // Displays exact server response details to pinpoint issues
                            alert("Submission Failed: " + (data.data || "Unknown server error."));
                            submitBtn.disabled = false;
                            submitBtn.textContent = originalBtnText;
                        }
                    })
                    .catch(function(error) {
                        console.error("Submission Error:", error);
                        alert("Could not complete the request. Please verify your connection.");
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                    });
                });
            }
        });
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('valance_contact_form', 'valance_contact_form_shortcode_fn');


// 2. BACKEND: Simplified WordPress AJAX Submission Handler
add_action('wp_ajax_vcf_submit_booking', 'vcf_handle_booking_submission_fn');
add_action('wp_ajax_nopriv_vcf_submit_booking', 'vcf_handle_booking_submission_fn');

function vcf_handle_booking_submission_fn() {
    // If the hidden honeypot field is filled out, silently abort (bot protection)
    if ( ! empty($_POST['honey']) ) {
        wp_send_json_success();
    }

    // Retrieve and basic sanitization
    $name          = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email         = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone         = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $message       = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';
    $service_title = isset($_POST['service_title']) ? sanitize_text_field($_POST['service_title']) : 'Book Your Service';

    // Simplified fallback backend check
    if ( empty($name) || empty($email) || ! is_email($email) ) {
        wp_send_json_error('Please supply a valid Name and Email Address.');
    }

    // Isolate the pure Service Name (Removes "Book " prefix if it exists)
    $service_name = str_ireplace('Book ', '', $service_title);
    $dynamic_heading = $service_name . ' Service Received';

    // Dynamically retrieve the site domain to ensure mail delivery standards are met
    $site_domain = wp_parse_url(home_url(), PHP_URL_HOST);
    $sender_email = 'info@' . ($site_domain ? $site_domain : 'valanceastasports.com');

    // ---------------------------------------------------------
    // EMAIL 1: Notification sent to Administrator
    // ---------------------------------------------------------
    $to = 'ananthvss@gmail.com';
    $subject = 'New Booking Request: ' . $service_title;

    // Plain text backup
    $plain_body = "VALANCE CUSTOM CONTACT FORM SUBMISSION\n\n";
    $plain_body .= "Name: " . $name . "\n";
    $plain_body .= "Email: " . $email . "\n";
    $plain_body .= "Phone: " . ($phone ? $phone : 'Not provided') . "\n";
    $plain_body .= "Service: " . $service_title . "\n\n";
    $plain_body .= "Message / Requirements:\n" . ($message ? $message : 'No custom message provided.');

    // Visual HTML Body 
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f6f6f6; }
            .wrapper { max-width: 600px; margin: 20px auto; background: #ffffff; border: 1px solid #e9e9e9; border-radius: 8px; overflow: hidden; }
            .header { background: #111111; color: #d4af37; padding: 25px; text-align: center; }
            .header h2 { margin: 0; font-size: 20px; text-transform: uppercase; letter-spacing: 1px; }
            .body { padding: 30px; }
            .row { margin-bottom: 20px; border-bottom: 1px solid #f2f2f2; padding-bottom: 15px; }
            .row strong { display: block; font-size: 11px; text-transform: uppercase; color: #888; letter-spacing: 0.5px; margin-bottom: 4px; }
            .row span { font-size: 15px; color: #111; font-weight: bold; }
            .msg-box { background: #fafafa; border: 1px dashed #ddd; padding: 15px; border-radius: 6px; font-size: 14px; color: #444; white-space: pre-line; margin-top: 5px; }
            .footer { font-size: 11px; color: #999; text-align: center; padding: 20px; background: #fdfdfd; border-top: 1px solid #eee; }
        </style>
    </head>
    <body>
        <div class="wrapper">
            <div class="header">
                <h2><?php echo esc_html($service_title); ?></h2>
            </div>
            <div class="body">
                <div class="row">
                    <strong>Customer Name</strong>
                    <span><?php echo esc_html($name); ?></span>
                </div>
                <div class="row">
                    <strong>Email Address</strong>
                    <span><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></span>
                </div>
                <div class="row">
                    <strong>Phone Number</strong>
                    <span><?php echo esc_html($phone ? $phone : 'Not Provided'); ?></span>
                </div>
                <div class="row">
                    <strong>Service Requested</strong>
                    <span><?php echo esc_html($service_title); ?></span>
                </div>
                <div class="row" style="border: none; padding-bottom: 0;">
                    <strong>Message Details</strong>
                    <div class="msg-box"><?php echo esc_html($message ? $message : 'No message provided.'); ?></div>
                </div>
            </div>
            <div class="footer">
                Submitted via Valance Contact Form.
            </div>
        </div>
    </body>
    </html>
    <?php
    $html_body = ob_get_clean();

    // Set standard HTML Headers
    $headers = array();
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    $headers[] = 'From: Valance Asta Sports <' . $sender_email . '>';
    $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';

    // Attempt to send the stylized HTML email to Admin
    $send_mail = wp_mail($to, $subject, $html_body, $headers);

    // Fallback to plain text if the hosting server rejects HTML formatting
    if ( ! $send_mail ) {
        $send_mail = wp_mail($to, $subject, $plain_body, $headers);
    }

    // ---------------------------------------------------------
    // EMAIL 2: Thank You / Confirmation sent to Customer
    // ---------------------------------------------------------
    if ( $send_mail ) {
        $user_subject = $dynamic_heading;

        // Plain text fallback (removed reference to "custom bat craftsmen")
        $user_plain_body = "Hi " . $name . ",\n\n";
        $user_plain_body .= "Thank you for getting in touch with Valance Asta Sports. We have successfully received your booking request for the " . $service_name . " service.\n\n";
        $user_plain_body .= "We are currently reviewing your booking details and requirements. Our team will reach out to you shortly via phone or email to confirm your service details.\n\n";
        $user_plain_body .= "Best regards,\n";
        $user_plain_body .= "Valance Asta Sports";

        // HTML Body for User Receipt
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f6f6f6; }
                .wrapper { max-width: 600px; margin: 20px auto; background: #ffffff; border: 1px solid #e9e9e9; border-radius: 8px; overflow: hidden; }
                .header { background: #111111; color: #d4af37; padding: 25px; text-align: center; }
                .header h2 { margin: 0; font-size: 20px; text-transform: uppercase; letter-spacing: 1px; }
                .body { padding: 30px; }
                p { margin-top: 0; margin-bottom: 15px; font-size: 14px; color: #444; }
                .summary { background: #fafafa; border: 1px solid #eee; padding: 15px; border-radius: 6px; margin-top: 20px; }
                .summary h3 { margin: 0 0 10px 0; font-size: 12px; text-transform: uppercase; color: #111; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
                .summary-row { font-size: 13px; margin-bottom: 8px; color: #333; }
                .summary-row strong { color: #555; }
                .footer { font-size: 11px; color: #999; text-align: center; padding: 20px; background: #fdfdfd; border-top: 1px solid #eee; }
            </style>
        </head>
        <body>
            <div class="wrapper">
                <div class="header">
                    <h2><?php echo esc_html($dynamic_heading); ?></h2>
                </div>
                <div class="body">
                    <p>Hi <?php echo esc_html($name); ?>,</p>
                    <p>Thank you for getting in touch with Valance Asta Sports. We have successfully received your booking request for the <strong><?php echo esc_html($service_name); ?></strong> service.</p>
                    <p>We are currently reviewing your booking details and requirements. Our team will reach out to you shortly via phone or email to discuss and confirm your service details.</p>
                    
                    <div class="summary">
                        <h3>Your Request Details</h3>
                        <div class="summary-row"><strong>Service Type:</strong> <?php echo esc_html($service_name); ?></div>
                        <?php if ( ! empty($phone) ) : ?>
                            <div class="summary-row"><strong>Contact Number:</strong> <?php echo esc_html($phone); ?></div>
                        <?php endif; ?>
                        <?php if ( ! empty($message) ) : ?>
                            <div class="summary-row"><strong>Notes:</strong></div>
                            <div style="font-size: 13px; color: #666; margin-top: 5px; font-style: italic; white-space: pre-line;">"<?php echo esc_html($message); ?>"</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="footer">
                    Valance Asta Sports © <?php echo date('Y'); ?>. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        <?php
        $user_html_body = ob_get_clean();

        $user_headers = array();
        $user_headers[] = 'Content-Type: text/html; charset=UTF-8';
        $user_headers[] = 'From: Valance Asta Sports <' . $sender_email . '>';
        $user_headers[] = 'Reply-To: Valance Asta Sports <ananthvss@gmail.com>';

        // Attempt to send HTML confirmation to user
        $send_user_mail = wp_mail($email, $user_subject, $user_html_body, $user_headers);

        // Fallback to plain text if the user's mail server rejects HTML format
        if ( ! $send_user_mail ) {
            wp_mail($email, $user_subject, $user_plain_body, $user_headers);
        }
    }

    // Final client-side output
    if ( $send_mail ) {
        wp_send_json_success();
    } else {
        wp_send_json_error('Mail delivery failed. Please verify that your website server is configured to allow outgoing emails (SMTP setup required).');
    }
}
