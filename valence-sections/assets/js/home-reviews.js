/*
 * HOME – Reviews: previous/next buttons and the "active" review.
 * The card nearest the middle of the row gets .is-active (larger, gold focus);
 * it moves as the row slides. The row advances by itself every 3 seconds, looping back
 * to the start. Using the buttons or swiping restarts the 3 seconds; a hidden tab pauses it.
 */
(function () {
	'use strict';

	var AUTOPLAY_MS = 3000;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.querySelectorAll('[data-vx-reviews]').forEach(function (section) {
		var track = section.querySelector('.vx-reviews__track');
		var cards = track.querySelectorAll('.vx-reviews__card');
		var buttons = section.querySelectorAll('[data-vx-dir]');
		var frame = 0;

		function updateButtons() {
			var maxScroll = track.scrollWidth - track.clientWidth - 2;
			buttons[0].disabled = track.scrollLeft <= 2;
			buttons[1].disabled = track.scrollLeft >= maxScroll;
		}

		function updateActive() {
			var middle = track.scrollLeft + track.clientWidth / 2;
			var nearest = null;
			var nearestDistance = Infinity;
			cards.forEach(function (card) {
				var distance = Math.abs(card.offsetLeft + card.offsetWidth / 2 - middle);
				if (distance < nearestDistance) {
					nearestDistance = distance;
					nearest = card;
				}
			});
			cards.forEach(function (card) {
				card.classList.toggle('is-active', card === nearest);
			});
		}

		function update() {
			cancelAnimationFrame(frame);
			frame = requestAnimationFrame(function () {
				updateButtons();
				updateActive();
			});
		}

		function slide(direction) {
			var step = cards[0].offsetWidth + parseFloat(getComputedStyle(track).columnGap || 0);
			track.scrollBy({ left: step * direction, behavior: 'smooth' });
		}

		// Autoplay: next card every 3 s; at the end, back to the first
		var timer = 0;
		function restart() {
			clearInterval(timer);
			if (reduceMotion) {
				return;
			}
			timer = setInterval(function () {
				if (document.hidden) {
					return;
				}
				var atEnd = track.scrollLeft >= track.scrollWidth - track.clientWidth - 2;
				if (atEnd) {
					track.scrollTo({ left: 0, behavior: 'smooth' });
				} else {
					slide(1);
				}
			}, AUTOPLAY_MS);
		}
		track.addEventListener('touchstart', restart, { passive: true });

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				slide(Number(button.dataset.vxDir));
				restart(); // a full 3 s after the visitor's own move
			});
		});

		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
		restart();
	});
})();
