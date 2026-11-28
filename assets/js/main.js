(() => {
	// Mobile navigation.
	const toggle = document.querySelector('.ehc-nav-toggle');
	const nav = document.getElementById('ehc-nav');
	if (toggle && nav) {
		const set = (open) => { toggle.setAttribute('aria-expanded', String(open)); nav.classList.toggle('is-open', open); };
		toggle.addEventListener('click', () => set(toggle.getAttribute('aria-expanded') !== 'true'));
		nav.addEventListener('click', (e) => { if (e.target.closest('a')) set(false); });
		document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && nav.classList.contains('is-open')) { set(false); toggle.focus(); } });
	}

	// Front page: the big hero logo shrinks and flies into the header logo slot while scrolling;
	// the header turns solid (design note: bg + blur, ~200 ms) when the flight ends.
	const header = document.querySelector('.ehc-header--overlay');
	const hero = document.querySelector('.ehc-hero');
	if (header && hero) {
		const big = hero.querySelector('[data-ehc-hero-logo]');
		const slot = header.querySelector('.ehc-logo img');
		const still = !big || !slot || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		let start = null; // Hero logo box in page coordinates (untransformed).
		let target = null; // Header slot box in viewport coordinates (header is fixed).
		let end = 1; // Scroll distance over which the logo travels.
		let ticking = false;

		const measure = () => {
			if (!still) {
				big.style.transform = '';
				const b = big.getBoundingClientRect();
				start = { x: b.left, y: b.top + window.scrollY, w: b.width };
				const s = slot.getBoundingClientRect();
				target = { x: s.left, y: s.top, w: s.width };
			}
			// Desktop: per design note, solid header once the hero is scrolled past. Narrow screens have a tall,
			// stacked hero, so there the flight (and the solid header) end when the logo reaches the header.
			end = Math.max(1, hero.offsetHeight - header.offsetHeight);
			if (!still && window.innerWidth <= 960) end = Math.max(1, Math.min(end, start.y - target.y));
		};

		const render = () => {
			ticking = false;
			const y = window.scrollY;
			const p = Math.min(1, Math.max(0, y / end));
			header.classList.toggle('is-stuck', p >= 1);
			if (still) return;
			const e = p < 0.5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2; // easeInOutQuad
			const scale = 1 + (target.w / start.w - 1) * e;
			const vx = start.x + (target.x - start.x) * e; // Desired viewport position.
			const vy = start.y + (target.y - start.y) * e;
			big.style.transform = `translate(${vx - start.x}px, ${vy - (start.y - y)}px) scale(${scale})`;
			hero.classList.toggle('is-logo-docked', p >= 1);
		};

		const onScroll = () => { if (!ticking) { ticking = true; requestAnimationFrame(render); } };
		const reset = () => { measure(); render(); };
		hero.classList.toggle('ehc-hero--fly', !still);
		reset();
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', reset, { passive: true });
		if (!still && !big.complete) big.addEventListener('load', reset, { once: true });
	}

	// Other pages: the header starts in the colour of the page's first section and switches to the
	// sticky colour as soon as the page scrolls.
	const plain = document.querySelector('.ehc-header:not(.ehc-header--overlay)');
	if (plain) {
		let raf = 0;
		const update = () => { raf = 0; plain.classList.toggle('is-stuck', window.scrollY > 4); };
		window.addEventListener('scroll', () => { if (!raf) raf = requestAnimationFrame(update); }, { passive: true });
		update();
	}

	// "Millega saame aidata?" pills open a popup with matching services (link fallback without JS).
	document.addEventListener('click', (e) => {
		const pill = e.target.closest('[data-ehc-dialog]');
		if (pill && !(e.ctrlKey || e.metaKey || e.shiftKey)) {
			const dialog = document.getElementById(pill.dataset.ehcDialog);
			if (dialog && typeof dialog.showModal === 'function') {
				e.preventDefault();
				dialog.showModal();
				dialog.addEventListener('close', () => pill.focus(), { once: true });
			}
			return;
		}
		const open = e.target.closest('dialog.ehc-help-dialog[open]');
		if (!open) return;
		// Close on the close button, on a backdrop click, or when a booking/service link inside is used.
		if (e.target === open || e.target.closest('[data-ehc-dialog-close], [data-ehc-book], a')) open.close();
	});

	// Article carousel buttons.
	document.querySelectorAll('[data-ehc-carousel]').forEach((root) => {
		const track = root.querySelector('.ehc-carousel__track');
		const btns = root.querySelectorAll('.ehc-carousel__btn');
		const update = () => {
			const max = track.scrollWidth - track.clientWidth - 2;
			btns[0].disabled = track.scrollLeft <= 2;
			btns[1].disabled = track.scrollLeft >= max;
			btns.forEach((b) => { b.hidden = max <= 0; });
		};
		btns.forEach((b) => b.addEventListener('click', () => track.scrollBy({ left: track.clientWidth * Number(b.dataset.dir), behavior: 'smooth' })));
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	});
})();
