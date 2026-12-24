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

const setupCheckoutDynamic = () => {
    const checkoutForm = document.querySelector('[data-checkout-location]');
    const locationOptionsElement = document.querySelector('[data-location-options]');

    if (!checkoutForm || !locationOptionsElement) {
        return;
    }

    const locationOptions = JSON.parse(locationOptionsElement.textContent);
    const locale = document.documentElement.lang;
    const labelKey = locale === 'bn' ? 'label_bn' : 'label';
    const divisionSelect = checkoutForm.querySelector('[data-location-division]');
    const districtSelect = checkoutForm.querySelector('[data-location-district]');
    const upazilaSelect = checkoutForm.querySelector('[data-location-area-name]');
    const placeOrderButton = checkoutForm.querySelector('[data-place-order]');
    const progressStatus = document.querySelector('[data-checkout-status]');
    const progressSteps = document.querySelectorAll('[data-checkout-step]');
    const contactSection = checkoutForm.querySelector('[data-checkout-section="contact"]');
    const addressSection = checkoutForm.querySelector('[data-checkout-section="address"]');
    const addressPreview = checkoutForm.querySelector('[data-address-preview]');
    const addressPreviewEmpty = checkoutForm.querySelector('[data-address-preview-empty]');

    const selectedOptionText = (select) => select.options[select.selectedIndex]?.textContent.trim() ?? '';

    const resetDistrict = () => {
        districtSelect.replaceChildren(new Option(districtSelect.dataset.placeholder, '', true, true));
        districtSelect.disabled = true;
        upazilaSelect.replaceChildren(new Option(upazilaSelect.dataset.placeholder, '', true, true));
        upazilaSelect.disabled = true;
    };

    const populateDistricts = (divisionKey) => {
        const division = locationOptions[divisionKey];
        districtSelect.replaceChildren(new Option(districtSelect.dataset.placeholder, '', true, true));

        if (!division) {
            districtSelect.disabled = true;
            return;
        }

        Object.entries(division.districts).forEach(([districtKey, district]) => {
            districtSelect.add(new Option(district[labelKey], districtKey));
        });
        districtSelect.disabled = false;
    };

    const populateUpazilas = (divisionKey, districtKey) => {
        const district = locationOptions[divisionKey]?.districts?.[districtKey];
        upazilaSelect.replaceChildren(new Option(upazilaSelect.dataset.placeholder, '', true, true));

        if (!district) {
            upazilaSelect.disabled = true;
            return;
        }

        district.upazilas.forEach((upazila) => {
            upazilaSelect.add(new Option(upazila, upazila));
        });
        upazilaSelect.disabled = false;
    };

    const fieldIsValid = (field) => {
        if (!field || field.disabled) {
            return false;
        }

        return field.value.trim() !== '' && field.checkValidity();
    };

    const updateCheckoutState = () => {
        const contactFields = [
            checkoutForm.elements.customer_name,
            checkoutForm.elements.customer_phone,
        ];
        const addressFields = [
            divisionSelect,
            districtSelect,
            upazilaSelect,
            checkoutForm.elements.house_street,
        ];
        const contactComplete = contactFields.every(fieldIsValid);
        const addressComplete = addressFields.every(fieldIsValid);
        const paymentComplete = Boolean(checkoutForm.elements.payment_method?.value);
        const ready = checkoutForm.checkValidity();

        contactSection?.classList.toggle('border-violet-300', contactComplete);
        addressSection?.classList.toggle('border-violet-300', addressComplete);
        contactSection?.classList.toggle('ring-2', contactComplete);
        contactSection?.classList.toggle('ring-violet-100', contactComplete);
        addressSection?.classList.toggle('ring-2', addressComplete);
        addressSection?.classList.toggle('ring-violet-100', addressComplete);

        progressSteps.forEach((step) => {
            const stepNumber = Number(step.dataset.checkoutStep);
            const complete = stepNumber === 1
                ? contactComplete
                : stepNumber === 2
                    ? addressComplete
                    : paymentComplete;
            step.classList.toggle('bg-violet-700', complete);
            step.classList.toggle('text-white', complete);
            step.classList.toggle('bg-slate-200', !complete);
            step.classList.toggle('text-slate-500', !complete);
        });

        if (placeOrderButton) {
            placeOrderButton.disabled = !ready;
            placeOrderButton.classList.toggle('opacity-50', !ready);
            placeOrderButton.classList.toggle('cursor-not-allowed', !ready);
        }

        if (progressStatus) {
            progressStatus.textContent = ready
                ? progressStatus.dataset.readyText
                : progressStatus.dataset.pendingText;
        }

        const addressParts = [
            checkoutForm.elements.house_street.value.trim(),
            selectedOptionText(upazilaSelect),
            selectedOptionText(districtSelect),
            selectedOptionText(divisionSelect),
        ].filter(Boolean);

        if (addressPreview && addressPreviewEmpty) {
            addressPreview.textContent = addressParts.join(', ');
            addressPreview.classList.toggle('hidden', addressParts.length === 0);
            addressPreviewEmpty.classList.toggle('hidden', addressParts.length > 0);
        }
    };

    divisionSelect.addEventListener('change', () => {
        resetDistrict();
        populateDistricts(divisionSelect.value);
        updateCheckoutState();
    });

    districtSelect.addEventListener('change', () => {
        populateUpazilas(divisionSelect.value, districtSelect.value);
        updateCheckoutState();
    });
    checkoutForm.addEventListener('input', updateCheckoutState);
    checkoutForm.addEventListener('change', updateCheckoutState);

    if (divisionSelect.value) {
        populateDistricts(divisionSelect.value);
        const selectedDistrict = districtSelect.dataset.selected;
        if (selectedDistrict) {
            districtSelect.value = selectedDistrict;
            populateUpazilas(divisionSelect.value, selectedDistrict);
            const selectedUpazila = upazilaSelect.dataset.selected;
            if (selectedUpazila) {
                upazilaSelect.value = selectedUpazila;
            }
        }
    }
    updateCheckoutState();
};

