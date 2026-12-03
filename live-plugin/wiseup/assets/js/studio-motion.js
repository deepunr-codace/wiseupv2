/* WiseUp Studio page motion (landing/wiseup-studio.php): the homepage feel on the Studio page's own sections.
   Lenis smooth scroll, masked line reveals on headings, a staggered hero intro, count-up stats, cards rising in
   batches, slow image zoom on the service panels and bento cards, magnetic buttons. Content is only hidden while
   html.wu-motion is set (head script); reduced motion = no engine, everything visible. */
(function () {
	var d = document.documentElement;
	if (!window.gsap || !window.ScrollTrigger || matchMedia('(prefers-reduced-motion: reduce)').matches) { d.classList.remove('wu-motion'); return; }
	var g = window.gsap, ST = window.ScrollTrigger, Split = window.SplitText;
	g.registerPlugin(ST); if (Split) g.registerPlugin(Split);
	window.__wuEvMotion = true;
	var root = document.getElementById('wiseup-studio'); if (!root) return;
	var $ = function (s, c) { return [].slice.call((c || root).querySelectorAll(s)); };
	var EO = 'expo.out';

	// smooth scroll (homepage settings), paused while the lead popup is open
	if (window.Lenis) {
		var lenis = new window.Lenis({ lerp: 0.1, smoothWheel: true });
		lenis.on('scroll', ST.update);
		g.ticker.add(function (t) { lenis.raf(t * 1000); }); g.ticker.lagSmoothing(0);
		var dlg = document.querySelector('.lead dialog, dialog.lead, [data-lead-modal]');
		if (dlg) new MutationObserver(function () { dlg.open ? lenis.stop() : lenis.start(); }).observe(dlg, { attributes: true, attributeFilter: ['open'] });
		document.addEventListener('click', function (e) { var a = e.target.closest('a[href^="#"]'); if (!a || a.hasAttribute('data-lead-open')) return; var t = document.querySelector(a.getAttribute('href')); if (t) { e.preventDefault(); lenis.scrollTo(t, { offset: -90 }); } });
	}

	var lines = function (el) {
		if (!Split) return [el];
		var s = new Split(el, { type: 'lines', linesClass: 'stm-line', mask: 'lines' });
		return s.lines;
	};

	// hero intro: the big word rises letter by letter, then tagline and button
	var hero = root.querySelector('.st-hero');
	if (hero) {
		var tl = g.timeline({ delay: 0.15 });
		var h1 = hero.querySelector('.watermark-studio');
		if (h1) {
			g.set(h1, { visibility: 'visible' });
			tl.fromTo(h1, { clipPath: 'inset(100% 0% 0% 0%)', yPercent: 18 }, { clipPath: 'inset(0% 0% 0% 0%)', yPercent: 0, duration: 1.4, ease: EO, clearProps: 'clipPath' });
		}
		tl.from(hero.querySelectorAll('.tagline, .st-book'), { y: 36, opacity: 0, duration: 1, ease: EO, stagger: 0.12 }, '-=0.8');
		// the hero drifts away as the page scrolls on
		g.to(hero.querySelector('.inner'), { yPercent: -18, opacity: 0.2, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
	}

	// stats: rise in a stagger, numbers count up
	var stats = $('.st-stats .stat');
	if (stats.length) {
		g.from(stats, { y: 50, opacity: 0, duration: 1, ease: EO, stagger: 0.08, scrollTrigger: { trigger: stats[0], start: 'top 88%', once: true } });
		stats.forEach(function (s) {
			var b = s.querySelector('b'); if (!b) return;
			var m = b.textContent.match(/^(\d+(?:\.\d+)?)(.*)$/); if (!m) return;
			var o = { v: 0 }, to = +m[1], suf = m[2];
			g.to(o, { v: to, duration: 1.6, ease: 'power3.out', scrollTrigger: { trigger: s, start: 'top 90%', once: true }, onUpdate: function () { b.textContent = Math.round(o.v) + suf; } });
		});
	}

	// "What we shoot" card: scales up into place, heading lines rise
	var sc = root.querySelector('.shoot-card');
	if (sc) {
		g.from(sc, { scale: 0.92, y: 60, opacity: 0, duration: 1.3, ease: EO, scrollTrigger: { trigger: sc, start: 'top 85%', once: true } });
	}
	$('.shoot-card h2, .need h2').forEach(function (h) {
		var ls = lines(h);
		g.from(ls, { yPercent: 110, duration: 1.1, ease: EO, stagger: 0.08, scrollTrigger: { trigger: h, start: 'top 85%', once: true } });
	});
	$('.shoot-card .st-eyebrow, .shoot-card p, .need-row > *').forEach(function (el) {
		g.from(el, { y: 32, opacity: 0, duration: 1, ease: EO, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
	});

	// service panels: the image settles from a slight zoom while the panel scrolls, captions rise
	$('.srow').forEach(function (r) {
		var img = r.querySelector('.mimg');
		if (img) g.fromTo(img, { scale: 1.18 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: r, start: 'top bottom', end: 'top top', scrub: true } });
		var cap = r.querySelectorAll('.cap h3, .cap p, .arr');
		g.from(cap, { y: 40, opacity: 0, duration: 1, ease: EO, stagger: 0.1, scrollTrigger: { trigger: r, start: 'top 70%', once: true } });
	});

	// bento: cards rise in batches, their backgrounds drift slowly
	var cards = $('.bcard');
	if (cards.length) {
		ST.batch(cards, { start: 'top 88%', once: true, onEnter: function (b) {
			// the card itself only fades (its CSS hover owns transform); the text inside rises
			g.from(b, { opacity: 0, duration: 1, ease: 'power2.out', stagger: 0.1 });
			g.from(b.map(function (c) { return c.querySelector('.bc'); }), { y: 40, opacity: 0, duration: 1.1, ease: EO, stagger: 0.1, delay: 0.15 });
		} });
		cards.forEach(function (c) { g.fromTo(c, { backgroundPosition: '50% 40%' }, { backgroundPosition: '50% 60%', ease: 'none', scrollTrigger: { trigger: c, start: 'top bottom', end: 'bottom top', scrub: true } }); });
	}

	// magnetic buttons: off (owner 2026-12-03)
	if (false && matchMedia('(hover: hover) and (pointer: fine)').matches) {
		$('.b').forEach(function (b) {
			var x = g.quickTo(b, 'x', { duration: 0.5, ease: 'power3' }), y = g.quickTo(b, 'y', { duration: 0.5, ease: 'power3' });
			b.addEventListener('pointermove', function (e) { var r = b.getBoundingClientRect(); x((e.clientX - r.left - r.width / 2) * 0.25); y((e.clientY - r.top - r.height / 2) * 0.35); });
			b.addEventListener('pointerleave', function () { x(0); y(0); });
		});
	}

	d.classList.add('wu-motion-ready');
	if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
})();
