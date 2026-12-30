const reveals = document.querySelectorAll('.reveal');

const setupOrderAutoSave = (form) => {
    const indicator = form.querySelector('[data-order-save-status]');

    if (!indicator) {
        return;
    }

    const stateStyles = {
        idle: ['bg-violet-50', 'text-violet-700'],
        dirty: ['bg-amber-50', 'text-amber-800'],
        saving: ['bg-blue-50', 'text-blue-700'],
        saved: ['bg-emerald-50', 'text-emerald-700'],
        error: ['bg-rose-50', 'text-rose-700'],
        invalid: ['bg-rose-50', 'text-rose-700'],
    };
    const styleClasses = Object.values(stateStyles).flat();
    let timer;
    let requestPending = false;
    let changedDuringSave = false;
    let isDirty = false;
    let revision = 0;

    const setState = (state) => {
        const labelKey = `label${state[0].toUpperCase()}${state.slice(1)}`;
        indicator.dataset.state = state;
        indicator.textContent = indicator.dataset[labelKey] ?? '';
        indicator.classList.remove(...styleClasses);
        indicator.classList.add(...stateStyles[state]);

        if (state === 'saved') {
            indicator.classList.add('scale-105');
            window.setTimeout(() => indicator.classList.remove('scale-105'), 180);
        }
    };

    const updateSummary = (order) => {
        const summary = document.querySelector(`[data-order-summary="${order.id}"]`);

        if (!summary) {
            return;
        }

        const setText = (selector, value, hideWhenEmpty = false) => {
            const element = summary.querySelector(selector);

            if (!element) {
                return;
            }

            element.textContent = value ?? '';
            if (hideWhenEmpty) {
                element.classList.toggle('hidden', !value);
            }
        };

        setText('[data-order-summary-number]', order.number);
        setText('[data-order-summary-name]', order.customer_name);
        setText('[data-order-summary-email]', order.customer_email, true);
        setText('[data-order-summary-phone]', order.customer_phone);
        setText('[data-order-summary-item-count]', String(order.item_count));
        const retainedItems = summary.querySelector('[data-order-summary-retained]');
        if (retainedItems) {
            const retainedItemCount = Number(order.retained_item_count);
            retainedItems.textContent = retainedItemCount > 0
                ? retainedItems.dataset.retainedTemplate.replace('__COUNT__', String(retainedItemCount))
                : '';
            retainedItems.classList.toggle('hidden', retainedItemCount <= 0);
        }
        setText('[data-order-summary-subtotal]', Number(order.subtotal).toFixed(2));
        setText('[data-order-summary-total]', Number(order.total).toFixed(2));
        setText('[data-order-summary-status]', order.status_label);
        setText('[data-order-summary-payment-status]', order.payment_status_label);
        setText('[data-order-summary-payment-method]', order.payment_method_label);
        setText('[data-order-summary-shipment-status]', order.shipment_status_label);
        setText('[data-order-summary-courier]', order.courier_label);
        setText('[data-order-summary-tracking]', order.tracking_number, true);
        const editorTitle = form.closest('[data-order-editor]')?.querySelector('[data-order-editor-title]');
        if (editorTitle) {
            editorTitle.textContent = editorTitle.dataset.titleTemplate?.replace('__ORDER_NUMBER__', order.number) ?? order.number;
        }

        summary.classList.add('bg-emerald-50');
        window.setTimeout(() => summary.classList.remove('bg-emerald-50'), 700);
    };

    const save = async (reportInvalid = false) => {
        if (requestPending) {
            changedDuringSave = true;
            return;
        }

        if (!isDirty) {
            return;
        }

        if (!form.checkValidity()) {
            setState('invalid');
            if (reportInvalid) {
                form.reportValidity();
            }
            return;
        }

        requestPending = true;
        changedDuringSave = false;
        isDirty = false;
        const savedRevision = revision;
        setState('saving');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const result = await response.json();

            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {}).flat().find(Boolean);
                setState('error');
                if (!isDirty) {
                    showToast(firstError || result.message || indicator.dataset.errorMessage, 'error');
                }
                return;
            }

            updateSummary(result.order);
            const subtotalPreview = form.querySelector('[data-order-subtotal-preview]');
            const totalPreview = form.querySelector('[data-order-total-preview]');
            if (subtotalPreview) {
                subtotalPreview.textContent = `৳${Number(result.order.subtotal).toFixed(2)}`;
            }
            if (totalPreview) {
                totalPreview.textContent = `৳${Number(result.order.total).toFixed(2)}`;
            }

            if (revision === savedRevision) {
                setState('saved');
            } else {
                setState('dirty');
            }
        } catch {
            setState('error');
            showToast(indicator.dataset.errorMessage, 'error');
        } finally {
            requestPending = false;

            if (isDirty || changedDuringSave || revision !== savedRevision) {
                isDirty = true;
                changedDuringSave = false;
                window.clearTimeout(timer);
                timer = window.setTimeout(() => save(), 350);
            }
        }
    };

    const scheduleSave = (delay) => {
        window.clearTimeout(timer);
        timer = window.setTimeout(() => save(), delay);
    };

    const markDirty = (delay) => {
        revision += 1;
        isDirty = true;
        setState('dirty');
        scheduleSave(delay);
    };

    form.addEventListener('input', () => markDirty(900));
    form.addEventListener('change', () => markDirty(350));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        markDirty(0);
        window.clearTimeout(timer);
        void save(true);
    });
};

