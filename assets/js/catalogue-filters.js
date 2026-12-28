/**
 * Progressive-enhancement AJAX filtering, sorting, pagination, and mobile drawer
 * for The Heritage Bling WooCommerce catalogue archives.
 */
(function () {
	'use strict';

	var activeController = null;

	function getArchiveRoot() {
		return document.querySelector('[data-hb-archive]');
	}

	function setDrawerOpen(open) {
		var panel = document.getElementById('hb-filter-panel');
		var backdrop = document.querySelector('.hb-filter-backdrop');
		var trigger = document.querySelector('[data-hb-filter-open]');

		if (!panel) {
			return;
		}

		panel.classList.toggle('is-open', open);
		document.body.classList.toggle('hb-drawer-open', open);

		if (backdrop) {
			backdrop.hidden = !open;
		}
		if (trigger) {
			trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (!open) {
				trigger.focus();
			}
		}
	}

	function buildUrlFromForm(archiveRoot) {
		var baseUrl = archiveRoot.getAttribute('data-base-url') || window.location.pathname;
		var url = new URL(baseUrl, window.location.origin);
		var params = new URLSearchParams();

		var grouped = {};
		var checkboxes = archiveRoot.querySelectorAll('[data-hb-filter-form] input[type="checkbox"]:checked');
		checkboxes.forEach(function (box) {
			var param = box.getAttribute('data-hb-filter-param');
			if (!param) {
				return;
			}
			if (!grouped[param]) {
				grouped[param] = [];
			}
			if (grouped[param].indexOf(box.value) === -1) {
				grouped[param].push(box.value);
			}
		});

		Object.keys(grouped).forEach(function (key) {
			params.set(key, grouped[key].join(','));
		});

		var sortSelect = archiveRoot.querySelector('[data-hb-sort-select]');
		if (sortSelect && sortSelect.value && sortSelect.value !== 'menu_order') {
			params.set('orderby', sortSelect.value);
		}

		var currentSearch = new URLSearchParams(window.location.search);
		if (currentSearch.get('s')) {
			params.set('s', currentSearch.get('s'));
		}
		if (currentSearch.get('post_type')) {
			params.set('post_type', currentSearch.get('post_type'));
		}

		url.search = params.toString();
		return url.toString();
	}

	function fetchAndSwap(targetUrl, options) {
		var opts = options || {};
		var archiveRoot = getArchiveRoot();
		if (!archiveRoot) {
			window.location.href = targetUrl;
			return;
		}

		if (activeController && typeof activeController.abort === 'function') {
			activeController.abort();
		}
		activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;

		var results = document.getElementById('hb-catalog-results');
		if (results) {
			results.classList.add('is-loading');
			results.setAttribute('aria-busy', 'true');
		}

		fetch(targetUrl, {
			headers: { 'X-Requested-With': 'XMLHttpRequest' },
			signal: activeController ? activeController.signal : undefined,
			credentials: 'same-origin'
		})
			.then(function (res) {
				if (!res.ok) {
					throw new Error('Request failed: ' + res.status);
				}
				return res.text();
			})
			.then(function (html) {
				var doc = new DOMParser().parseFromString(html, 'text/html');
				var nextPanel = doc.getElementById('hb-filter-panel');
				var nextResults = doc.getElementById('hb-catalog-results');

				if (!nextResults) {
					window.location.href = targetUrl;
					return;
				}

				var currentPanel = document.getElementById('hb-filter-panel');
				var wasOpen = currentPanel && currentPanel.classList.contains('is-open');

				if (currentPanel && nextPanel) {
					currentPanel.innerHTML = nextPanel.innerHTML;
					currentPanel.classList.toggle('is-open', wasOpen);
				}

				var currentResults = document.getElementById('hb-catalog-results');
				if (currentResults) {
					currentResults.innerHTML = nextResults.innerHTML;
					currentResults.classList.remove('is-loading');
					currentResults.removeAttribute('aria-busy');
				}

				if (doc.title) {
					document.title = doc.title;
				}

				if (opts.push !== false) {
					window.history.pushState({ hbUrl: targetUrl }, '', targetUrl);
				}

				if (opts.scrollTop && currentResults) {
					currentResults.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			})
			.catch(function (err) {
				if (err && err.name === 'AbortError') {
					return;
				}
				window.location.href = targetUrl;
			});
	}

	document.addEventListener('change', function (e) {
		var archiveRoot = getArchiveRoot();
		if (!archiveRoot) {
			return;
		}

		if (e.target.matches('[data-hb-filter-form] input[type="checkbox"]')) {
			var nextUrl = buildUrlFromForm(archiveRoot);
			fetchAndSwap(nextUrl, { push: true, scrollTop: false });
		} else if (e.target.matches('[data-hb-sort-select]')) {
			var sortedUrl = buildUrlFromForm(archiveRoot);
			fetchAndSwap(sortedUrl, { push: true, scrollTop: false });
		}
	});

	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-hb-filter-open]')) {
			e.preventDefault();
			setDrawerOpen(true);
			return;
		}

		if (e.target.closest('[data-hb-filter-close]')) {
			e.preventDefault();
			setDrawerOpen(false);
			return;
		}

		var ajaxLink = e.target.closest('[data-hb-ajax-link], .hb-pagination a.page-numbers');
		if (ajaxLink && getArchiveRoot()) {
			var href = ajaxLink.getAttribute('href');
			if (!href) {
				return;
			}
			e.preventDefault();
			var isPagination = ajaxLink.classList.contains('page-numbers');
			fetchAndSwap(href, { push: true, scrollTop: isPagination });
			if (isPagination) {
				setDrawerOpen(false);
			}
		}
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			setDrawerOpen(false);
		}
	});

	window.addEventListener('popstate', function () {
		if (getArchiveRoot()) {
			fetchAndSwap(window.location.href, { push: false, scrollTop: false });
		}
	});
})();
