(() => {
	const blocks = document.querySelectorAll('.flowly-bottom-cta.has-enter-anim');
	if (!blocks.length) return;

	const supportsIO = 'IntersectionObserver' in window;
	if (!supportsIO) {
		window.requestAnimationFrame(() => {
			window.requestAnimationFrame(() => {
				blocks.forEach((block) => block.classList.add('is-in-view'));
			});
		});
		return;
	}

	const observer = new IntersectionObserver(
		(entries, obs) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				window.requestAnimationFrame(() => {
					window.requestAnimationFrame(() => {
						entry.target.classList.add('is-in-view');
					});
				});
				obs.unobserve(entry.target);
			});
		},
		{ threshold: 0.25 }
	);

	blocks.forEach((block) => observer.observe(block));
})();