const setupAdminOrderItems = () => {
    document.querySelectorAll('[data-order-items]').forEach((section) => {
        const form = section.closest('[data-order-form]');
        const list = section.querySelector('[data-order-item-list]');
        const template = section.querySelector('[data-order-item-template]');
        const addButton = section.querySelector('[data-add-order-item]');
        const subtotalPreview = section.querySelector('[data-order-subtotal-preview]');
        const totalPreview = section.querySelector('[data-order-total-preview]');

        if (!form || !list || !template || !addButton || !subtotalPreview || !totalPreview) {
            return;
        }

        const updateNames = () => {
            const rows = [...list.querySelectorAll('[data-order-item-row]')];
            rows.forEach((row, index) => {
                row.querySelectorAll('[data-item-field]').forEach((field) => {
                    field.name = `items[${index}][${field.dataset.itemField}]`;
                });
                const removeButton = row.querySelector('[data-remove-order-item]');
                if (removeButton) {
                    removeButton.hidden = rows.length <= 1;
                }
            });
        };

        const updateTotals = () => {
            const subtotalCents = [...list.querySelectorAll('[data-order-item-row]')].reduce((sum, row) => {
                const unitPrice = Number(row.querySelector('[data-item-field="unit_price"]')?.value ?? 0);
                const quantity = Number(row.querySelector('[data-item-field="quantity"]')?.value ?? 0);
                const lineSubtotalCents = Math.round(Math.max(0, Number.isFinite(unitPrice) ? unitPrice : 0) * 100)
                    * Math.max(0, Number.isFinite(quantity) ? Math.trunc(quantity) : 0);
                const lineSubtotal = row.querySelector('[data-item-subtotal]');

                if (lineSubtotal) {
                    lineSubtotal.textContent = `৳${(lineSubtotalCents / 100).toFixed(2)}`;
                }

                return sum + lineSubtotalCents;
            }, 0);
            const shippingCents = Math.round(Number(form.querySelector('[name="shipping"]')?.value ?? 0) * 100) || 0;
            const discountCents = Math.round(Number(form.querySelector('[name="discount"]')?.value ?? 0) * 100) || 0;
            const totalCents = Math.max(0, subtotalCents - discountCents) + shippingCents;
            subtotalPreview.textContent = `৳${(subtotalCents / 100).toFixed(2)}`;
            totalPreview.textContent = `৳${(totalCents / 100).toFixed(2)}`;
        };

        addButton.addEventListener('click', () => {
            const fragment = template.content.cloneNode(true);
            const addedRow = fragment.querySelector('[data-order-item-row]');
            addedRow?.classList.add('opacity-0', '-translate-y-2', 'scale-95');
            list.append(fragment);
            updateNames();
            updateTotals();
            if (addedRow) {
                window.requestAnimationFrame(() => addedRow.classList.remove('opacity-0', '-translate-y-2', 'scale-95'));
            }
        });

        list.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const quantityButton = event.target.closest('[data-order-quantity]');
            const quantityRow = quantityButton?.closest('[data-order-item-row]');
            const quantityInput = quantityRow?.querySelector('[data-item-field="quantity"]');

            if (quantityButton && quantityInput) {
                if (quantityButton.dataset.orderQuantity === '1') {
                    quantityInput.stepUp();
                } else {
                    quantityInput.stepDown();
                }
                quantityInput.dispatchEvent(new Event('input', { bubbles: true }));
                return;
            }

            const removeButton = event.target.closest('[data-remove-order-item]');
            const row = removeButton?.closest('[data-order-item-row]');

            if (row && list.querySelectorAll('[data-order-item-row]').length > 1) {
                row.classList.add('opacity-0', '-translate-y-2', 'scale-95');
                window.setTimeout(() => {
                    row.remove();
                    updateNames();
                    updateTotals();
                    form.dispatchEvent(new Event('input', { bubbles: true }));
                }, 180);
            }
        });

        list.addEventListener('change', (event) => {
            if (!(event.target instanceof HTMLSelectElement) || !event.target.matches('[data-product-select]')) {
                return;
            }

            const selectedProduct = event.target.selectedOptions[0];
            const row = event.target.closest('[data-order-item-row]');

            if (selectedProduct?.value && row) {
                row.querySelector('[data-item-field="product_name"]').value = selectedProduct.dataset.productName ?? '';
                row.querySelector('[data-item-field="unit_price"]').value = selectedProduct.dataset.productPrice ?? '0.00';
                updateTotals();
            }
        });

        form.addEventListener('input', updateTotals);
        form.addEventListener('change', updateTotals);
        if (form.hasAttribute('data-order-autosave')) {
            setupOrderAutoSave(form);
        }
        updateNames();
        updateTotals();
    });
};

setupAdminOrderItems();

