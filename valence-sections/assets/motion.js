/*
 * Valence motion: reveals elements and headings as they scroll into view, once.
 * See assets/motion.css for the attributes. No library: on each scroll frame, any waiting element
 * whose top has reached the trigger line is revealed (also when it was scrolled past quickly).
 */
(function () {
	'use strict';

	var root = document.documentElement;
	window.vxMotionReady = true; // tells the <head> fail-safe that this script loaded

	if (!root.classList.contains('vx-motion')) {
		root.classList.remove('vx-motion');
		return;
	}

	var LETTER_STEP_MS = 15; // gap between letters writing in
	var WORD_STEP_MS = 45; // gap between words writing in
	var STAGGER_STEP_MS = 90; // gap between staggered siblings
	var TRIGGER = 0.88; // reveal once an element's top is 12% above the bottom of the screen
	var TRIGGER_FOOTER = 0.98; // the footer's last rows can never rise 12%

	/**
	 * Wrap every letter (or word) of an element's text in spans with increasing delays,
	 * keeping inner elements (e.g. a gold <span>). Screen readers read the original text.
	 *
	 * @param {HTMLElement} element
	 */
	function splitText(element) {
		var byWord = element.getAttribute('data-reveal-text') === 'words';
		var step = byWord ? WORD_STEP_MS : LETTER_STEP_MS;
		var index = 0;

		element.setAttribute('aria-label', element.textContent.replace(/\s+/g, ' ').trim());

		function makeUnit(text) {
			var span = document.createElement('span');
			span.className = 'vx-split';
			span.textContent = text;
			span.style.setProperty('--split-delay', index++ * step + 'ms');
			return span;
		}

		function splitNode(node) {
			if (node.nodeType === Node.ELEMENT_NODE) {
				Array.prototype.slice.call(node.childNodes).forEach(splitNode);
				return;
			}
			if (node.nodeType !== Node.TEXT_NODE || !node.textContent.trim()) {
				return;
			}
			var fragment = document.createDocumentFragment();
			node.textContent.split(/(\s+)/).forEach(function (part) {
				if (!part) {
					return;
				}
				if (/^\s+$/.test(part)) {
					fragment.appendChild(document.createTextNode(' '));
					return;
				}
				var word = document.createElement('span');
				word.className = 'vx-split-word';
				word.setAttribute('aria-hidden', 'true');
				if (byWord) {
					word.appendChild(makeUnit(part));
				} else {
					Array.from(part).forEach(function (letter) {
						word.appendChild(makeUnit(letter));
					});
				}
				fragment.appendChild(word);
			});
			node.parentNode.replaceChild(fragment, node);
		}

		splitNode(element);
	}

	function reveal(element) {
		element.classList.add('is-revealed');
	}

	// Give a revealed element back to its own styles once its animation ends.
	document.addEventListener('animationend', function (event) {
		if (event.animationName === 'vx-reveal' && event.target.hasAttribute('data-reveal')) {
			event.target.removeAttribute('data-reveal');
			event.target.classList.remove('is-revealed');
		}
	});

	// Staggered groups: each [data-reveal] inside follows the previous one.
	document.querySelectorAll('[data-reveal-stagger]').forEach(function (group) {
		group.querySelectorAll('[data-reveal], [data-reveal-text]').forEach(function (item, i) {
			item.style.setProperty('--reveal-delay', i * STAGGER_STEP_MS + 'ms');
		});
	});

	window.vxSplitText = splitText; // used by the hero headline rotation (assets/js/home-hero.js)
	document.querySelectorAll('[data-reveal-text]').forEach(splitText);

	var waiting = Array.prototype.slice.call(document.querySelectorAll('[data-reveal], [data-reveal-text]'));
	var frame = 0;

	function check() {
		frame = 0;
		var height = window.innerHeight;
		waiting = waiting.filter(function (element) {
			var line = height * (element.closest('.vxf') ? TRIGGER_FOOTER : TRIGGER);
			if (element.getBoundingClientRect().top < line) {
				reveal(element);
				return false;
			}
			return true;
		});
		if (!waiting.length) {
			window.removeEventListener('scroll', schedule);
			window.removeEventListener('resize', schedule);
		}
	}

	function schedule() {
		if (!frame) {
			frame = requestAnimationFrame(check);
		}
	}

	window.addEventListener('scroll', schedule, { passive: true });
	window.addEventListener('resize', schedule);
	check();
})();
