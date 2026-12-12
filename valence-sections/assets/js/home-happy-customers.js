/*
 * HOME – Happy customers: photo wheel (Gemini's version).
 * One number, `pos`, says which photo is in front (fractional while moving). Each card gets --s (signed
 * distance from the front) and --d (unsigned); the CSS places it on the arc. Moves are an ease-out
 * (quart). On first view the wheel spins two full turns (24 photos) in 3 s and settles on photo 01.
 * Click a card, use the arrows, the arrow keys or swipe.
 */
(function () {
	'use strict';

	var INTRO_MS = 3000;
	var INTRO_STEPS = 24; // 2 full turns of 12 photos in the same 3 s (twice as fast); settles on photo 01
	var STEP_MS = 500;
	var AWAY = 4.5; // fully faded by here (see opacity in the CSS)
	var SWIPE_PX = 40;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function pad(n) {
		return (n < 10 ? '0' : '') + n;
	}

	function easeOutQuart(t) {
		return 1 - Math.pow(1 - t, 4);
	}

	function setupStack(stack) {
		var cards = Array.prototype.slice.call(stack.querySelectorAll('.vx-stack__card'));
		var count = cards.length;
		if (!count) return;

		var section = stack.closest('section') || document;
		var counter = section.querySelector('[data-vx-stack-count]');
		var pos = 0;
		var goal = 0;
		var rafId = 0;
		var activeFront = -1;

		function signedOffset(index) {
			var diff = (((index - pos) % count) + count) % count;
			return diff > count / 2 ? diff - count : diff;
		}

		function render() {
			for (var i = 0; i < count; i++) {
				var s = signedOffset(i);
				var d = Math.abs(s);
				cards[i].style.setProperty('--s', s.toFixed(4));
				cards[i].style.setProperty('--d', d.toFixed(4));
				// Right-hand card always on top of its left neighbour; same rule for the front card
				cards[i].style.zIndex = String(1000 + Math.round(s * 100));
				cards[i].classList.toggle('is-away', d > AWAY);
			}

			var front = ((Math.round(pos) % count) + count) % count;
			if (front !== activeFront) {
				activeFront = front;
				for (var j = 0; j < count; j++) {
					var isFront = j === front;
					cards[j].classList.toggle('is-front', isFront);
					cards[j].setAttribute('aria-current', isFront ? 'true' : 'false');
				}
				if (counter) {
					counter.textContent = pad(front + 1) + ' / ' + pad(count);
				}
			}
		}

		function animateTo(target, duration) {
			cancelAnimationFrame(rafId);
			goal = target;

			if (reduceMotion || duration <= 0) {
				pos = target;
				render();
				return;
			}

			var startPos = pos;
			var delta = target - startPos;
			var startTime = performance.now();

			function tick(now) {
				var t = Math.min(1, (now - startTime) / duration);
				pos = startPos + delta * easeOutQuart(t);
				render();
				if (t < 1) {
					rafId = requestAnimationFrame(tick);
				} else {
					pos = target;
					render();
				}
			}

			rafId = requestAnimationFrame(tick);
		}

		function goToStep(stepTarget) {
			animateTo(stepTarget, STEP_MS);
		}

		cards.forEach(function (card, index) {
			card.addEventListener('click', function () {
				var offset = Math.round(signedOffset(index));
				if (offset !== 0) {
					goToStep(Math.round(pos) + offset);
				}
			});
		});

		section.querySelectorAll('[data-vx-stack-dir]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				goToStep(goal + Number(btn.dataset.vxStackDir));
			});
		});

		stack.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
				e.preventDefault();
				goToStep(goal + (e.key === 'ArrowLeft' ? -1 : 1));
			}
		});

		var startX = null;
		stack.addEventListener('pointerdown', function (e) {
			startX = e.clientX;
		});
		stack.addEventListener('pointerup', function (e) {
			if (startX !== null && Math.abs(e.clientX - startX) > SWIPE_PX) {
				goToStep(goal + (e.clientX < startX ? 1 : -1));
			}
			startX = null;
		});

		render();

		if (!reduceMotion && 'IntersectionObserver' in window) {
			// Hidden until it comes into view, then it fades in already spinning (no still frame first)
			stack.classList.add('is-waiting');
			var io = new IntersectionObserver(function (entries) {
				if (entries[0].isIntersecting) {
					io.disconnect();
					stack.classList.remove('is-waiting');
					animateTo(INTRO_STEPS, INTRO_MS);
				}
			}, { threshold: 0.2 });
			io.observe(stack);
		}
	}

	document.querySelectorAll('[data-vx-stack]').forEach(setupStack);
})();