const initializeToast = (toast) => {
    let timeout;
    const dismiss = () => {
        window.clearTimeout(timeout);
        toast.classList.add('pointer-events-none', '-translate-y-2', 'opacity-0');
        window.setTimeout(() => toast.remove(), 200);
    };
    const duration = Number(toast.dataset.toastDuration);
    const dismissButton = toast.querySelector('[data-dismiss-status]');

    dismissButton?.addEventListener('click', dismiss);
    if (Number.isFinite(duration) && duration > 0) {
        timeout = window.setTimeout(dismiss, duration);
    }
};

const showToast = (message, type = 'success') => {
    const container = document.querySelector('[data-toast-container]');

    if (!container || !message) {
        return;
    }

    const isError = type === 'error';
    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-2xl border px-4 py-3.5 shadow-xl shadow-slate-950/10 backdrop-blur transition duration-300 ${isError ? 'border-rose-200 bg-white/95 text-rose-900' : 'border-emerald-200 bg-white/95 text-emerald-900'}`;
    toast.dataset.statusToast = '';
    toast.dataset.toastKind = isError ? 'error' : 'success';
    toast.dataset.toastDuration = isError ? '8000' : '5000';
    toast.setAttribute('role', isError ? 'alert' : 'status');

    const icon = document.createElement('span');
    icon.className = `mt-0.5 grid size-8 shrink-0 place-items-center rounded-full font-black ${isError ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'}`;
    icon.setAttribute('aria-hidden', 'true');
    icon.textContent = isError ? '!' : '✓';

    const content = document.createElement('p');
    content.className = 'min-w-0 flex-1 pt-1 text-sm font-semibold leading-6';
    content.textContent = message;

    const dismissButton = document.createElement('button');
    dismissButton.className = 'grid size-8 shrink-0 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600';
    dismissButton.type = 'button';
    dismissButton.dataset.dismissStatus = '';
    dismissButton.setAttribute('aria-label', container.dataset.toastDismissLabel);
    dismissButton.textContent = '×';

    toast.append(icon, content, dismissButton);
    container.append(toast);
    initializeToast(toast);
};

const setupProductDetail = () => {
    document.querySelectorAll('[data-product-quantity-control]').forEach((control) => {
        const input = control.querySelector('[data-product-quantity-input]');
        const stepButtons = [...control.querySelectorAll('[data-product-quantity-step]')];

        if (!input) {
            return;
        }

        const minimum = Number(input.min) || 1;
        const maximum = Number(input.max);
        const updateButtons = () => {
            const quantity = Number(input.value) || 0;
            stepButtons.forEach((button) => {
                const step = Number(button.dataset.productQuantityStep);
                button.disabled = input.disabled
                    || (step < 0 && quantity <= minimum)
                    || (step > 0 && quantity >= maximum);
            });
        };

        stepButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const current = Number.parseInt(input.value, 10);
                const quantity = Number.isFinite(current) ? current : minimum;
                const step = Number(button.dataset.productQuantityStep);
                input.value = String(Math.min(maximum, Math.max(minimum, quantity + step)));
                input.dispatchEvent(new Event('input', { bubbles: true }));
                updateButtons();
            });
        });

        input.addEventListener('input', updateButtons);
        input.addEventListener('change', () => {
            const current = Number.parseInt(input.value, 10);
            const quantity = Number.isFinite(current) ? current : minimum;
            if (maximum >= minimum) {
                input.value = String(Math.min(maximum, Math.max(minimum, quantity)));
            }
            updateButtons();
        });
        updateButtons();
    });

    const imageDialog = document.querySelector('[data-product-image-dialog]');
    const dialogImage = imageDialog?.querySelector('[data-product-dialog-image]');

    if (imageDialog && dialogImage) {
        document.querySelectorAll('[data-product-image-open]').forEach((button) => {
            button.addEventListener('click', () => {
                dialogImage.src = button.dataset.imageUrl;
                dialogImage.alt = button.dataset.imageAlt ?? '';
                if (typeof imageDialog.showModal === 'function') {
                    imageDialog.showModal();
                }
            });
        });

        imageDialog.querySelector('[data-product-image-close]')?.addEventListener('click', () => imageDialog.close());
        imageDialog.addEventListener('click', (event) => {
            if (event.target === imageDialog) {
                imageDialog.close();
            }
        });
    }

    document.querySelectorAll('[data-product-share]').forEach((button) => {
        button.addEventListener('click', async () => {
            const shareData = {
                title: button.dataset.shareTitle,
                text: button.dataset.shareText,
                url: button.dataset.shareUrl,
            };

            try {
                if (typeof navigator.share === 'function') {
                    await navigator.share(shareData);
                    return;
                }

                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(shareData.url);
                    showToast(button.dataset.shareSuccess);
                    return;
                }

                showToast(button.dataset.shareError, 'error');
            } catch (error) {
                if (error?.name !== 'AbortError') {
                    showToast(button.dataset.shareError, 'error');
                }
            }
        });
    });
};

setupProductDetail();

