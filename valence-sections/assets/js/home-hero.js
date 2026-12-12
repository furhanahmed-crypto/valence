/*
 * HOME – Hero headlines: the <h1> takes turns between the headlines in data/home-hero.php.
 * Each one writes in letter by letter (the site's reveal), holds for 3 s, then leaves the same way
 * in reverse (last letter first) before the next writes in. Uses motion.js's letter split, so it
 * only runs when motion is on (not for reduced motion). The heading keeps the height of the
 * tallest headline, so the hero never jumps.
 */
(function () {
	'use strict';

	var title = document.querySelector('[data-hero-titles]');
	if (!title || typeof window.vxSplitText !== 'function') {
		return;
	}
	var titles = JSON.parse(title.dataset.heroTitles || '[]');
	if (titles.length < 2) {
		return;
	}

	var HOLD_MS = 3000; // how long a headline stays fully written
	var LETTER_STEP_MS = 15; // matches motion.js
	var LETTER_IN_MS = 600; // matches vx-reveal-letter
	var LETTER_OUT_MS = 500; // matches vx-leave-letter
	var current = 0;

	function letters() {
		return title.querySelectorAll('.vx-split');
	}

	// White line + gold line, then split into letters like every other heading
	function write(index) {
		var pair = titles[index];
		title.textContent = pair[0] + ' ';
		var gold = document.createElement('span');
		gold.className = 'vx-gold';
		gold.textContent = pair[1];
		title.appendChild(gold);
		window.vxSplitText(title);
	}

	// Height of the tallest headline, so the layout below never moves
	function holdHeight() {
		title.style.minHeight = '';
		var tallest = 0;
		titles.forEach(function (pair, index) {
			write(index);
			tallest = Math.max(tallest, title.offsetHeight);
		});
		write(current);
		title.classList.add('is-revealed');
		title.style.minHeight = tallest + 'px';
	}

	function revealMs() {
		return (letters().length - 1) * LETTER_STEP_MS + LETTER_IN_MS;
	}

	function leave(done) {
		var all = letters();
		all.forEach(function (letter, i) {
			letter.style.setProperty('--split-out', (all.length - 1 - i) * LETTER_STEP_MS + 'ms');
		});
		title.classList.add('is-leaving');
		setTimeout(done, (all.length - 1) * LETTER_STEP_MS + LETTER_OUT_MS);
	}

	function next() {
		if (document.hidden) {
			setTimeout(next, HOLD_MS); // wait while the tab is in the background
			return;
		}
		leave(function () {
			current = (current + 1) % titles.length;
			title.classList.remove('is-leaving', 'is-revealed');
			title.style.setProperty('--reveal-delay', '0ms');
			write(current);
			void title.offsetWidth; // restart the letter animation
			title.classList.add('is-revealed');
			setTimeout(next, revealMs() + HOLD_MS);
		});
	}

	holdHeight();
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(holdHeight); // measure again in the real heading font
	}
	var resizeTimer = 0;
	window.addEventListener('resize', function () {
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(holdHeight, 250);
	});
	setTimeout(next, revealMs() + 400 + HOLD_MS); // after the first headline has written in
})();
