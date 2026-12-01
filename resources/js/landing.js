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