const setupOrderConfirmation = () => {
    document.querySelectorAll('[data-order-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                if (!navigator.clipboard?.writeText) {
                    showToast(button.dataset.copyError, 'error');
                    return;
                }

                await navigator.clipboard.writeText(button.dataset.orderNumber ?? '');
                showToast(button.dataset.copySuccess);
            } catch {
                showToast(button.dataset.copyError, 'error');
            }
        });
    });

    document.querySelectorAll('[data-order-download]').forEach((button) => {
        button.addEventListener('click', async () => {
            const confirmation = document.querySelector('.order-confirmation-shell');
            const label = button.querySelector('[data-order-download-label]');
            const originalLabel = label?.textContent ?? '';

            if (!confirmation) {
                showToast(button.dataset.downloadError, 'error');
                return;
            }

            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            if (label) {
                label.textContent = label.dataset.pendingLabel ?? originalLabel;
            }

            let svgUrl;
            let pngUrl;

            try {
                await document.fonts?.ready;

                const bounds = confirmation.getBoundingClientRect();
                const width = Math.ceil(bounds.width);
                const actionSection = confirmation.querySelector('.order-confirmation-actions');
                const actionSpace = actionSection
                    ? actionSection.getBoundingClientRect().height
                        + (Number.parseFloat(window.getComputedStyle(actionSection).marginTop) || 0)
                    : 0;
                const height = Math.ceil(Math.max(bounds.height, confirmation.scrollHeight - actionSpace));
                const scale = 2;
                const clone = confirmation.cloneNode(true);
                const originalElements = [confirmation, ...confirmation.querySelectorAll('*')];
                const clonedElements = [clone, ...clone.querySelectorAll('*')];

                originalElements.forEach((element, index) => {
                    const computedStyle = window.getComputedStyle(element);
                    const clonedElement = clonedElements[index];

                    for (let propertyIndex = 0; propertyIndex < computedStyle.length; propertyIndex += 1) {
                        const property = computedStyle.item(propertyIndex);
                        clonedElement.style.setProperty(property, computedStyle.getPropertyValue(property));
                    }

                    clonedElement.style.setProperty('animation', 'none');
                    clonedElement.style.setProperty('transition', 'none');
                    clonedElement.style.setProperty('transform', 'none');
                    clonedElement.style.setProperty('translate', 'none');
                });

                clone.style.setProperty('width', `${width}px`);
                clone.style.setProperty('max-width', 'none');
                clone.style.setProperty('margin', '0');
                clone.style.setProperty('height', 'auto');
                clone.querySelector('.order-confirmation-actions')?.remove();
                clone.querySelector('[data-order-copy]')?.remove();

                const printBrand = clone.querySelector('[data-print-brand]');
                const printLogo = printBrand?.querySelector('img');
                if (printBrand && printLogo) {
                    printBrand.style.setProperty('display', 'flex');
                    printBrand.style.setProperty('align-items', 'center');
                    printBrand.style.setProperty('justify-content', 'space-between');
                    printBrand.style.setProperty('gap', '24px');
                    printBrand.style.setProperty('margin-bottom', '20px');
                    printBrand.style.setProperty('padding-bottom', '12px');
                    printBrand.style.setProperty('border-bottom', '1px solid #cbd5e1');
                    printBrand.style.setProperty('color', '#334155');
                    printBrand.style.setProperty('font-size', '16px');
                    printBrand.style.setProperty('font-weight', '700');
                    printLogo.style.setProperty('display', 'block');
                    printLogo.style.setProperty('width', '190px');
                    printLogo.style.setProperty('height', 'auto');
                }

                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
                svg.setAttribute('width', String(width * scale));
                svg.setAttribute('height', String(height * scale));
                svg.setAttribute('viewBox', `0 0 ${width} ${height}`);

                const foreignObject = document.createElementNS('http://www.w3.org/2000/svg', 'foreignObject');
                foreignObject.setAttribute('width', String(width));
                foreignObject.setAttribute('height', String(height));

                const wrapper = document.createElement('div');
                wrapper.setAttribute('xmlns', 'http://www.w3.org/1999/xhtml');
                wrapper.style.width = `${width}px`;
                wrapper.style.height = `${height}px`;
                wrapper.append(clone);
                foreignObject.append(wrapper);
                svg.append(foreignObject);

                svgUrl = URL.createObjectURL(new Blob(
                    [new XMLSerializer().serializeToString(svg)],
                    { type: 'image/svg+xml;charset=utf-8' },
                ));

                const image = new Image();
                await new Promise((resolve, reject) => {
                    image.onload = resolve;
                    image.onerror = reject;
                    image.src = svgUrl;
                });

                const canvas = document.createElement('canvas');
                canvas.width = width * scale;
                canvas.height = height * scale;
                const context = canvas.getContext('2d');

                if (!context) {
                    throw new Error('Canvas is unavailable.');
                }

                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(image, 0, 0, canvas.width, canvas.height);

                const png = await new Promise((resolve, reject) => {
                    canvas.toBlob((blob) => {
                        if (blob) {
                            resolve(blob);
                            return;
                        }

                        reject(new Error('Could not encode the order image.'));
                    }, 'image/png');
                });

                pngUrl = URL.createObjectURL(png);
                const downloadLink = document.createElement('a');
                const orderNumber = confirmation.querySelector('[data-order-number]')?.textContent.trim() ?? 'confirmation';
                const safeOrderNumber = orderNumber.replace(/[^a-z0-9_-]/gi, '-');
                downloadLink.href = pngUrl;
                downloadLink.download = `CyberTech-order-${safeOrderNumber}.png`;
                document.body.append(downloadLink);
                downloadLink.click();
                downloadLink.remove();
                showToast(button.dataset.downloadSuccess);
            } catch {
                showToast(button.dataset.downloadError, 'error');
            } finally {
                if (svgUrl) {
                    URL.revokeObjectURL(svgUrl);
                }
                if (pngUrl) {
                    window.setTimeout(() => URL.revokeObjectURL(pngUrl), 1000);
                }
                button.disabled = false;
                button.removeAttribute('aria-busy');
                if (label) {
                    label.textContent = originalLabel;
                }
            }
        });
    });

    document.querySelector('[data-order-print]')?.addEventListener('click', () => window.print());
};

