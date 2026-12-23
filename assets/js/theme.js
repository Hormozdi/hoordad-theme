(function () {
	'use strict';
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.primary-navigation');
	if (!toggle || !nav) return;

	toggle.addEventListener('click', function () {
		var isOpen = toggle.getAttribute('aria-expanded') === 'true';
		toggle.setAttribute('aria-expanded', String(!isOpen));
		nav.classList.toggle('is-open', !isOpen);
		document.body.classList.toggle('menu-open', !isOpen);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && nav.classList.contains('is-open')) {
			toggle.setAttribute('aria-expanded', 'false');
			nav.classList.remove('is-open');
			document.body.classList.remove('menu-open');
			toggle.focus();
		}
	});
}());
