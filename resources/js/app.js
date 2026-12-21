const reveals = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.16,
    });

    reveals.forEach((element) => revealObserver.observe(element));
} else {
    reveals.forEach((element) => element.classList.add('is-visible'));
}

const heroOrbit = document.querySelector('[data-hero-orbit]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

if (heroOrbit && !reduceMotion.matches) {
    heroOrbit.addEventListener('pointermove', (event) => {
        const bounds = heroOrbit.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width - 0.5;
        const y = (event.clientY - bounds.top) / bounds.height - 0.5;

        heroOrbit.style.setProperty('--pointer-x', `${x * 5}px`);
        heroOrbit.style.setProperty('--pointer-y', `${y * 5}px`);
    });

    heroOrbit.addEventListener('pointerleave', () => {
        heroOrbit.style.removeProperty('--pointer-x');
        heroOrbit.style.removeProperty('--pointer-y');
    });
}

const scrollProgress = document.querySelector('[data-scroll-progress]');

const updateScrollProgress = () => {
    if (!scrollProgress) {
        return;
    }

    const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;
    scrollProgress.style.transform = `scaleX(${Math.min(1, Math.max(0, progress))})`;
};

updateScrollProgress();
window.addEventListener('scroll', updateScrollProgress, { passive: true });
window.addEventListener('resize', updateScrollProgress);

const navLinks = document.querySelectorAll('[data-nav-link]');
const observedSections = ['categories', 'featured', 'offers', 'footer']
    .map((id) => document.getElementById(id))
    .filter(Boolean);

if ('IntersectionObserver' in window && navLinks.length) {
    const navObserver = new IntersectionObserver((entries) => {
        const visibleEntry = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

        if (!visibleEntry) {
            return;
        }

        navLinks.forEach((link) => {
            if (!link.hash) {
                return;
            }

            const isActive = link.hash === `#${visibleEntry.target.id}`;
            link.classList.toggle('active', isActive);
            link.classList.toggle('text-violet-700', isActive);
        });
    }, {
        rootMargin: '-20% 0px -65% 0px',
        threshold: [0.01, 0.15, 0.5],
    });

    observedSections.forEach((section) => navObserver.observe(section));
}