setupOrderConfirmation();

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

const setupLocationSelects = (form, locationOptions, labelKey) => {
    const divisionSelect = form.querySelector('[data-location-division]');
    const districtSelect = form.querySelector('[data-location-district]');
    const upazilaSelect = form.querySelector('[data-location-area-name]');

    if (!divisionSelect || !districtSelect || !upazilaSelect) {
        return null;
    }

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

    divisionSelect.addEventListener('change', () => {
        resetDistrict();
        populateDistricts(divisionSelect.value);
    });

    districtSelect.addEventListener('change', () => {
        populateUpazilas(divisionSelect.value, districtSelect.value);
    });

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
    } else {
        resetDistrict();
    }

    return { divisionSelect, districtSelect, upazilaSelect };
};

const setupCheckoutDynamic = () => {
    const checkoutForm = document.querySelector('[data-checkout-location]');
    const locationOptionsElement = document.querySelector('[data-location-options]');

    if (!checkoutForm || !locationOptionsElement) {
        return;
    }

    const locationOptions = JSON.parse(locationOptionsElement.textContent);
    const locale = document.documentElement.lang;
    const labelKey = locale === 'bn' ? 'label_bn' : 'label';
    const locationSelects = setupLocationSelects(checkoutForm, locationOptions, labelKey);
    const { divisionSelect, districtSelect, upazilaSelect } = locationSelects ?? {};
    const placeOrderButton = checkoutForm.querySelector('[data-place-order]');
    const progressStatus = document.querySelector('[data-checkout-status]');
    const progressNodes = document.querySelectorAll('[data-checkout-step-node]');
    const progressContainer = document.querySelector('[data-checkout-progress]');
    const progressBar = document.querySelector('[data-checkout-progress-bar]');
    const contactSection = checkoutForm.querySelector('[data-checkout-section="contact"]');
    const addressSection = checkoutForm.querySelector('[data-checkout-section="address"]');
    const paymentSection = checkoutForm.querySelector('[data-checkout-section="payment"]');
    const addressPreview = checkoutForm.querySelector('[data-address-preview]');
    const addressPreviewEmpty = checkoutForm.querySelector('[data-address-preview-empty]');
    const selectedPaymentPreview = checkoutForm.querySelector('[data-selected-payment]');
    const paymentDetailsPanel = checkoutForm.querySelector('[data-payment-details-panel]');
    const paymentMethodDetails = checkoutForm.querySelectorAll('[data-payment-details-method]');
    const paymentProofContainer = checkoutForm.querySelector('[data-payment-proof-container]');
    const paymentProofInput = checkoutForm.querySelector('[data-payment-proof]');
    const paymentProofPreview = checkoutForm.querySelector('[data-payment-proof-preview]');
    let paymentProofPreviewUrl = null;

    const selectedOptionText = (select) => select?.options[select.selectedIndex]?.textContent.trim() ?? '';

    const fieldIsValid = (field) => {
        if (!field || field.disabled) {
            return false;
        }

        return field.value.trim() !== '' && field.checkValidity();
    };

    const updateCheckoutState = () => {
        const selectedPayment = checkoutForm.querySelector('input[name="payment_method"]:checked');
        const paymentMethod = selectedPayment?.value;
        const requiresPaymentProof = selectedPayment?.dataset.paymentRequiresProof === 'true';
        const hasPaymentDetails = Boolean(paymentMethod) && Array.from(paymentMethodDetails)
            .some((details) => details.dataset.paymentDetailsMethod === paymentMethod);
        if (paymentDetailsPanel) {
            paymentDetailsPanel.hidden = !hasPaymentDetails;
        }
        paymentMethodDetails.forEach((details) => {
            details.hidden = details.dataset.paymentDetailsMethod !== paymentMethod;
        });
        if (paymentProofContainer) {
            paymentProofContainer.hidden = !requiresPaymentProof;
        }
        if (paymentProofInput) {
            paymentProofInput.disabled = !requiresPaymentProof;
            paymentProofInput.required = requiresPaymentProof;
        }

        const contactFields = [
            checkoutForm.elements.customer_name,
            checkoutForm.elements.customer_phone,
        ];
        const addressFields = [
            divisionSelect,
            districtSelect,
            upazilaSelect,
            checkoutForm.elements.house_street,
        ].filter(Boolean);
        const contactComplete = contactFields.every(fieldIsValid);
        const addressComplete = addressFields.length === 0 || addressFields.every(fieldIsValid);
        const paymentComplete = Boolean(selectedPayment)
            && (!requiresPaymentProof || Boolean(paymentProofInput?.files?.length));
        const ready = Boolean(selectedPayment) && checkoutForm.checkValidity();
        const stepStates = [contactComplete, addressComplete, paymentComplete];
        const completedStepCount = stepStates.filter(Boolean).length;
        const currentStep = stepStates.findIndex((complete) => !complete) + 1;

        contactSection?.classList.toggle('border-violet-300', contactComplete);
        addressSection?.classList.toggle('border-violet-300', addressComplete);
        contactSection?.classList.toggle('ring-2', contactComplete);
        contactSection?.classList.toggle('ring-violet-100', contactComplete);
        addressSection?.classList.toggle('ring-2', addressComplete);
        addressSection?.classList.toggle('ring-violet-100', addressComplete);
        contactSection?.classList.toggle('is-complete', contactComplete);
        addressSection?.classList.toggle('is-complete', addressComplete);
        paymentSection?.classList.toggle('is-complete', paymentComplete);
        contactSection?.classList.toggle('is-current', currentStep === 1);
        addressSection?.classList.toggle('is-current', currentStep === 2);
        paymentSection?.classList.toggle('is-current', currentStep === 3);

        progressNodes.forEach((node) => {
            const stepNumber = Number(node.dataset.checkoutStepNode);
            node.classList.toggle('is-complete', stepStates[stepNumber - 1]);
            node.classList.toggle('is-current', stepNumber === currentStep);
            if (stepNumber === currentStep) {
                node.setAttribute('aria-current', 'step');
            } else {
                node.removeAttribute('aria-current');
            }
        });

        if (progressBar) {
            progressBar.style.width = `${(completedStepCount / stepStates.length) * 100}%`;
        }
        progressContainer?.setAttribute('aria-valuenow', String(completedStepCount));

        if (placeOrderButton) {
            placeOrderButton.disabled = !ready;
            placeOrderButton.classList.toggle('opacity-50', !ready);
            placeOrderButton.classList.toggle('cursor-not-allowed', !ready);
        }

        if (progressStatus) {
            progressStatus.classList.toggle('is-ready', ready);
            progressStatus.textContent = ready
                ? progressStatus.dataset.readyText
                : progressStatus.dataset.pendingText;
        }

        if (selectedPaymentPreview) {
            selectedPaymentPreview.textContent = selectedPayment?.dataset.paymentLabel ?? '';
        }

        const addressParts = [
            checkoutForm.elements.house_street?.value.trim(),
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

    checkoutForm.addEventListener('input', updateCheckoutState);
    checkoutForm.addEventListener('change', updateCheckoutState);
    checkoutForm.querySelectorAll('[data-copy-payment-number]').forEach((button) => {
        button.addEventListener('click', async () => {
            const feedback = button.closest('[data-payment-number-card]')?.querySelector('[data-copy-payment-feedback]');
            if (!feedback) {
                return;
            }

            const showFeedback = (text, isError = false) => {
                feedback.textContent = text;
                feedback.classList.toggle('text-emerald-700', !isError);
                feedback.classList.toggle('text-rose-700', isError);
            };

            if (!navigator.clipboard?.writeText) {
                showFeedback(button.dataset.copyFailureText ?? '', true);
                return;
            }

            try {
                await navigator.clipboard.writeText(button.dataset.copyPaymentNumber ?? '');
                showFeedback(button.dataset.copySuccessText ?? '');
            } catch {
                showFeedback(button.dataset.copyFailureText ?? '', true);
            }
        });
    });
    paymentProofInput?.addEventListener('change', () => {
        if (paymentProofPreviewUrl) {
            URL.revokeObjectURL(paymentProofPreviewUrl);
            paymentProofPreviewUrl = null;
        }

        const selectedFile = paymentProofInput.files?.[0];
        if (selectedFile && selectedFile.type.startsWith('image/') && paymentProofPreview) {
            paymentProofPreviewUrl = URL.createObjectURL(selectedFile);
            paymentProofPreview.src = paymentProofPreviewUrl;
            paymentProofPreview.classList.remove('hidden');
            paymentProofPreview.hidden = false;
        } else if (paymentProofPreview) {
            paymentProofPreview.removeAttribute('src');
            paymentProofPreview.classList.add('hidden');
            paymentProofPreview.hidden = true;
        }
    });
    checkoutForm.addEventListener('submit', () => {
        if (!checkoutForm.checkValidity() || !placeOrderButton) {
            return;
        }

        placeOrderButton.disabled = true;
        placeOrderButton.setAttribute('aria-busy', 'true');
        placeOrderButton.querySelector('[data-place-order-label]')?.classList.add('hidden');
        const pendingLabel = placeOrderButton.querySelector('[data-place-order-pending]');
        pendingLabel?.classList.remove('hidden');
        pendingLabel?.classList.add('inline-flex');
    });
    updateCheckoutState();
};

setupCheckoutDynamic();

const setupProfileAddress = () => {
    const form = document.querySelector('[data-profile-address]');
    const locationOptionsElement = document.querySelector('[data-profile-location-options]');

    if (!form || !locationOptionsElement) {
        return;
    }

    const locationOptions = JSON.parse(locationOptionsElement.textContent);
    const labelKey = document.documentElement.lang === 'bn' ? 'label_bn' : 'label';
    setupLocationSelects(form, locationOptions, labelKey);
};

setupProfileAddress();

const setupCouponActions = () => {
    const applyForm = document.querySelector('[data-coupon-form]');
    const removeForm = document.querySelector('[data-coupon-remove-form]');
    const codeInput = document.querySelector('[data-coupon-code]');
    const applyButton = document.querySelector('[data-coupon-apply]');
    const removeButton = document.querySelector('[data-coupon-remove]');
    const discountRow = document.querySelector('[data-coupon-discount-row]');
    const discountElement = document.querySelector('[data-coupon-discount]');
    const totalElement = document.querySelector('[data-coupon-total]');

    if (!applyForm || !removeForm || !codeInput || !applyButton || !removeButton) {
        return;
    }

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
        applyButton.disabled = true;

        const formData = new FormData(applyForm);
        formData.set('code', codeInput.value);

        try {
            const result = await requestCoupon(applyForm, formData);
            updateSummary(result);
            removeButton.hidden = false;
            removeButton.textContent = removeButton.dataset.removeLabel.replace('__CODE__', result.code);
            showToast(applyButton.dataset.appliedText);
        } catch (error) {
            showToast(error.message, 'error');
        } finally {
            applyButton.disabled = false;
        }
    });

    removeForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(removeForm);

        try {
            const result = await requestCoupon(removeForm, formData);
            updateSummary(result);
            codeInput.value = '';
            removeButton.hidden = true;
            showToast(removeButton.dataset.removedText);
        } catch (error) {
            showToast(error.message, 'error');
        }
    });
};

