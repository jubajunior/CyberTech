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

const openEditFromHash = () => {
    if (!window.location.hash.startsWith('#edit-')) {
        return;
    }

    const editSection = document.querySelector(window.location.hash);
    const editDetails = editSection?.querySelector('details');

    if (editDetails) {
        editDetails.open = true;
    }
};

window.addEventListener('hashchange', openEditFromHash);
openEditFromHash();

document.querySelectorAll('[data-dismiss-status]').forEach((button) => {
    button.addEventListener('click', () => button.closest('[data-status-toast]')?.remove());
});

document.querySelectorAll('[data-close-details]').forEach((button) => {
    button.addEventListener('click', () => button.closest('details')?.removeAttribute('open'));
});

document.querySelectorAll('[data-close-edit]').forEach((button) => {
    button.addEventListener('click', () => {
        const details = button.closest('[data-edit-details]');
        const form = details?.querySelector('form');
        form?.reset();
        const state = details?.querySelector('[data-edit-state]');
        if (state) {
            state.textContent = '';
        }
        if (details) {
            details.open = false;
        }
    });
});

document.querySelectorAll('[data-edit-details] form').forEach((form) => {
    const details = form.closest('[data-edit-details]');
    const state = details?.querySelector('[data-edit-state]');
    const snapshot = new FormData(form);

    const isDirty = () => {
        const current = new FormData(form);
        return [...snapshot.keys()].some((key) => {
            const before = snapshot.getAll(key).map(String).sort();
            const after = current.getAll(key).map(String).sort();
            return before.length !== after.length || before.some((value, index) => value !== after[index]);
        });
    };

    form.addEventListener('input', () => {
        if (state) {
            state.textContent = isDirty() ? '• Unsaved changes' : '';
        }
    });
    form.addEventListener('change', () => {
        if (state) {
            state.textContent = isDirty() ? '• Unsaved changes' : '';
        }
    });
});

document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
        form.querySelectorAll('[data-submit-label]').forEach((button) => {
            button.disabled = true;
            button.textContent = 'Saving…';
        });
    });
});

const mobileAdminMenu = document.querySelector('[data-mobile-admin-menu]');

document.querySelectorAll('[data-mobile-menu-link]').forEach((link) => {
    link.addEventListener('click', () => {
        if (mobileAdminMenu) {
            mobileAdminMenu.open = false;
        }
    });
});

document.addEventListener('pointerdown', (event) => {
    if (mobileAdminMenu?.open && !mobileAdminMenu.contains(event.target)) {
        mobileAdminMenu.open = false;
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && mobileAdminMenu?.open) {
        mobileAdminMenu.open = false;
        mobileAdminMenu.querySelector('summary')?.focus();
    }
});

const desktopSidebar = document.querySelector('[data-desktop-sidebar]');
const dashboardContent = document.querySelector('[data-dashboard-content]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarToggleIcon = document.querySelector('[data-sidebar-toggle-icon]');

if (desktopSidebar && dashboardContent && sidebarToggle) {
    const dashboardArea = document.body.dataset.dashboardArea || 'dashboard';
    const sidebarStorageKey = `cybertech-${dashboardArea}-sidebar`;
    let sidebarCollapsed = localStorage.getItem(sidebarStorageKey) === 'collapsed';

    const applySidebarState = () => {
        desktopSidebar.classList.toggle('w-64', !sidebarCollapsed);
        desktopSidebar.classList.toggle('w-20', sidebarCollapsed);
        dashboardContent.classList.toggle('lg:ps-64', !sidebarCollapsed);
        dashboardContent.classList.toggle('lg:ps-20', sidebarCollapsed);
        sidebarToggle.setAttribute('aria-expanded', String(!sidebarCollapsed));
        sidebarToggle.setAttribute('aria-label', sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar');

        document.querySelectorAll('[data-sidebar-expanded]').forEach((element) => {
            element.classList.toggle('hidden', sidebarCollapsed);
        });
        document.querySelectorAll('[data-sidebar-collapsed]').forEach((element) => {
            element.classList.toggle('hidden', !sidebarCollapsed);
            element.classList.toggle('flex', sidebarCollapsed);
        });

        if (sidebarToggleIcon) {
            sidebarToggleIcon.innerHTML = sidebarCollapsed
                ? '<path d="m9 18 6-6-6-6"/>'
                : '<path d="m15 18-6-6 6-6"/>';
        }
    };

    sidebarToggle.addEventListener('click', () => {
        sidebarCollapsed = !sidebarCollapsed;
        localStorage.setItem(sidebarStorageKey, sidebarCollapsed ? 'collapsed' : 'expanded');
        applySidebarState();
    });

    applySidebarState();
}
