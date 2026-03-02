/**
 * Flowly Showcase Block – two groups
 * Group 1: hover 1 or 2 → 1 grows. Group 2: hover 3 or 4 → 4 grows.
 */
(function () {
	'use strict';

	function initShowcase() {
		var groups = document.querySelectorAll('.flowly-showcase-group');
		groups.forEach(function (group) {
			group.addEventListener('mouseenter', function () {
				group.classList.add('is-hovered');
			});
			group.addEventListener('mouseleave', function () {
				group.classList.remove('is-hovered');
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initShowcase);
	} else {
		initShowcase();
	}
})();