setupCouponActions();

const setupStoryCarousels = () => {
    document.querySelectorAll('[data-story-carousel]').forEach((carousel) => {
        const slides = [...carousel.querySelectorAll('[data-story-slide]')];

        if (slides.length < 2) {
            return;
        }

        const counter = carousel.querySelector('[data-story-slide-counter]');
        const previousButton = carousel.querySelector('[data-story-prev]');
        const nextButton = carousel.querySelector('[data-story-next]');
        let activeIndex = slides.findIndex((slide) => !slide.hidden);
        let pointerStart = null;
        let wasSwiped = false;

        if (activeIndex < 0) {
            activeIndex = 0;
        }

        const showSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                slide.hidden = !isActive;
                slide.classList.toggle('block', isActive);
                slide.classList.toggle('hidden', !isActive);
            });

            if (counter) {
                counter.textContent = `${activeIndex + 1} / ${slides.length}`;
            }
        };

        previousButton?.addEventListener('click', () => showSlide(activeIndex - 1));
        nextButton?.addEventListener('click', () => showSlide(activeIndex + 1));

        carousel.addEventListener('pointerdown', (event) => {
            pointerStart = { x: event.clientX, y: event.clientY };
            wasSwiped = false;
        });
        carousel.addEventListener('pointerup', (event) => {
            if (!pointerStart) {
                return;
            }

            const horizontalDistance = event.clientX - pointerStart.x;
            const verticalDistance = event.clientY - pointerStart.y;
            pointerStart = null;

            if (Math.abs(horizontalDistance) < 48 || Math.abs(horizontalDistance) <= Math.abs(verticalDistance)) {
                return;
            }

            wasSwiped = true;
            showSlide(horizontalDistance > 0 ? activeIndex - 1 : activeIndex + 1);
        });
        carousel.addEventListener('pointercancel', () => {
            pointerStart = null;
        });
        carousel.addEventListener('click', (event) => {
            if (wasSwiped) {
                event.preventDefault();
                event.stopPropagation();
                wasSwiped = false;
            }
        });

        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showSlide(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showSlide(activeIndex + 1);
            }
        });

        showSlide(activeIndex);
    });
};

