/**
 * Flowly Stats Block – icon hover groups
 * Hover 1 or 2 → 1 grows. Hover 3 or 4 → 4 grows. Hover 5 or 6 → 6 grows.
 */
(function () {
	'use strict';

	var leaveTimer;

	function initStats() {
		var container = document.querySelector('.flowly-stats-icons');
		if (!container) return;

		var icons = container.querySelectorAll('.flowly-stats-icon');
		icons.forEach(function (icon) {
			var group = icon.getAttribute('data-group');
			if (!group) return;

			icon.addEventListener('mouseenter', function () {
				clearTimeout(leaveTimer);
				container.setAttribute('data-group-hover', group);
			});
			icon.addEventListener('mouseleave', function () {
				leaveTimer = setTimeout(function () {
					container.removeAttribute('data-group-hover');
				}, 50);
			});
		});

		container.addEventListener('mouseleave', function () {
			clearTimeout(leaveTimer);
			container.removeAttribute('data-group-hover');
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initStats);
	} else {
		initStats();
	}
})();
