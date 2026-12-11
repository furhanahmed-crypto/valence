<?php
/**
 * Content for SEO – Hyderabad landing pages (sections/seo-landing.php).
 * Each page: banner (its <h1>), body HTML for the article column, optional closing band.
 * Body HTML: <p>, <h2> section titles, <h3>, lists, tables and links only.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
		'custom-bat' => array(
			'banner' => array(
				'eyebrow' => 'Custom bats · Hyderabad',
				'title'   => 'Custom Cricket Bat Hyderabad',
				'lead'    => 'If you\'ve searched for a custom cricket bat in Hyderabad, you already know the problem: most sellers offer a handful of fixed sizes, and "custom" means picking a sticker off a shelf. Valence Asta Sports builds every custom bat from scratch, in our own workshop in Jubilee Hills — not imported, not assembled from someone else\'s blanks.',
			),
			'cta'    => array(
				'eyebrow'   => 'Ready when you are',
				'heading'   => 'Build your bat to your spec, or talk it through with us first.',
				'primary'   => array( 'Build your custom bat', '/custom-bat/' ),
				'secondary' => array( 'Explore our bats', '/shop/bats/english-willow/' ),
			),
			'body'   => '<h2>What "custom" actually means here</h2>
<p>Every custom bat starts with genuine English willow, sourced as clefts directly from England and hand-selected by our team before they ever reach Hyderabad. From there, you choose the specification that matches how you actually play:</p>
<ul>
<li><strong>Grade:</strong> From Grade 5 (Valence Soar) through Player Edition (Valence Sirius), so your budget decides the grain quality, not a generic "custom" markup.</li>
<li><strong>Handle type:</strong> Round, Oval, or Semi-Oval, in Short or Long.</li>
<li><strong>Bat profile:</strong> Duck Bill, Semi Duck Bill, or Mid-to-Low, to place the sweet spot where you want it.</li>
<li><strong>Toe shape:</strong> Round or Square.</li>
<li><strong>Spine height:</strong> Thin, Medium, or Thick, trading faster pickup for more power.</li>
<li><strong>Weight:</strong> 2lb 7oz through 3lb+.</li>
<li><strong>Size:</strong> Size 4, 5, 6, Harrow, or Full Size.</li>
</ul>
<p>Add-ons include professional oiling and knocking-in, anti-scuff sheeting, extra grip, and name engraving on the blade — all done in-house before the bat ships.</p>
<h2>Built in Hyderabad, not shipped from a catalogue</h2>
<p>Our workshop is at TreeInn, Road No. 63 & 63A, Jubilee Hills — walk-ins are welcome if you want to see the willow and talk through your profile in person before you order. If you\'re ordering online from elsewhere in Hyderabad or further afield, our team will confirm your specification over WhatsApp before we start shaping the blade.</p>
<h2>Who a custom bat is for</h2>
<p>A custom bat makes the most difference for two kinds of buyers: players who already know their preferred pickup and profile and want it built exactly to spec, and parents buying for a growing junior player who needs a specific size and weight that off-the-shelf bats don\'t cover well.</p>
<p>If you\'re not sure what profile or spine height suits your game, message us — we build custom bats every week and can recommend a starting spec based on your grade, batting position, and current bat.</p>',
		),
		'english-willow' => array(
			'banner' => array(
				'eyebrow' => 'English willow · Hyderabad',
				'title'   => 'English Willow Cricket Bat Hyderabad',
				'lead'    => 'Search "English willow cricket bat Hyderabad" and most of what comes up is a directory listing, not an actual bat. Valence Asta Sports is a Hyderabad-based manufacturer — we import English willow clefts directly, and every bat we sell is handcrafted in our own workshop in Jubilee Hills, not resold from another brand.',
			),
			'cta'    => array(
				'eyebrow'   => 'Ready when you are',
				'heading'   => 'Build your bat to your spec, or talk it through with us first.',
				'primary'   => array( 'Build your custom bat', '/custom-bat/' ),
				'secondary' => array( 'Explore our bats', '/shop/bats/english-willow/' ),
			),
			'body'   => '<h2>Why English willow, specifically</h2>
<p>English willow (<i>Salix alba caerulea</i>) is grown almost exclusively in England\'s cooler, wetter climate, which produces the light, straight-grained wood that gives a cricket bat its pickup and ping. It\'s softer and more responsive than Kashmir willow, which is why it\'s the standard for serious and professional play — the tradeoff is cost and the need for proper knocking-in before match use. (If you\'re weighing English against Kashmir willow for your budget, see our <a href="/english-willow-vs-kashmir-willow/">full comparison</a>.)</p>
<h2>Grades available in Hyderabad, from Valence Asta Sports</h2>
<table>
<thead>
<tr>
<th>Grade</th>
<th>Model</th>
<th>Price (INR)</th>
</tr>
</thead>
<tbody>
<tr>
<td>Grade 5</td>
<td><a href="/product/valence-soar/">Valence Soar</a></td>
<td>₹13,125</td>
</tr>
<tr>
<td>Grade 4</td>
<td><a href="/product/valence-alpha/">Valence Alpha</a></td>
<td>₹18,375</td>
</tr>
<tr>
<td>Grade 3</td>
<td><a href="/product/valence-spectre/">Valence Spectre</a></td>
<td>₹26,250</td>
</tr>
<tr>
<td>Grade 2</td>
<td><a href="/product/valence-aura/">Valence Aura</a></td>
<td>₹31,500</td>
</tr>
<tr>
<td>Grade 1</td>
<td><a href="/product/valence-viceroy/">Valence Viceroy</a></td>
<td>₹52,500</td>
</tr>
<tr>
<td>Player Edition</td>
<td><a href="/product/valence-sirius/">Valence Sirius</a></td>
<td>₹68,250</td>
</tr>
</tbody>
</table>
<p>Grade reflects the grain and blemish quality of the willow cleft, not the quality of the craftsmanship — every bat, regardless of grade, is shaped, pressed, and finished by the same team in Hyderabad. See the full grade breakdown on our <a href="/shop/bats/english-willow/">shop page</a>.</p>',
		),
		'bat-repair' => array(
			'banner' => array(
				'eyebrow' => 'Bat repair · Hyderabad',
				'title'   => 'Cricket Bat Repair & Weight Tuning Hyderabad',
				'lead'    => 'A good bat is expensive enough that it\'s worth repairing rather than replacing — and most of what goes wrong with a cricket bat is fixable in the right hands. Our Jubilee Hills workshop offers three core services, done by the same craftsmen who build our bats from scratch.',
			),
			'cta'    => array(
				'eyebrow'   => 'Workshop services',
				'heading'   => 'Bring your bat to Jubilee Hills, or book a repair online.',
				'primary'   => array( 'See our services', '/services/' ),
				'secondary' => array( 'Build a new bat', '/custom-bat/' ),
			),
			'body'   => '<h2>Handle replacement</h2>
<p>A loose or dead-feeling handle is one of the most common reasons a good blade starts to feel like a bad bat. We install multi-piece cane handles, bound with premium thread, to restore the bat\'s original flex and comfortable feel — a proper handle replacement can make an older bat feel new again.</p>
<h2>Weight & pickup balancing</h2>
<p>A heavy bat doesn\'t have to feel heavy. Our craftsmen shave and contour the blade to reduce physical weight while preserving the sweet spot and pickup — useful for players whose bat has picked up moisture weight over a season, or juniors who\'ve outgrown their original pickup preference but not the bat itself.</p>
<h2>Repairs & refurbishment</h2>
<p>From surface cracks and toe splits to oiling, sanding and applying professional-grade anti-scuff sheeting, we bring tired blades back to a usable, protected finish — extending the life of a bat well past its first signs of wear.</p>
<h2>Cricket bat repair near me — Jubilee Hills</h2>
<p>We\'re based at TreeInn, Road No. 63 & 63A, Jubilee Hills Check Post Rd, Hyderabad. Drop your bat in for an assessment, or message us on WhatsApp with photos of the damage and we\'ll tell you honestly whether it\'s repairable and roughly what it\'ll cost before you bring it in.</p>
<p>If a bat is genuinely beyond saving, we\'ll say so and can talk you through a replacement or custom rebuild instead.</p>',
		),
		'willow-comparison' => array(
			'banner' => array(
				'eyebrow' => 'Willow guide',
				'title'   => 'English Willow vs. Kashmir Willow: Which Should You Buy?',
				'lead'    => 'If you\'ve been comparing prices, you\'ve probably noticed the same bat shape selling for ₹2,000 and for ₹50,000, and the difference usually comes down to one thing: the willow.',
			),
			'cta'    => array(
				'eyebrow'   => 'Ready when you are',
				'heading'   => 'Build your bat to your spec, or talk it through with us first.',
				'primary'   => array( 'Build your custom bat', '/custom-bat/' ),
				'secondary' => array( 'Explore our bats', '/shop/bats/english-willow/' ),
			),
			'body'   => '<h2>What\'s actually different</h2>
<p><strong>English willow (<i>Salix alba caerulea</i>)</strong> is grown in England\'s cool, wet climate, which produces a lighter, softer, straighter-grained wood. That softness is exactly what gives a bat its "ping" — the wood compresses and rebounds quickly on impact, transferring more energy back into the ball with less physical effort from the batter. It\'s the standard willow for club, state and international cricket.</p>
<p><strong>Kashmir willow</strong> is grown in India, in a drier climate that produces a denser, harder wood. It\'s more durable out of the box and needs less careful knocking-in, which is why it dominates the entry-level and tennis-ball cricket market. The tradeoff is performance: Kashmir willow doesn\'t compress and rebound the same way, so shots typically need more physical force to carry the same distance, and the bat is noticeably heavier for the same size.</p>
<h2>Why the price gap is real, not just branding</h2>
<p>A large part of an English willow bat\'s cost is the willow itself — English clefts are imported, hand-selected for grain straightness and freedom from blemishes, and graded accordingly (which is why you\'ll see Grade 1 through Grade 5 pricing on genuine English willow bats). A ₹2,000–₹5,000 "cricket bat" is almost never English willow at that price point; it\'s either Kashmir willow, a composite, or a lower grade than advertised.</p>
<h2>Why we only build in English willow</h2>
<p>Valence Asta Sports makes one decision on this deliberately: every bat we sell, from our entry Grade 5 (Valence Soar, ₹13,125) up to Player Edition (Valence Sirius, ₹68,250), is genuine English willow. We don\'t stock a Kashmir willow or tennis-ball tier, because we\'d rather tell you honestly that a lower grade of English willow will still outperform a Kashmir willow bat at a similar price, than sell you something that doesn\'t match what serious batting actually needs.</p>
<h2>So which should you buy?</h2>
<p>If you\'re playing hard-ball cricket regularly and want to feel improvement in your shot-making, English willow — even at our most accessible Grade 5 — is worth the jump. If you\'re buying a first bat for tennis-ball cricket or a very young beginner where durability matters more than performance, a Kashmir willow bat from another supplier may genuinely be the more sensible starting point, and we\'d rather say that than pretend otherwise.</p>',
		),
);
