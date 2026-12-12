/*
 * HOME – Happy customers: the photo wheel that never stops.
 *
 * One number, `pos`, says how far the wheel has turned (in photos). Each frame every card gets
 * --s (signed distance from the front, the short way round), --d (unsigned) and a z-index that rises
 * to the right; assets/css/home-happy-customers.css places it on the arc.
 *
 * Speed: the first time the wheel comes into view it starts very fast and slows over 3 s (about
 * 24 photos) to a steady cruise, then keeps turning like a marquee. Cruise = 2.2x the home marquee's
 * speed, matched in pixels at the front of the wheel. Pauses while hovered or off screen; stands still
 * for visitors who turn off motion.
 */
(function () {
	'use strict';

	var INTRO_MS = 3000; // fast start, easing down to cruise
	var INTRO_PHOTOS = 24; // photos passed during the intro
	var CRUISE_FACTOR = 2.2; // cruise speed vs the home marquee
	var FALLBACK_MARQUEE_PX_S = 60; // if the page has no marquee to measure
	var AWAY = 4.5; // fully faded by here (see opacity in the CSS)
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Pixels per second of the home marquee (one group slides by its own width per loop)
	function marqueeSpeed() {
		var marquee = document.querySelector('.vx-marquee');
		var group = marquee && marquee.querySelector('.vx-marquee__group');
		var seconds = marquee ? parseFloat(getComputedStyle(marquee).getPropertyValue('--vx-marquee-speed')) : 0;
		return group && seconds ? group.offsetWidth / seconds : FALLBACK_MARQUEE_PX_S;
	}

	function setupStack(stack) {
		var cards = Array.prototype.slice.call(stack.querySelectorAll('.vx-stack__card'));
		var count = cards.length;
		if (!count || reduceMotion || !('IntersectionObserver' in window)) {
			return;
		}
		var pos = 0;
		var frame = 0;
		var last = 0;
		var started = 0;
		var cruise = 0; // photos per ms
		var boost = 0; // extra photos per ms at the very start of the intro
		var onScreen = false;
		var hovered = false;

		function render() {
			for (var i = 0; i < count; i++) {
				var diff = (((i - pos) % count) + count) % count;
				var s = diff > count / 2 ? diff - count : diff;
				var d = Math.abs(s);
				cards[i].style.setProperty('--s', s.toFixed(4));
				cards[i].style.setProperty('--d', d.toFixed(4));
				cards[i].style.zIndex = String(1000 + Math.round(s * 100)); // right-hand card on top
				cards[i].classList.toggle('is-away', d > AWAY);
			}
		}

		// Distance in px between the front card and the next one, to turn px/s into photos/ms
		function photoWidthPx() {
			var front = cards[0].getBoundingClientRect();
			var next = cards[1].getBoundingClientRect();
			return Math.abs((next.left + next.width / 2) - (front.left + front.width / 2)) || cards[0].offsetWidth;
		}

		function tick(now) {
			var dt = Math.min(64, now - last); // a skipped frame (tab switch) never jumps far
			last = now;
			var t = Math.min(1, (now - started) / INTRO_MS);
			if (!hovered) {
				pos += (cruise + boost * Math.pow(1 - t, 3)) * dt; // cubic slow-down to cruise
				render();
			}
			frame = onScreen ? requestAnimationFrame(tick) : 0;
		}

		function run() {
			if (!frame) {
				last = performance.now();
				frame = requestAnimationFrame(tick);
			}
		}

		stack.addEventListener('mouseenter', function () {
			hovered = true;
		});
		stack.addEventListener('mouseleave', function () {
			hovered = false;
		});

		render();
		stack.classList.add('is-waiting');
		new IntersectionObserver(function (entries) {
			onScreen = entries[0].isIntersecting;
			if (onScreen && !started) {
				// First view: fade in already spinning. The boost's cubic fade adds boost × INTRO_MS / 4
				// photos on top of cruise, so pick it to pass INTRO_PHOTOS in the 3 s.
				cruise = (CRUISE_FACTOR * marqueeSpeed()) / photoWidthPx() / 1000;
				boost = Math.max(0, (INTRO_PHOTOS - cruise * INTRO_MS) * 4 / INTRO_MS);
				started = performance.now();
				stack.classList.remove('is-waiting');
			}
			if (onScreen) {
				run();
			}
		}, { threshold: 0.2 }).observe(stack);
	}

	document.querySelectorAll('[data-vx-stack]').forEach(setupStack);
})();
