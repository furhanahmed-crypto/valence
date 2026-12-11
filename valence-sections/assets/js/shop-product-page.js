/* SHOP – Product Page (sections/shop-product-page.php): gallery, zoom viewer, add to cart,
   phone buy bar and the "Ask a question" form. Runs only where the product page is on screen. */
(function () {
	'use strict';

	var page = document.querySelector('.vx-product-page');
	if (!page) {
		return;
	}

	var labels = JSON.parse(page.dataset.labels || '{}');
	var RESET_LABEL_MS = 2200;
	var ZOOM_MIN = 1;
	var ZOOM_MAX = 4;
	var ZOOM_STEP = 0.5;

	/* Gallery: thumbnails swap the main photo */
	var main = page.querySelector('[data-main]');
	page.querySelectorAll('[data-thumb]').forEach(function (thumb) {
		thumb.addEventListener('click', function () {
			main.src = thumb.dataset.thumb;
			page.querySelectorAll('[data-thumb]').forEach(function (other) {
				other.classList.toggle('is-active', other === thumb);
			});
		});
	});

	/* Zoom viewer: native <dialog> (Esc closes it), wheel or buttons zoom, drag pans */
	var dialog = page.querySelector('[data-zoom-dialog]');
	var stage = page.querySelector('[data-zoom-stage]');
	var zoomImg = page.querySelector('[data-zoom-img]');
	var zoom = ZOOM_MIN;

	function setZoom(next) {
		zoom = Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, next));
		zoomImg.style.width = zoom * 100 + '%';
		stage.classList.toggle('is-zoomed', zoom > ZOOM_MIN);
	}

	page.querySelector('[data-zoom]').addEventListener('click', function () {
		zoomImg.src = main.src;
		setZoom(ZOOM_MIN);
		dialog.showModal();
	});
	page.querySelector('[data-zoom-close]').addEventListener('click', function () {
		dialog.close();
	});
	dialog.addEventListener('click', function (event) {
		if (event.target === dialog) {
			dialog.close();
		}
	});
	page.querySelectorAll('[data-zoom-step]').forEach(function (button) {
		button.addEventListener('click', function () {
			setZoom(zoom + Number(button.dataset.zoomStep) * ZOOM_STEP);
		});
	});
	stage.addEventListener('wheel', function (event) {
		event.preventDefault();
		setZoom(zoom + (event.deltaY < 0 ? 0.2 : -0.2));
	}, { passive: false });

	var drag = null;
	stage.addEventListener('pointerdown', function (event) {
		if (zoom > ZOOM_MIN) {
			drag = { x: event.clientX, y: event.clientY, left: stage.scrollLeft, top: stage.scrollTop };
			stage.setPointerCapture(event.pointerId);
		}
	});
	stage.addEventListener('pointermove', function (event) {
		if (drag) {
			stage.scrollLeft = drag.left - (event.clientX - drag.x);
			stage.scrollTop = drag.top - (event.clientY - drag.y);
		}
	});
	stage.addEventListener('pointerup', function () {
		drag = null;
	});

	/* Add to cart through WooCommerce's own endpoint, then refresh the header cart count */
	function applyFragments(fragments) {
		Object.keys(fragments || {}).forEach(function (selector) {
			document.querySelectorAll(selector).forEach(function (element) {
				element.outerHTML = fragments[selector];
			});
		});
		if (window.jQuery) {
			window.jQuery(document.body).trigger('wc_fragment_refresh');
		}
	}

	function showFor(button, text) {
		button.textContent = text;
		setTimeout(function () {
			button.textContent = button.dataset.label;
			button.disabled = false;
		}, RESET_LABEL_MS);
	}

	page.querySelectorAll('[data-add-to-cart]').forEach(function (button) {
		button.dataset.label = button.textContent;
		button.addEventListener('click', function () {
			button.disabled = true;
			button.textContent = labels.adding;
			var body = new URLSearchParams({ product_id: button.dataset.addToCart, quantity: 1 });
			fetch(page.dataset.cartUrl, { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (response) {
					return response.json();
				})
				.then(function (result) {
					if (!result || result.error) {
						throw new Error('add_to_cart refused');
					}
					applyFragments(result.fragments);
					showFor(button, labels.added);
				})
				.catch(function (error) {
					console.error('Valence add to cart:', error);
					showFor(button, labels.error);
				});
		});
	});

	/* Phone buy bar: shows once the main buttons have scrolled out of view */
	var bar = page.querySelector('[data-buy-bar]');
	var actions = page.querySelector('[data-buy-actions]');
	if (bar && actions && 'IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			var entry = entries[0];
			bar.classList.toggle('is-visible', !entry.isIntersecting && entry.boundingClientRect.top < 0);
		}).observe(actions);
	}

	/* Ask a question */
	var form = page.querySelector('[data-ask]');
	if (form) {
		var status = form.querySelector('[role="status"]');
		form.addEventListener('submit', function (event) {
			event.preventDefault();
			var submit = form.querySelector('[type="submit"]');
			submit.disabled = true;
			fetch(page.dataset.ajaxUrl, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
				.then(function (response) {
					return response.json();
				})
				.then(function (result) {
					if (!result || !result.success) {
						throw new Error('question refused');
					}
					form.reset();
					status.textContent = labels.sent;
				})
				.catch(function (error) {
					console.error('Valence question form:', error);
					status.textContent = labels.failed;
				})
				.finally(function () {
					submit.disabled = false;
				});
		});
	}
})();