setupCheckoutDynamic();

const setupCouponActions = () => {
    const applyForm = document.querySelector('[data-coupon-form]');
    const removeForm = document.querySelector('[data-coupon-remove-form]');
    const codeInput = document.querySelector('[data-coupon-code]');
    const applyButton = document.querySelector('[data-coupon-apply]');
    const removeButton = document.querySelector('[data-coupon-remove]');
    const errorElement = document.querySelector('[data-coupon-error]');
    const statusElement = document.querySelector('[data-coupon-status]');
    const discountRow = document.querySelector('[data-coupon-discount-row]');
    const discountElement = document.querySelector('[data-coupon-discount]');
    const totalElement = document.querySelector('[data-coupon-total]');

    if (!applyForm || !removeForm || !codeInput || !applyButton || !removeButton) {
        return;
    }

    const setMessage = (element, message) => {
        element.textContent = message;
        element.hidden = !message;
    };

    const updateSummary = (data) => {
        const discount = Number(data.discount ?? 0);
        const total = Number(data.total ?? 0);
        discountRow.hidden = discount <= 0;
        discountElement.textContent = `-৳${discount.toFixed(2)}`;
        totalElement.textContent = `৳${total.toFixed(2)}`;
    };

    const requestCoupon = async (form, data) => {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: data,
            credentials: 'same-origin',
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || result.errors?.code?.[0] || 'Coupon request failed.');
        }

        return result;
    };

    applyForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        setMessage(errorElement, '');
        setMessage(statusElement, '');
        applyButton.disabled = true;

        const formData = new FormData(applyForm);
        formData.set('code', codeInput.value);

        try {
            const result = await requestCoupon(applyForm, formData);
            updateSummary(result);
            removeButton.hidden = false;
            removeButton.textContent = removeButton.dataset.removeLabel.replace('__CODE__', result.code);
            setMessage(statusElement, applyButton.dataset.appliedText);
        } catch (error) {
            setMessage(errorElement, error.message);
        } finally {
            applyButton.disabled = false;
        }
    });

    removeForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        setMessage(errorElement, '');
        setMessage(statusElement, '');

        const formData = new FormData(removeForm);

        try {
            const result = await requestCoupon(removeForm, formData);
            updateSummary(result);
            codeInput.value = '';
            removeButton.hidden = true;
            setMessage(statusElement, removeButton.dataset.removedText);
        } catch (error) {
            setMessage(errorElement, error.message);
        }
    });
};

setupCouponActions();

