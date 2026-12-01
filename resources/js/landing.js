const sections = document.querySelectorAll('[data-landing-reveal]');

if (sections.length && 'IntersectionObserver' in window && window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const observer = new IntersectionObserver((entries) => {
        for (const { target, isIntersecting } of entries) {
            if (isIntersecting) {
                target.classList.add('is-revealed');
                observer.unobserve(target);
            }
        }
    }, { threshold: 0.08 });

    for (const section of sections) {
        observer.observe(section);
    }
}

const testimonials = document.querySelector('[data-testimonials]');

if (testimonials) {
    const viewport = testimonials.querySelector('[data-testimonials-viewport]');
    const controls = testimonials.querySelector('[data-testimonials-controls]');
    const pause = testimonials.querySelector('[data-testimonials-pause]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let autoplay = ! reducedMotion.matches;
    let visible = ! ('IntersectionObserver' in window);
    let frame;
    let previousTime;
    let position = 0;
    const track = viewport.firstElementChild;
    const originalCards = [...track.children];
    let firstClone;

    function appendCloneGroup() {
        const clones = originalCards.map((card) => {
            const clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            clone.dataset.testimonialsClone = '';
            return clone;
        });
        track.append(...clones);
        firstClone ??= clones[0];
    }

    function getCycleWidth() {
        return firstClone.getBoundingClientRect().left - originalCards[0].getBoundingClientRect().left;
    }

    function ensureLoopBuffer() {
        while (track.scrollWidth - viewport.clientWidth <= getCycleWidth()) {
            appendCloneGroup();
        }
    }

    appendCloneGroup();
    ensureLoopBuffer();

    function advance(time) {
        const elapsed = Math.min(time - (previousTime ?? time), 50);
        const cycleWidth = getCycleWidth();
        position = cycleWidth > 0 ? (position + elapsed * 0.055) % cycleWidth : 0;
        viewport.scrollLeft = position;
        previousTime = time;
        frame = requestAnimationFrame(advance);
    }

    function syncPlayback() {
        pause.textContent = autoplay ? 'Mettre en pause' : 'Reprendre le défilement';
        cancelAnimationFrame(frame);

        if (autoplay && visible && ! viewport.matches(':hover, :focus-within')) {
            position = viewport.scrollLeft;
            previousTime = undefined;
            frame = requestAnimationFrame(advance);
        }
    }

    function stopAutoplay() {
        autoplay = false;
        syncPlayback();
    }

    function step(sign) {
        stopAutoplay();
        const width = track.firstElementChild.getBoundingClientRect().width;
        const gap = Number.parseFloat(getComputedStyle(track).columnGap);
        viewport.scrollBy({ left: sign * (width + gap), behavior: reducedMotion.matches ? 'instant' : 'smooth' });
    }

    controls.hidden = false;
    controls.classList.add('flex');
    pause.addEventListener('click', () => {
        autoplay = ! autoplay;
        syncPlayback();
    });
    testimonials.querySelector('[data-testimonials-prev]').addEventListener('click', () => step(-1));
    testimonials.querySelector('[data-testimonials-next]').addEventListener('click', () => step(1));

    viewport.addEventListener('mouseenter', syncPlayback);
    viewport.addEventListener('mouseleave', syncPlayback);
    viewport.addEventListener('focusin', syncPlayback);
    viewport.addEventListener('focusout', () => requestAnimationFrame(syncPlayback));
    viewport.addEventListener('pointerdown', stopAutoplay);
    viewport.addEventListener('wheel', (event) => {
        if (event.deltaX || event.shiftKey) stopAutoplay();
    }, { passive: true });
    window.addEventListener('resize', ensureLoopBuffer);

    reducedMotion.addEventListener('change', (event) => {
        autoplay = ! event.matches;
        syncPlayback();
    });

    if ('IntersectionObserver' in window) {
        const testimonialsObserver = new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            syncPlayback();
        });
        testimonialsObserver.observe(viewport);
    }

    syncPlayback();
}
