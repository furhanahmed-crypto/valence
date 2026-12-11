/* SHOP – Custom Bat Builder (sections/shop-custom-bat-builder.php): one step at a time,
   a live build summary and the submit. The total shown here is for display only: the server
   prices the build itself. Runs only where the builder is on the page. */
(function () {
	'use strict';

	var form = document.querySelector('[data-builder]');
	if (!form) {
		return;
	}

	var labels = JSON.parse(form.dataset.labels || '{}');
	var steps = Array.prototype.slice.call(form.querySelectorAll('[data-step]'));
	var back = form.querySelector('[data-back]');
	var next = form.querySelector('[data-next]');
	var pay = form.querySelector('[data-pay]');
	var status = form.querySelector('[data-status]');
	var engrave = form.querySelector('[data-engrave]');
	var current = 0;
	var SCROLL_OFFSET = 120;

	function formatInr(amount) {
		return '₹' + Number(amount).toLocaleString('en-IN');
	}

	function checked(step) {
		return step.querySelector('input[type="radio"]:checked');
	}

	/* Summary: one row per answered step, the running total and the progress bar */
	function renderSummary() {
		var rows = form.querySelector('[data-rows]');
		var total = 0;
		rows.innerHTML = '';
		steps.forEach(function (step) {
			var input = checked(step);
			if (!input) {
				return;
			}
			var price = Number(input.dataset.price) || 0;
			total += price;
			var row = document.createElement('div');
			var term = document.createElement('dt');
			var value = document.createElement('dd');
			term.textContent = step.dataset.label;
			value.textContent = input.dataset.label;
			if (price > 0 && input.name !== 'model') {
				value.textContent += ' (+' + formatInr(price) + ')';
			}
			row.append(term, value);
			rows.append(row);
		});
		form.querySelector('[data-total]').textContent = formatInr(total);
		form.querySelector('[data-empty]').hidden = rows.children.length > 0;
		form.querySelector('[data-progress]').style.width = (current / (steps.length - 1)) * 100 + '%';
	}

	function show(index) {
		steps[current].hidden = true;
		current = index;
		var step = steps[current];
		var isLast = current === steps.length - 1;
		step.hidden = false;
		back.hidden = current === 0;
		next.hidden = isLast;
		pay.hidden = !isLast;
		next.disabled = !isLast && !checked(step);
		status.textContent = '';
		renderSummary();
		window.scrollTo({ top: step.getBoundingClientRect().top + window.scrollY - SCROLL_OFFSET, behavior: 'smooth' });
	}

	form.addEventListener('change', function (event) {
		if (event.target.type !== 'radio') {
			return;
		}
		next.disabled = false;
		if (event.target.name === 'engraving') {
			var wantsName = event.target.value === 'name-engraving';
			engrave.hidden = !wantsName;
			engrave.querySelector('input').required = wantsName;
		}
		renderSummary();
	});
	next.addEventListener('click', function () {
		show(current + 1);
	});
	back.addEventListener('click', function () {
		show(current - 1);
	});

	/* Submit: highlight missing fields, else send to the server and go to checkout */
	form.addEventListener('submit', function (event) {
		event.preventDefault();
		var fields = steps[current].querySelectorAll('input, select, textarea');
		var valid = true;
		fields.forEach(function (field) {
			var ok = field.checkValidity();
			field.closest('.vx-field').classList.toggle('is-invalid', !ok);
			valid = valid && ok;
		});
		if (!valid) {
			status.textContent = labels.required;
			return;
		}
		pay.disabled = true;
		status.textContent = labels.paying;
		fetch(form.dataset.ajaxUrl, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
			.then(function (response) {
				return response.json();
			})
			.then(function (result) {
				if (!result || !result.success) {
					throw new Error('build refused: ' + JSON.stringify(result && result.data));
				}
				window.location.href = result.data.url;
			})
			.catch(function (error) {
				console.error('Valence custom bat:', error);
				status.textContent = labels.failed;
				pay.disabled = false;
			});
	});

	renderSummary();
})();
