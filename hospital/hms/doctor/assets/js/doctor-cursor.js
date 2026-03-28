/**
 * DOCMED Doctor portal — hospital-themed custom cursor (desktop / fine pointer only)
 */
(function () {
	'use strict';

	if (window.matchMedia('(pointer: coarse)').matches) {
		return;
	}

	var dot = document.getElementById('docmed-cursor-dot');
	var ring = document.getElementById('docmed-cursor-ring');
	if (!dot || !ring) {
		return;
	}

	var mx = 0;
	var my = 0;
	var rx = 0;
	var ry = 0;
	var care = false;

	document.body.classList.add('docmed-custom-cursor');

	function setPos(el, x, y) {
		el.style.left = x + 'px';
		el.style.top = y + 'px';
		el.style.transform = 'translate(-50%, -50%)';
	}

	function isInteractiveTarget(t) {
		if (!t || !t.closest) {
			return false;
		}
		return !!t.closest(
			'a, button, input, select, textarea, label, .btn, [role="button"], .sidebar a, .navbar a, .dropdown-menu a, .nav a, [data-toggle], .panel-title'
		);
	}

	document.addEventListener(
		'mousemove',
		function (e) {
			mx = e.clientX;
			my = e.clientY;
			care = isInteractiveTarget(e.target);
			document.body.classList.toggle('docmed-cursor-care', care);
			setPos(dot, mx, my);
		},
		{ passive: true }
	);

	function tick() {
		rx += (mx - rx) * 0.16;
		ry += (my - ry) * 0.16;
		setPos(ring, rx, ry);
		requestAnimationFrame(tick);
	}

	rx = mx;
	ry = my;
	setPos(dot, 0, 0);
	setPos(ring, 0, 0);
	requestAnimationFrame(tick);
})();
