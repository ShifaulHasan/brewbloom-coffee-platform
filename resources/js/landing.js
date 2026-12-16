const prefersReduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initHeroPour(gsap) {
    const scene = document.querySelector('#pour-scene');
    if (!scene) return;

    const kettle = scene.querySelector('#kettle');
    const stream = scene.querySelector('#stream');
    const liquid = scene.querySelector('#liquid');
    const steam = scene.querySelector('#steam');
    const hint = document.querySelector('#scroll-hint');

    gsap.set(kettle, { rotation: 0, svgOrigin: '160 120' });
    gsap.set(stream, { scaleY: 0, svgOrigin: '280 143' });
    gsap.set(liquid, { scaleY: 0, svgOrigin: '280 424' });
    gsap.set(steam, { opacity: 0 });

    // Motion kom korte bola thakle shesh obostha-i dekhabe
    if (prefersReduced()) {
        gsap.set(kettle, { rotation: 8 });
        gsap.set(stream, { opacity: 0 });
        gsap.set(liquid, { scaleY: 0.85 });
        gsap.set(steam, { opacity: 1 });
        return;
    }

    const addSteps = (tl) => {
        if (hint) tl.to(hint, { opacity: 0, duration: 0.3, ease: 'power3.out' }, 0);
        tl.to(kettle, { rotation: 25, duration: 1.2, ease: 'power3.out' }, 0)
            .to(stream, { scaleY: 1, duration: 0.6, ease: 'power2.out' }, 0.9)
            .to(liquid, { scaleY: 0.85, duration: 3, ease: 'power2.out' }, 1.3)
            .to(steam, { opacity: 1, duration: 0.8, ease: 'power3.out' }, 2.4)
            .to(stream, { opacity: 0, duration: 0.5, ease: 'power3.out' }, 4.3)
            .to(kettle, { rotation: 0, duration: 0.9, ease: 'power3.out' }, 4.3);
    };

    const mm = gsap.matchMedia();

    // Boro screen: hero pin hoye thake, scroll koreh ketli tilt hoy
    mm.add('(min-width: 768px)', () => {
        const tl = gsap.timeline({
            scrollTrigger: { trigger: '#hero', start: 'top top', end: '+=1600', pin: true, scrub: 0.8 },
        });
        addSteps(tl);
    });

    // Mobile: pin nei, scene ta nijer scroll range-e chole
    mm.add('(max-width: 767px)', () => {
        const tl = gsap.timeline({
            scrollTrigger: { trigger: scene, start: 'top 75%', end: 'bottom 25%', scrub: 0.8 },
        });
        addSteps(tl);
    });
}

export function initTagline() {
    const el = document.querySelector('#tagline-text');
    if (!el) return;

    const words = [...el.querySelectorAll('[data-word]')];

    if (prefersReduced() || !('IntersectionObserver' in window)) {
        words.forEach((w) => w.classList.add('is-lit'));
        return;
    }

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.bottom < 0) {
                    entry.target.classList.add('is-lit');
                    io.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -40% 0px', threshold: 0 },
    );

    words.forEach((word, index) => {
        word.style.transitionDelay = `${(index % 6) * 60}ms`;
        io.observe(word);
    });
}

export function initReveals() {
    const items = [...document.querySelectorAll('[data-reveal]')];
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach((item) => item.classList.add('is-revealed'));
        return;
    }

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    io.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.05 },
    );

    items.forEach((item) => io.observe(item));
}

export function initScrollSpy() {
    const links = [...document.querySelectorAll('[data-nav-link]')];
    const sections = links
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    if (!sections.length || !('IntersectionObserver' in window)) return;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((link) => {
                    const active = link.getAttribute('href') === `#${entry.target.id}`;
                    link.toggleAttribute('data-active', active);
                    if (active) link.setAttribute('aria-current', 'location');
                    else link.removeAttribute('aria-current');
                });
            });
        },
        { rootMargin: '-45% 0px -50% 0px' },
    );

    sections.forEach((section) => io.observe(section));
}

export function initProgress(gsap) {
    const bar = document.querySelector('#scroll-progress');
    if (!bar) return;

    gsap.set(bar, { scaleX: 0, transformOrigin: '0 50%' });
    gsap.to(bar, {
        scaleX: 1,
        ease: 'none',
        scrollTrigger: { start: 0, end: 'max', scrub: 0.3 },
    });
}

export function initParallax(gsap) {
    const hero = document.querySelector('#hero');
    const wrap = document.querySelector('#pour-wrap');
    const beans = document.querySelector('#beans');

    if (!hero || !wrap || !beans) return;
    if (prefersReduced() || !window.matchMedia('(pointer: fine)').matches) return;

    const opts = { duration: 0.8, ease: 'power3.out' };
    const wx = gsap.quickTo(wrap, 'x', opts);
    const wy = gsap.quickTo(wrap, 'y', opts);
    const bx = gsap.quickTo(beans, 'x', opts);
    const by = gsap.quickTo(beans, 'y', opts);

    hero.addEventListener('pointermove', (event) => {
        const rect = hero.getBoundingClientRect();
        const nx = (event.clientX - rect.left) / rect.width - 0.5;
        const ny = (event.clientY - rect.top) / rect.height - 0.5;
        wx(nx * -16);
        wy(ny * -16);
        bx(nx * 36);
        by(ny * 36);
    });

    hero.addEventListener('pointerleave', () => {
        wx(0);
        wy(0);
        bx(0);
        by(0);
    });
}

export function initCounters() {
    const els = [...document.querySelectorAll('[data-count]')];
    if (!els.length) return;
    if (prefersReduced() || !('IntersectionObserver' in window)) return;

    const format = (el, value) => {
        const decimals = Number(el.dataset.decimals || 0);
        el.textContent = value.toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    };

    const run = (el) => {
        const target = Number(el.dataset.count);
        const start = performance.now();
        const duration = 1600;

        const step = (now) => {
            const t = Math.min(1, (now - start) / duration);
            format(el, target * (1 - Math.pow(1 - t, 4)));
            if (t < 1) requestAnimationFrame(step);
        };

        requestAnimationFrame(step);
    };

    els.forEach((el) => format(el, 0));

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                io.unobserve(entry.target);
                run(entry.target);
            });
        },
        { threshold: 0.4 },
    );

    els.forEach((el) => io.observe(el));
}