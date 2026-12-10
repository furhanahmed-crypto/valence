/*
 * HOME – Reviews: previous/next buttons and the "active" review.
 * The card nearest the middle of the row gets .is-active (larger, gold focus);
 * it moves as the row slides.
 */
(function () {
	'use strict';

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

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var step = cards[0].offsetWidth + parseFloat(getComputedStyle(track).columnGap || 0);
				track.scrollBy({ left: step * Number(button.dataset.vxDir), behavior: 'smooth' });
			});
		});

		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	});
})();
