/* GLOBAL – Promo popup (sections/global-promo-popup.php).
   Opens after data-promo-delay ms, once per browser session: closing it in any way (X, "Maybe later",
   the shop button, Esc or a click on the backdrop) hides it until the visitor's tab or browser closes. */
(function () {
	var STORAGE_KEY = 'vx-promo-closed';
	var TOAST_MS = 2500;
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
		// Focus the dialog, not its first button: no focus ring on the close button for mouse users,
		// keyboard users still Tab to it first
		popup.setAttribute('tabindex', '-1');
		popup.focus();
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

	/* Copy: the Clipboard API where allowed (https only), else the older execCommand route. The helper
	   textarea goes inside the dialog: an open modal dialog makes the rest of the page inert, so a
	   textarea outside it can't be selected and the copy silently fails. */
	function copyWithSelection(text) {
		var helper = document.createElement('textarea');
		helper.value = text;
		helper.setAttribute('readonly', '');
		helper.className = 'vx-promo__copy-helper';
		popup.appendChild(helper);
		helper.select();
		var copied = false;
		try {
			copied = document.execCommand('copy');
		} catch (error) {
			copied = false;
		}
		popup.removeChild(helper);
		return copied;
	}

	function copyText(text) {
		if (navigator.clipboard && window.isSecureContext) {
			return navigator.clipboard.writeText(text).catch(function () {
				return copyWithSelection(text) ? undefined : Promise.reject();
			});
		}
		return copyWithSelection(text) ? Promise.resolve() : Promise.reject();
	}

	var toast = popup.querySelector('[data-promo-toast]');
	var toastTimer;
	function showToast() {
		if (!toast) {
			return;
		}
		clearTimeout(toastTimer);
		toast.classList.add('is-visible');
		toastTimer = setTimeout(function () {
			toast.classList.remove('is-visible');
		}, TOAST_MS);
	}

	var copyButton = popup.querySelector('[data-promo-copy]');
	var code = popup.querySelector('[data-promo-code]');
	if (copyButton && code) {
		var copyLabel = copyButton.textContent;
		copyButton.addEventListener('click', function () {
			copyText(code.textContent.trim()).then(function () {
				copyButton.textContent = copyButton.dataset.copied;
				showToast();
				setTimeout(function () {
					copyButton.textContent = copyLabel;
				}, TOAST_MS);
			}, function () {
				window.getSelection().selectAllChildren(code); // copy refused: select it to copy by hand
			});
		});
	}

	setTimeout(open, parseInt(popup.dataset.promoDelay, 10) || 0);
})();
