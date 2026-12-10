<?php
/**
 * Section:   HOME – Testimonials
 * Shortcode: [testimonials_section]
 * Used on:   Home (#95)
 * From:      WPCode snippet #274 "Testimonials Shortcode"
 */



function custom_testimonials_section_shortcode() {
    ob_start();
    $uid = 'v-' . uniqid();
    ?>

    <section class="v-testimonial-section" id="<?php echo esc_attr($uid); ?>">
        <div class="v-container">

            <div class="v-top-bar">
                <div class="v-title-area">
                    <span class="v-badge">Reviews</span>
                    <h2 class="v-main-title">Trusted by Serious Players</h2>
                </div>
                <div class="v-nav">
                    <button class="v-btn v-prev-btn" type="button" aria-label="Previous">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button class="v-btn v-next-btn" type="button" aria-label="Next">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            </div>

            <div class="v-slider-container">
                <div class="v-slider-track">

                    <!-- CARD 1 -->
                    <div class="v-card">
                        <div class="v-quote">"</div>
                        <p class="v-feedback">The Valence SPECTRE is all about timing and control. The pickup is incredibly light, and it feels like an extension of my hands. Perfect for players who rely on placement.</p>
                        <div class="v-user">
                            <div class="v-avatar" style="background:#e3f2fd; color:#2196f3;">RM</div>
                            <div class="v-meta">
                                <strong>Rohan Mehta</strong>
                                <span>SPECTRE (Grade 3)</span>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="v-card">
                        <div class="v-quote">"</div>
                        <p class="v-feedback">I switched to the Valence AURA recently, and the difference is clear. It has that perfect mix of power and control. Response is consistently solid across the face.</p>
                        <div class="v-user">
                            <div class="v-avatar" style="background:#f3e5f5; color:#9c27b0;">KR</div>
                            <div class="v-meta">
                                <strong>Karthik Reddy</strong>
                                <span>AURA (Grade 2)</span>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="v-card">
                        <div class="v-quote">"</div>
                        <p class="v-feedback">The Valence SOAR is ideal for building your game. It's lightweight and very forgiving. I'd highly recommend it for players wanting to improve technique.</p>
                        <div class="v-user">
                            <div class="v-avatar" style="background:#e8f5e9; color:#4caf50;">VN</div>
                            <div class="v-meta">
                                <strong>Vivek Nair</strong>
                                <span>SOAR (Grade 5)</span>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 4 -->
                    <div class="v-card">
                        <div class="v-quote">"</div>
                        <p class="v-feedback">The VICEROY is pure class. The grain structure is impeccable and the ping off the middle is unlike anything else. A premium bat for the elite level.</p>
                        <div class="v-user">
                            <div class="v-avatar" style="background:#fff3e0; color:#ff9800;">AS</div>
                            <div class="v-meta">
                                <strong>Arjun Sharma</strong>
                                <span>VICEROY (Grade 1)</span>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 5 -->
                    <div class="v-card">
                        <div class="v-quote">"</div>
                        <p class="v-feedback">Playing with the SIRIUS Player Edition feels like a cheat code. The balance is so refined that even heavy blades feel light in the hands.</p>
                        <div class="v-user">
                            <div class="v-avatar" style="background:#efebe9; color:#795548;">DA</div>
                            <div class="v-meta">
                                <strong>David Abraham</strong>
                                <span>SIRIUS (Player Ed.)</span>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 6 -->
                    <div class="v-card">
                        <div class="v-quote">"</div>
                        <p class="v-feedback">For a Grade 4 bat, the ALPHA punches way above its weight. It's durable, has a massive sweet spot, and is perfect for hard-hitting sessions.</p>
                        <div class="v-user">
                            <div class="v-avatar" style="background:#eceff1; color:#607d8b;">SK</div>
                            <div class="v-meta">
                                <strong>Siddharth K.</strong>
                                <span>ALPHA (Grade 4)</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <style>
        .v-testimonial-section {
            padding: 80px 0;
            background: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, "Inter", sans-serif;
            overflow: hidden;
        }

        .v-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .v-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
        }

        .v-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #f0f0f2;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
            margin-bottom: 12px;
        }

        .v-main-title {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            color: #111;
            letter-spacing: -0.5px;
        }

        .v-nav {
            display: flex;
            gap: 10px;
        }

        .v-btn {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            color: #111;
        }

        .v-btn:hover {
            background: #111;
            color: #fff;
            border-color: #111;
        }

        .v-slider-container {
            overflow-x: auto;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 20px;
        }

        .v-slider-container::-webkit-scrollbar {
            display: none;
        }

        .v-slider-track {
            display: flex;
            gap: 20px;
            width: max-content;
        }

        .v-card {
            width: 380px;
            flex-shrink: 0;
            background: #f9f9fb;
            border-radius: 16px;
            padding: 35px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #f0f0f2;
        }

        .v-quote {
            font-size: 40px;
            color: #007AFF;
            line-height: 1;
            margin-bottom: 10px;
            font-family: serif;
            opacity: 0.3;
        }

        .v-feedback {
            font-size: 16px;
            line-height: 1.6;
            color: #444;
            margin: 0 0 30px 0;
            font-weight: 400;
        }

        .v-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .v-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
        }

        .v-meta strong {
            display: block;
            font-size: 15px;
            color: #111;
        }

        .v-meta span {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
            .v-card { width: 300px; padding: 25px; }
            .v-main-title { font-size: 26px; }
        }
    </style>

    <script>
    (function() {
        var root = document.getElementById('<?php echo esc_js($uid); ?>');
        if (!root) return;

        var container = root.querySelector('.v-slider-container');
        var nextBtn   = root.querySelector('.v-next-btn');
        var prevBtn   = root.querySelector('.v-prev-btn');

        if (!container || !nextBtn || !prevBtn) return;

        var getScrollStep = function() {
            var card = container.querySelector('.v-card');
            return card ? card.offsetWidth + 20 : 400;
        };

        nextBtn.addEventListener('click', function() {
            container.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
        });

        prevBtn.addEventListener('click', function() {
            container.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
        });
    })();
    </script>

    <?php
    return ob_get_clean();
}
add_shortcode('testimonials_section', 'custom_testimonials_section_shortcode');
