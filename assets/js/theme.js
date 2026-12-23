(function () {
	'use strict';

	function initNavigation() {
		var toggle = document.querySelector('.menu-toggle');
		var nav = document.querySelector('.primary-navigation');

		if (!toggle || !nav || toggle.dataset.hoordadReady === '1') {
			return;
		}

		toggle.dataset.hoordadReady = '1';

		function closeMenu() {
			toggle.setAttribute('aria-expanded', 'false');
			nav.classList.remove('is-open');
			document.body.classList.remove('menu-open');
		}

		function openMenu() {
			toggle.setAttribute('aria-expanded', 'true');
			nav.classList.add('is-open');
			document.body.classList.add('menu-open');
		}

		toggle.addEventListener('click', function () {
			if (toggle.getAttribute('aria-expanded') === 'true') {
				closeMenu();
			} else {
				openMenu();
			}
		});

		nav.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				closeMenu();
			}
		});

		document.addEventListener('click', function (event) {
			if (
				nav.classList.contains('is-open') &&
				!nav.contains(event.target) &&
				!toggle.contains(event.target)
			) {
				closeMenu();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				closeMenu();
				toggle.focus();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 980) {
				closeMenu();
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initNavigation);
	} else {
		initNavigation();
	}
}());
