<?php
/**
 * Content for BLOG (sections/blog.php): the Blog page and every article.
 * Articles live here, not in WordPress posts; each one is served at /blog/<key>/.
 * Article bodies are HTML: <p>, <h2> section titles and links.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	// Blog page (#614)
	'banner'   => array(
		'eyebrow' => 'Journal',
		'title'   => 'Cricket Bat Guides & Tips',
		'lead'    => 'Straight answers on sizing, willow, grades and care, from the people who make the bats.',
	),
	'seo'      => array(
		'title'       => 'Cricket Bat Guides & Tips | Valence Asta Sports',
		'description' => 'Explore expert cricket bat guides, sizing charts, willow comparisons, and maintenance tips from Valence Asta Sports.',
	),
	'list'     => array( 'All guides', 'Read before you buy' ),
	'more'     => array( 'Keep reading', 'More guides' ),
	'labels'   => array(
		'eyebrow' => 'Guide',
		'minutes' => '%d min read',
		'read'    => 'Read guide',
		'back'    => 'All guides',
	),
	'cta'      => array(
		'eyebrow'   => 'Ready for your next bat?',
		'heading'   => 'Build one to your spec, or pick from our English willow range.',
		'primary'   => array( 'Build your custom bat', '/custom-bat/' ),
		'secondary' => array( 'Explore our bats', '/shop/bats/english-willow/' ),
	),

	// Articles: key = address (/blog/<key>/)
	'articles' => array(
		'how-to-choose-cricket-bat-size' => array(
			'title'      => 'How to Choose the Right Cricket Bat Size',
			'meta_title' => 'How to Choose the Right Cricket Bat Size — Full Guide',
			'summary'    => 'A simple guide to cricket bat sizing by height and age — Harrow, Size 6, and Full Size explained, so your next bat actually fits.',
			'minutes'    => 2,
			'body'       => '<p>Buying a cricket bat that’s the wrong size is one of the most common (and most avoidable) mistakes, especially for parents buying for a junior player who’s still growing. Here’s how sizing actually works.</p>
<h2>Bat sizes are based on height, not age</h2>
<p>Age is a rough guide at best — two ten-year-olds can need different sizes depending on height. As a general starting point: Size 4 suits players roughly 127–137cm tall, Size 5 suits 137–147cm, Size 6 suits 147–157cm, Harrow suits 157–163cm, and Full Size suits players 163cm and above. These are starting points, not hard rules — a slightly smaller bat that’s easier to control often beats a larger one that’s technically “correct” for height but too heavy to swing properly.</p>
<h2>Why the wrong size actually hurts technique</h2>
<p>A bat that’s too long forces a player to reach for the ball or adjust their stance awkwardly. A bat that’s too heavy for its size slows down the backlift and follow-through, which shows up as late shots and reduced timing — often mistaken for a technique problem when it’s really an equipment problem.</p>
<h2>What to check before you buy</h2>
<p>Stand the bat next to the player: the top of the handle should sit roughly at hip height when the bat rests on the ground. Then pick it up and play a few practice shots — if the backlift feels like hard work rather than natural, it’s too heavy or too long, regardless of what the size chart says.</p>
<h2>If you’re not sure, build custom</h2>
<p>Because our <a href="/custom-bat/">Custom Bat Builder</a> lets you choose size (4, 5, 6, Harrow, Full Size) and weight (2lb 7oz through 3lb+) independently, you’re not stuck with the weight that happens to come with a given size — useful for a smaller player who wants a lighter pickup, or a taller player who prefers a lighter bat than standard for their height. If in doubt, message us with height and playing level and we’ll recommend a starting spec. Browse all available bats on our <a href="/shop/">Shop page</a>.</p>',
		),
		'english-willow-vs-kashmir-willow-explained' => array(
			'title'      => 'English Willow vs. Kashmir Willow — Why We Only Use English Willow',
			'meta_title' => 'English Willow vs Kashmir Willow Explained',
			'summary'    => 'What\'s the real difference between English and Kashmir willow cricket bats? A quick breakdown of performance, price and who each is actually for.',
			'minutes'    => 1,
			'body'       => '<p>What\'s the real difference between English and Kashmir willow cricket bats? A quick breakdown of performance, price and who each is actually for.</p>
<p>For the full breakdown of performance, price and durability, see our complete English Willow vs Kashmir Willow guide. We exclusively craft our bats with top-grade English willow for premium performance.</p>
<p>Explore our <a href="/shop/">Shop page</a> to find your next bat or try building your own spec via our <a href="/custom-bat/">Custom Bat Builder</a>.</p>',
		),
		'how-to-oil-and-knock-in-a-cricket-bat' => array(
			'title'      => 'How to Oil and Knock In a Cricket Bat',
			'meta_title' => 'How to Oil and Knock In a Cricket Bat (Step by Step)',
			'summary'    => 'Step-by-step guide to oiling and knocking in a new English willow cricket bat properly, so it\'s ready for match play without cracking.',
			'minutes'    => 1,
			'body'       => '<p>A new English willow bat is not match-ready out of the box — skipping this step is the single most common cause of a cracked bat in its first few innings.</p>
<h2>Why knocking-in matters</h2>
<p>English willow is soft by design (that softness is what gives it ping), which means the surface fibres need to be compressed and hardened before the bat faces a hard ball at full pace. Skip this, and the first genuine yorker or short ball can crack the face.</p>
<h2>Oiling first</h2>
<p>Apply a light coat of raw linseed oil (not boiled or “finishing” oil) to the face, edges and toe — never the splice or handle. One light coat is enough; oversaturating the willow makes it heavier and can actually soften it too much. Let it dry for 24 hours, then repeat 2–3 times over the following days if the bat looks dry.</p>
<h2>Knocking-in properly</h2>
<p>Using a proper bat mallet (not a hammer, and not a cricket ball on its own), start with light, repeated taps across the full face, edges and toe, gradually increasing force over 3–4 hours spread across several days.</p>
<h2>Prefer to skip the process yourself?</h2>
<p>Every bat ordered through our <a href="/custom-bat/">Custom Bat Builder</a> can include professional oiling and knocking-in for ₹1,300 (or knocking-in only for ₹1,000) — done by hand in our Hyderabad workshop before it ships to you. Check out more gear details on our <a href="/shop/">Shop page</a>.</p>',
		),
		'what-bat-grain-count-means' => array(
			'title'      => 'What Bat Grain Count Actually Means',
			'meta_title' => 'What Cricket Bat Grain Count Actually Means',
			'summary'    => 'Grain count on a cricket bat explained: what it tells you about performance, why more isn\'t always better, and how grain relates to willow grade.',
			'minutes'    => 1,
			'body'       => '<p>If you’ve shopped for an English willow bat, you’ve seen grain count mentioned — usually as a selling point — without much explanation of what it actually tells you.</p>
<h2>What grain is</h2>
<p>The grains are the vertical lines visible on the face of the bat, each representing a year of the tree’s growth. Grain count is simply how many of these lines appear across the face.</p>
<h2>What it does and doesn’t tell you</h2>
<p>A higher grain count generally means a younger tree grew faster, which can mean tighter, straighter fibres — often (not always) associated with a firmer, more consistent surface. Straightness and evenness of the grain matter more than the raw number.</p>
<h2>How grain relates to grade</h2>
<p>This is why willow grading exists as a separate, more complete measure than grain count alone. Explore our <a href="/shop/">Shop page</a> or design your layout directly in the <a href="/custom-bat/">Custom Bat Builder</a>.</p>',
		),
		'grade-1-vs-grade-5-english-willow' => array(
			'title'      => 'Grade 1 vs. Grade 5 English Willow — What’s the Real Difference?',
			'meta_title' => 'Grade 1 vs Grade 5 English Willow — The Real Difference',
			'summary'    => 'Grade 1 and Grade 5 English willow cricket bats compared: what actually changes between grades, and how to decide which one fits your game and budget.',
			'minutes'    => 1,
			'body'       => '<p>“Grade 1” sounds like a technical spec, but it’s really a quality classification of the willow cleft itself — here’s what actually changes as you move from Grade 5 up to Grade 1.</p>
<h2>What grading measures</h2>
<p>Willow grading looks at how straight and evenly spaced the grain lines are, how few blemishes the cleft has, and how clean and consistent the face looks overall.</p>
<h2>Does Grade 5 actually perform worse?</h2>
<p>Not necessarily in a way you’d feel immediately. A Grade 5 bat is still genuine English willow — it will still outperform a Kashmir willow or composite bat at a similar price.</p>
<h2>The honest answer</h2>
<p>If budget is tight, don’t feel you need Grade 1 to play well. See our full lineup on the <a href="/shop/">Shop page</a>, or build a custom bat at whichever grade fits your budget using our <a href="/custom-bat/">Custom Bat Builder</a>.</p>',
		),
		'how-to-tell-if-bat-pickup-is-right' => array(
			'title'      => 'How to Tell If Your Bat’s Pickup Is Right for You',
			'meta_title' => 'How to Tell If Your Cricket Bat\'s Pickup Is Right',
			'summary'    => 'A quick way to test whether your cricket bat\'s pickup and weight actually suit your game — and what to change if it doesn\'t.',
			'minutes'    => 1,
			'body'       => '<p>“Pickup” is the word players use for how heavy a bat feels when you lift it — and it matters more than the number stamped on the label.</p>
<h2>Why the printed weight lies</h2>
<p>Two bats both marked 2lb 9oz can feel completely different depending on where the wood is concentrated. A bat with weight low toward the toe swings differently from one with weight distributed toward the shoulders.</p>
<h2>A simple pickup test</h2>
<p>Hold the bat in your normal grip and lift it to the top of your backlift without swinging. If it feels noticeably heavier there than it did standing still, the pickup is likely too heavy for you.</p>
<h2>If your current bat doesn’t feel right</h2>
<p>Before buying a new bat, it’s often worth having your current one weight-balanced by our workshop. If you are buying new, our <a href="/custom-bat/">Custom Bat Builder</a> lets you choose spine height independently of weight. Check out more options on our <a href="/shop/">Shop page</a>.</p>',
		),
	),
);