const setupCollaborationShowcases = () => {
    document.querySelectorAll('[data-collaboration-showcase]').forEach((showcase) => {
        const marquee = showcase.querySelector('[data-partner-marquee]');
        const marqueeTrack = showcase.querySelector('[data-partner-marquee-track]');
        const cards = showcase.querySelectorAll('[data-partner-card]');

        const selectPartner = (card) => {
            cards.forEach((item) => {
                item.dataset.active = String(item.dataset.partnerName === card.dataset.partnerName);
            });
        };

        cards.forEach((card) => {
            card.addEventListener('click', () => selectPartner(card));
        });

        showcase.addEventListener('pointermove', (event) => {
            const bounds = showcase.getBoundingClientRect();
            const x = (event.clientX - bounds.left) / bounds.width - 0.5;
            const y = (event.clientY - bounds.top) / bounds.height - 0.5;
            showcase.dataset.pointerActive = 'true';
            showcase.style.setProperty('--collaboration-rotate-x', `${y * -2.4}deg`);
            showcase.style.setProperty('--collaboration-rotate-y', `${x * 2.4}deg`);
            marqueeTrack.style.setProperty('--marquee-duration', `${28 - Math.abs(x) * 8}s`);
        });

        showcase.addEventListener('pointerleave', () => {
            showcase.dataset.pointerActive = 'false';
            showcase.style.removeProperty('--collaboration-rotate-x');
            showcase.style.removeProperty('--collaboration-rotate-y');
            marqueeTrack.style.removeProperty('--marquee-duration');
        });

        marquee?.addEventListener('pointerenter', () => {
            marqueeTrack.style.animationPlayState = 'paused';
        });
        marquee?.addEventListener('pointerleave', () => {
            marqueeTrack.style.animationPlayState = 'running';
        });

        const firstCard = cards[0];
        if (firstCard) {
            selectPartner(firstCard);
        }
    });
};

setupCollaborationShowcases();

const setupTestimonialShowcases = () => {
    document.querySelectorAll('[data-testimonial-showcase]').forEach((showcase) => {
        const options = [...showcase.querySelectorAll('[data-testimonial-option]')];
        const quote = showcase.querySelector('[data-testimonial-quote]');
        const name = showcase.querySelector('[data-testimonial-name]');
        const title = showcase.querySelector('[data-testimonial-title]');
        const image = showcase.querySelector('[data-testimonial-image]');
        const progress = showcase.querySelector('[data-testimonial-progress]');
        let activeIndex = 0;
        let timerId;
        let startedAt = 0;

        const selectTestimonial = (index) => {
            const option = options[index];
            if (!option) {
                return;
            }

            activeIndex = index;
            quote.textContent = option.dataset.quote;
            name.textContent = option.dataset.name;
            title.textContent = `${option.dataset.title} · ${option.dataset.organization}`;
            image.src = option.dataset.image;
            image.alt = option.dataset.name;

            options.forEach((item, itemIndex) => {
                item.dataset.active = String(itemIndex === index);
            });
        };

        const restartTimer = () => {
            window.clearInterval(timerId);
            startedAt = Date.now();
            progress.style.width = '0%';
            timerId = window.setInterval(() => {
                const elapsed = Date.now() - startedAt;
                progress.style.width = `${Math.min(100, (elapsed / 5000) * 100)}%`;
                if (elapsed >= 5000) {
                    selectTestimonial((activeIndex + 1) % options.length);
                    restartTimer();
                }
            }, 100);
        };

        options.forEach((option, index) => {
            option.addEventListener('click', () => {
                selectTestimonial(index);
                restartTimer();
            });
        });
        showcase.addEventListener('pointerenter', () => {
            window.clearInterval(timerId);
        });
        showcase.addEventListener('pointerleave', restartTimer);

        selectTestimonial(0);
        restartTimer();
    });
};

setupTestimonialShowcases();

const setupFaqSearch = () => {
    const searchInput = document.querySelector('[data-faq-search]');
    const faqItems = [...document.querySelectorAll('[data-faq-item]')];
    const countElement = document.querySelector('[data-faq-count]');
    const emptyElement = document.querySelector('[data-faq-empty]');

    if (!searchInput || faqItems.length === 0) {
        return;
    }

    searchInput.addEventListener('input', () => {
        const searchTerm = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        faqItems.forEach((item) => {
            const searchableText = `${item.dataset.faqQuestion} ${item.dataset.faqAnswer}`;
            const visible = searchTerm === '' || searchableText.includes(searchTerm);
            item.hidden = !visible;
            visibleCount += visible ? 1 : 0;
        });

        countElement.textContent = String(visibleCount);
        emptyElement.hidden = visibleCount > 0;
    });
};

setupFaqSearch();

