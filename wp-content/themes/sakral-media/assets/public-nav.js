(function () {
	'use strict';
	const nav = document.querySelector('.sm-public-nav');
	if (!nav) return;
	const toggle = nav.querySelector('.sm-menu-toggle');
	const menu = nav.querySelector('.sm-public-nav-inner');
	const information = nav.querySelector('.sm-nav-information');
	if (!toggle || !menu) return;
	const mobile = window.matchMedia('(max-width: 760px)');

	function setOpen(open) {
		nav.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', String(open));
		if (!open && information) information.open = false;
	}

	toggle.addEventListener('click', function () {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});
	nav.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') return;
		if (information && information.open) {
			information.open = false;
			information.querySelector('summary').focus();
		} else if (mobile.matches && nav.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});
	menu.addEventListener('click', function (event) {
		if (mobile.matches && event.target.closest('a')) setOpen(false);
	});
	mobile.addEventListener('change', function () { setOpen(false); });
	nav.classList.add('sm-menu-ready');
	toggle.hidden = false;
})();