setupStoryCarousels();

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
    const emptyElement = document.querySelector('[data-faq-empty]');
    const clearButton = document.querySelector('[data-faq-clear]');

    if (!searchInput || faqItems.length === 0) {
        return;
    }

    const filterFaqItems = () => {
        const searchTerm = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        faqItems.forEach((item) => {
            const searchableText = `${item.dataset.faqQuestion} ${item.dataset.faqAnswer}`;
            const visible = searchTerm === '' || searchableText.includes(searchTerm);
            item.hidden = !visible;
            visibleCount += visible ? 1 : 0;
        });

        emptyElement.classList.toggle('hidden', visibleCount > 0);
        clearButton?.classList.toggle('hidden', searchTerm === '');
        clearButton?.classList.toggle('grid', searchTerm !== '');
    };

    searchInput.addEventListener('input', filterFaqItems);
    clearButton?.addEventListener('click', () => {
        searchInput.value = '';
        filterFaqItems();
        searchInput.focus();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === '/' && document.activeElement !== searchInput) {
            event.preventDefault();
            searchInput.focus();
        }
    });

    faqItems.forEach((item) => {
        item.addEventListener('toggle', () => {
            if (!item.open) {
                return;
            }

            faqItems.forEach((otherItem) => {
                if (otherItem !== item) {
                    otherItem.open = false;
                }
            });
        });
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

const setupAuthForms = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.closest('.relative')?.querySelector('[data-password-input]');
            if (!input) {
                return;
            }

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            button.classList.toggle('bg-violet-50', showPassword);
            button.classList.toggle('text-violet-700', showPassword);
        });
    });

    document.querySelectorAll('[data-password-strength]').forEach((input) => {
        const meter = input.closest('[data-auth-field]')?.querySelector('[data-password-meter]');
        if (!meter) {
            return;
        }

        input.addEventListener('input', () => {
            const value = input.value;
            let score = 0;
            if (value.length >= 8) score++;
            if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
            if (/\d/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            const colors = ['bg-rose-400', 'bg-amber-400', 'bg-cyan-400', 'bg-emerald-400'];
            meter.querySelectorAll('span').forEach((bar, index) => {
                bar.classList.remove('bg-rose-400', 'bg-amber-400', 'bg-cyan-400', 'bg-emerald-400', 'bg-slate-200');
                bar.classList.add(index < score ? colors[Math.max(0, score - 1)] : 'bg-slate-200');
            });
        });
    });

    document.querySelectorAll('[data-password-confirm]').forEach((confirmation) => {
        const form = confirmation.closest('[data-auth-form]');
        const password = form?.querySelector('[data-password-strength]');
        const matchText = confirmation.closest('[data-auth-field]')?.querySelector('[data-password-match]');
        if (!password || !matchText) {
            return;
        }

        const updateMatch = () => {
            if (!confirmation.value) {
                matchText.classList.add('hidden');
                return;
            }

            const matches = password.value === confirmation.value;
            matchText.textContent = matches ? 'পাসওয়ার্ড মিলেছে ✓' : 'পাসওয়ার্ড মিলছে না';
            matchText.className = `mt-2 text-xs font-bold ${matches ? 'text-emerald-600' : 'text-rose-600'}`;
        };

        password.addEventListener('input', updateMatch);
        confirmation.addEventListener('input', updateMatch);
    });

    document.querySelectorAll('[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-auth-submit]');
            const label = form.querySelector('[data-auth-submit-label]');
            if (!button || !label) {
                return;
            }

            button.disabled = true;
            button.classList.add('cursor-wait', 'opacity-80');
            label.innerHTML = '<svg class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg> অপেক্ষা করুন...';
        });

        form.querySelectorAll('[data-auth-field] input').forEach((input) => {
            input.addEventListener('input', () => {
                input.closest('[data-auth-field]')?.classList.remove('auth-field-error');
            });
        });
    });
};