const setupProductSearchSuggestions = () => {
    document.querySelectorAll('[data-product-search]').forEach((form) => {
        const input = form.querySelector('[data-search-input]');
        const suggestions = form.querySelector('[data-search-suggestions]');
        const url = form.dataset.suggestionsUrl;
        let debounceTimer;
        let controller;

        if (!input || !suggestions || !url) {
            return;
        }

        const hideSuggestions = () => {
            suggestions.hidden = true;
            suggestions.classList.add('hidden');
            input.setAttribute('aria-expanded', 'false');
        };

        const showMessage = (message) => {
            suggestions.replaceChildren();
            const item = document.createElement('p');
            item.className = 'px-3 py-4 text-center text-xs font-semibold text-slate-400';
            item.textContent = message;
            suggestions.append(item);
            suggestions.hidden = false;
            suggestions.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
        };

        const renderSuggestions = (items) => {
            suggestions.replaceChildren();

            if (items.length === 0) {
                showMessage(form.dataset.noResultsText);
                return;
            }

            items.forEach((item) => {
                const link = document.createElement('a');
                link.href = item.url;
                link.className = 'flex items-center gap-3 rounded-xl px-3 py-3 transition hover:bg-violet-50';
                link.setAttribute('role', 'option');

                if (item.image_url) {
                    const image = document.createElement('img');
                    image.src = item.image_url;
                    image.alt = '';
                    image.className = 'size-11 shrink-0 rounded-xl object-cover';
                    link.append(image);
                } else {
                    const placeholder = document.createElement('span');
                    placeholder.className = 'grid size-11 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700';
                    placeholder.textContent = item.name.charAt(0);
                    link.append(placeholder);
                }

                const content = document.createElement('span');
                content.className = 'min-w-0 flex-1';
                const name = document.createElement('span');
                name.className = 'block truncate text-sm font-black text-slate-900';
                name.textContent = item.name;
                const category = document.createElement('span');
                category.className = 'mt-1 block text-[10px] font-semibold text-slate-400';
                category.textContent = item.category || 'Products';
                content.append(name, category);

                const price = document.createElement('strong');
                price.className = 'shrink-0 text-xs text-slate-950';
                price.textContent = item.price;
                link.append(content, price);
                suggestions.append(link);
            });

            suggestions.hidden = false;
            suggestions.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
        };

        const fetchSuggestions = async () => {
            const query = input.value.trim();
            if (query.length < 2) {
                hideSuggestions();
                return;
            }

            controller?.abort();
            controller = new AbortController();
            showMessage(form.dataset.searchingText);

            try {
                const response = await fetch(`${url}?q=${encodeURIComponent(query)}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!response.ok) {
                    throw new Error('Search request failed.');
                }
                const data = await response.json();
                renderSuggestions(data.items ?? []);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    showMessage(form.dataset.errorText);
                }
            }
        };

        input.addEventListener('input', () => {
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(fetchSuggestions, 250);
        });
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                hideSuggestions();
            }
        });
        form.addEventListener('submit', hideSuggestions);
    });

    document.addEventListener('pointerdown', (event) => {
        document.querySelectorAll('[data-product-search]').forEach((form) => {
            if (!form.contains(event.target)) {
                form.querySelector('[data-search-suggestions]')?.classList.add('hidden');
                form.querySelector('[data-search-input]')?.setAttribute('aria-expanded', 'false');
            }
        });
    });
};

setupProductSearchSuggestions();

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
const mobileStoreMenu = document.querySelector('[data-mobile-store-menu]');

document.querySelectorAll('[data-mobile-menu-link]').forEach((link) => {
    link.addEventListener('click', () => {
        if (mobileAdminMenu) {
            mobileAdminMenu.open = false;
        }
    });

});

document.querySelectorAll('[data-mobile-store-menu-link]').forEach((link) => {
    link.addEventListener('click', () => {
        if (mobileStoreMenu) {
            mobileStoreMenu.open = false;
        }
    });
});

document.addEventListener('pointerdown', (event) => {
    if (mobileAdminMenu?.open && !mobileAdminMenu.contains(event.target)) {
        mobileAdminMenu.open = false;
    }
    if (mobileStoreMenu?.open && !mobileStoreMenu.contains(event.target)) {
        mobileStoreMenu.open = false;
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && mobileAdminMenu?.open) {
        mobileAdminMenu.open = false;
        mobileAdminMenu.querySelector('summary')?.focus();
    }
    if (event.key === 'Escape' && mobileStoreMenu?.open) {
        mobileStoreMenu.open = false;
        mobileStoreMenu.querySelector('summary')?.focus();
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
