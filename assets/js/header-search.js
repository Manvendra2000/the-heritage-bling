/**
 * Lightweight toggle for the Heritage Bling header product search panel.
 */
(function () {
	'use strict';

	var toggle = document.querySelector('[data-hb-search-open]');
	var panel = document.getElementById('hb-header-search-panel');

	if (!toggle || !panel) {
		return;
	}

	var closeBtn = panel.querySelector('[data-hb-search-close]');
	var input = panel.querySelector('input[type="search"]');
	var header = toggle.closest('.hb-site-header');

	function setOpen(open) {
		panel.hidden = !open;
		panel.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');

		if (open && input) {
			window.setTimeout(function () {
				input.focus();
			}, 30);
		} else if (!open) {
			toggle.focus();
		}
	}

	toggle.addEventListener('click', function (e) {
		e.preventDefault();
		setOpen(panel.hidden);
	});

	if (closeBtn) {
		closeBtn.addEventListener('click', function (e) {
			e.preventDefault();
			setOpen(false);
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !panel.hidden) {
			setOpen(false);
		}
	});

	document.addEventListener('click', function (e) {
		if (!panel.hidden && header && !header.contains(e.target)) {
			panel.hidden = true;
			panel.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
		}
	});
})();
