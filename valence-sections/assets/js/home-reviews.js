(function () {
	document.querySelectorAll('[data-vx-reviews]').forEach(function (section) {
		var track = section.querySelector('.vx-reviews__track');
		var buttons = section.querySelectorAll('[data-vx-dir]');

		function updateButtons() {
			var maxScroll = track.scrollWidth - track.clientWidth - 2;
			buttons[0].disabled = track.scrollLeft <= 2;
			buttons[1].disabled = track.scrollLeft >= maxScroll;
		}

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var card = track.querySelector('.vx-reviews__card');
				var step = card.offsetWidth + parseFloat(getComputedStyle(track).columnGap || 0);
				track.scrollBy({ left: step * Number(button.dataset.vxDir), behavior: 'smooth' });
			});
		});

		track.addEventListener('scroll', updateButtons, { passive: true });
		updateButtons();
	});
})();