setupAuthForms();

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

document.querySelectorAll('[data-status-toast]').forEach(initializeToast);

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
let restoreMobileMenuFocus = false;

if (mobileStoreMenu) {
    const mobileStoreMenuSummary = mobileStoreMenu.querySelector('summary');
    const mobileStoreMenuDrawer = mobileStoreMenu.querySelector('[data-mobile-menu-drawer]');
    const mobileStoreMenuClose = mobileStoreMenu.querySelector('[data-mobile-menu-close]');
    const mobileStoreMenuBackdrop = mobileStoreMenu.querySelector('[data-mobile-menu-backdrop]');

    mobileStoreMenu.addEventListener('toggle', () => {
        const isOpen = mobileStoreMenu.open;

        mobileStoreMenuSummary?.setAttribute('aria-expanded', String(isOpen));
        mobileStoreMenuSummary?.setAttribute(
            'aria-label',
            isOpen ? mobileStoreMenu.dataset.closeLabel : mobileStoreMenu.dataset.openLabel,
        );

        if (mobileStoreMenuDrawer) {
            mobileStoreMenuDrawer.setAttribute('aria-hidden', String(!isOpen));
            mobileStoreMenuDrawer.inert = !isOpen;
        }

        document.body.classList.toggle('overflow-hidden', isOpen);

        if (isOpen) {
            mobileStoreMenuClose?.focus({ preventScroll: true });
        } else if (restoreMobileMenuFocus) {
            restoreMobileMenuFocus = false;
            mobileStoreMenuSummary?.focus({ preventScroll: true });
        }
    });

    mobileStoreMenuClose?.addEventListener('click', () => {
        restoreMobileMenuFocus = true;
        mobileStoreMenu.open = false;
    });

    mobileStoreMenuBackdrop?.addEventListener('click', () => {
        restoreMobileMenuFocus = true;
        mobileStoreMenu.open = false;
    });
}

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
        event.preventDefault();
        restoreMobileMenuFocus = true;
        mobileStoreMenu.open = false;
    }

    if (event.key === 'Tab' && mobileStoreMenu?.open) {
        const focusableElements = [...mobileStoreMenu.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
        )].filter((element) => element.getClientRects().length > 0);
        const firstElement = focusableElements[0];
        const lastElement = focusableElements.at(-1);
        const focusIsOutsideDrawer = !mobileStoreMenu.querySelector('[data-mobile-menu-drawer]')?.contains(document.activeElement);

        if (!firstElement || !lastElement) {
            event.preventDefault();
            mobileStoreMenu.querySelector('[data-mobile-menu-close]')?.focus();
        } else if (event.shiftKey && (document.activeElement === firstElement || focusIsOutsideDrawer)) {
            event.preventDefault();
            lastElement.focus();
        } else if (!event.shiftKey && (document.activeElement === lastElement || focusIsOutsideDrawer)) {
            event.preventDefault();
            firstElement.focus();
        }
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
