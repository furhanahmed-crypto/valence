(function () {
	var TICKER_INTERVAL_MS = 4500;
	var SCROLL_THRESHOLD_PX = 40;
	var header = document.querySelector('[data-vxh]');
	if (!header || header.dataset.vxhBound) {
		return;
	}
	header.dataset.vxhBound = '1';

	var burger = header.querySelector('.vxh-burger');
	var root = document.documentElement;

	function setHeaderHeight() {
		root.style.setProperty('--vx-header-h', header.offsetHeight + 'px');
	}

	function onScroll() {
		header.classList.toggle('is-scrolled', window.scrollY > SCROLL_THRESHOLD_PX);
	}

	function setMenuOpen(isOpen) {
		header.classList.toggle('is-open', isOpen);
		document.body.classList.toggle('vxh-locked', isOpen);
		burger.setAttribute('aria-expanded', String(isOpen));
		burger.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
	}

	// Rotating promo messages
	var slides = header.querySelectorAll('.vxh-bar__ticker p');
	var current = 0;
	if (slides.length > 1) {
		setInterval(function () {
			slides[current].classList.remove('is-active');
			current = (current + 1) % slides.length;
			slides[current].classList.add('is-active');
		}, TICKER_INTERVAL_MS);
	}

	burger.addEventListener('click', function () {
		setMenuOpen(!header.classList.contains('is-open'));
	});

	header.querySelectorAll('.vxh-sub-toggle').forEach(function (toggle) {
		toggle.addEventListener('click', function () {
			var item = toggle.closest('.vxh-item');
			var isExpanded = !item.classList.contains('is-expanded');
			item.classList.toggle('is-expanded', isExpanded);
			toggle.setAttribute('aria-expanded', String(isExpanded));
		});
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && header.classList.contains('is-open')) {
			setMenuOpen(false);
			burger.focus();
		}
	});

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', setHeaderHeight);
	window.addEventListener('load', setHeaderHeight);
	header.addEventListener('transitionend', setHeaderHeight);
	onScroll();
	setHeaderHeight();
})();
