/* CONTACT – Contact Us form and the booking popup (sections/contact.php).
   window.valanceOpenBookingModal( 'Service name' ) opens the popup from any button. */
(function () {
	'use strict';

	var popup = document.querySelector('[data-booking]');

	/* Popup: native <dialog>; Esc and the close button shut it, as does a click on the backdrop */
	window.valanceOpenBookingModal = function (service) {
		if (!popup) {
			return;
		}
		var title = service ? 'Book ' + service : popup.dataset.defaultTitle;
		popup.querySelector('[data-contact-title]').textContent = title;
		popup.querySelector('[name="subject"]').value = title;
		popup.showModal();
	};
	window.valanceCloseBookingModal = function () {
		if (popup && popup.open) {
			popup.close();
		}
	};
	if (popup) {
		popup.querySelector('[data-booking-close]').addEventListener('click', window.valanceCloseBookingModal);
		popup.addEventListener('click', function (event) {
			if (event.target === popup) {
				popup.close();
			}
		});
		if ('openOnLoad' in popup.dataset) {
			popup.showModal();
		}
	}

	/* Every enquiry form: check, send, then thank the visitor in place */
	document.querySelectorAll('[data-contact-form]').forEach(function (form) {
		var labels = JSON.parse(form.dataset.labels || '{}');
		var status = form.querySelector('[data-contact-status]');
		var button = form.querySelector('[type="submit"]');

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			var valid = true;
			['name', 'email'].forEach(function (name) {
				var field = form.elements[name];
				var ok = field.checkValidity() && field.value.trim() !== '';
				field.closest('.vx-field').classList.toggle('is-invalid', !ok);
				valid = valid && ok;
			});
			if (!valid) {
				status.textContent = labels.required;
				return;
			}
			button.disabled = true;
			status.textContent = labels.sending;
			fetch(form.dataset.url, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
				.then(function (response) {
					return response.json();
				})
				.then(function (result) {
					if (!result || !result.success) {
						throw new Error('enquiry refused');
					}
					form.reset();
					status.textContent = labels.sent;
				})
				.catch(function (error) {
					console.error('Valence contact form:', error);
					status.textContent = labels.failed;
				})
				.finally(function () {
					button.disabled = false;
				});
		});
	});
})();
