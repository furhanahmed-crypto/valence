/* GLOBAL – Promo popup (sections/global-promo-popup.php).
   Opens after data-promo-delay ms, once per browser session: closing it in any way (X, "Maybe later",
   the shop button, Esc or a click on the backdrop) hides it until the visitor's tab or browser closes. */
(function () {
	var STORAGE_KEY = 'vx-promo-closed';
	var COPIED_RESET_MS = 2000;
	var popup = document.querySelector('[data-promo]');
	if (!popup || typeof popup.showModal !== 'function') {
		return;
	}

	function wasClosedThisSession() {
		try {
			return window.sessionStorage.getItem(STORAGE_KEY) === '1';
		} catch (error) {
			return false; // storage blocked (private mode): show it, closing still works for this page
		}
	}

	function rememberClosed() {
		try {
			window.sessionStorage.setItem(STORAGE_KEY, '1');
		} catch (error) {
			/* storage blocked: nothing to remember */
		}
	}

	if (wasClosedThisSession()) {
		return;
	}

	/* Load the image during the delay, so it is there when the popup opens */
	var image = popup.querySelector('[data-promo-src]');
	if (image) {
		image.src = image.dataset.promoSrc;
	}

	function open() {
		// Never on top of another popup (e.g. the booking form opened from ?service=): wait for the next page
		if (document.querySelector('dialog[open]')) {
			return;
		}
		popup.showModal();
	}

	popup.addEventListener('close', rememberClosed);
	popup.querySelectorAll('[data-promo-close]').forEach(function (button) {
		button.addEventListener('click', function () {
			popup.close();
		});
	});
	popup.addEventListener('click', function (event) {
		if (event.target === popup) {
			popup.close();
		}
	});

	var copyButton = popup.querySelector('[data-promo-copy]');
	var code = popup.querySelector('[data-promo-code]');
	if (copyButton && code && navigator.clipboard) {
		var copyLabel = copyButton.textContent;
		copyButton.addEventListener('click', function () {
			navigator.clipboard.writeText(code.textContent.trim()).then(function () {
				copyButton.textContent = copyButton.dataset.copied;
				setTimeout(function () {
					copyButton.textContent = copyLabel;
				}, COPIED_RESET_MS);
			}, function () {
				window.getSelection().selectAllChildren(code); // clipboard refused: select it to copy by hand
			});
		});
	} else if (copyButton) {
		copyButton.hidden = true; // no clipboard (http or old browser): the code is still there to type
	}

	setTimeout(open, parseInt(popup.dataset.promoDelay, 10) || 0);
})();
