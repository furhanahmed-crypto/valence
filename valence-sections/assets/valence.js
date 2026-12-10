/*
 * Valence design system: small shared behaviours.
 * - Fades sections in as they scroll into view (.vx-reveal).
 */
(function () {
	'use strict';

	var REVEAL_MARGIN = '0px 0px -10% 0px';
	var items = document.querySelectorAll('.vx-reveal');

	if (!items.length || !('IntersectionObserver' in window)) {
		return;
	}

	document.documentElement.classList.add('vx-js');

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-in');
				observer.unobserve(entry.target);
			}
		});
	}, { rootMargin: REVEAL_MARGIN });

	items.forEach(function (item) {
		observer.observe(item);
	});
})();
