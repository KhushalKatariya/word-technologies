document.addEventListener('DOMContentLoaded', () => {
    // Dynamic copyright year
    document.querySelectorAll('[data-year]').forEach((element) => {
        element.textContent = new Date().getFullYear();
    });

    // Sticky header elevation on scroll
    const siteHeader = document.querySelector('.site-header');
    if (siteHeader) {
        const updateHeaderState = () => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        updateHeaderState();
        window.addEventListener('scroll', updateHeaderState, { passive: true });
    }

    // Scroll reveal animation
    const revealElements = document.querySelectorAll('[data-reveal]');
    if (revealElements.length > 0) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -24px 0px',
            });

            revealElements.forEach((element) => observer.observe(element));
        } else {
            revealElements.forEach((element) => element.classList.add('is-visible'));
        }
    }

    // Homepage services category filter
    const filterButtons = document.querySelectorAll('[data-service-filter]');
    const serviceCards = document.querySelectorAll('[data-service-item]');
    if (filterButtons.length > 0 && serviceCards.length > 0) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selected = button.getAttribute('data-service-filter');

                filterButtons.forEach((btn) => {
                    const isActive = btn === button;
                    btn.classList.toggle('is-active', isActive);
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });

                serviceCards.forEach((card) => {
                    const cat = card.getAttribute('data-service-category');
                    const show = selected === 'all' || cat === selected;
                    card.classList.toggle('d-none', !show);
                });
            });
        });
    }

    // Contact page quick interest chip selector
    const interestInput = document.getElementById('interested_in');
    const interestChips = document.querySelectorAll('[data-interest-chip]');
    if (interestInput && interestChips.length > 0) {
        const syncActiveChip = () => {
            const current = interestInput.value.trim().toLowerCase();
            interestChips.forEach((chip) => {
                const value = (chip.getAttribute('data-interest-chip') || '').toLowerCase();
                chip.classList.toggle('is-selected', current !== '' && current === value);
            });
        };

        syncActiveChip();
        interestInput.addEventListener('input', syncActiveChip);

        interestChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                interestInput.value = chip.getAttribute('data-interest-chip') || '';
                syncActiveChip();
                interestInput.focus();
            });
        });
    }

    // Form submit loading indicator
    document.querySelectorAll('form[data-loading-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton && !submitButton.disabled) {
                submitButton.disabled = true;
                const loadingLabel = submitButton.getAttribute('data-loading-text') || 'Submitting...';
                submitButton.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${loadingLabel}`;
            }
        });
    });

    // Gallery lightbox modal
    const lightboxModalEl = document.getElementById('galleryLightboxModal');
    if (lightboxModalEl && window.bootstrap) {
        const lightboxModal = new window.bootstrap.Modal(lightboxModalEl);
        const lightboxImg = lightboxModalEl.querySelector('[data-lightbox-img]');
        const lightboxCaption = lightboxModalEl.querySelector('[data-lightbox-caption]');

        document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const src = trigger.getAttribute('data-image-src');
                const alt = trigger.getAttribute('data-image-alt') || '';
                const title = trigger.getAttribute('data-image-title') || alt;

                if (lightboxImg && src) {
                    lightboxImg.src = src;
                    lightboxImg.alt = alt;
                }
                if (lightboxCaption) {
                    lightboxCaption.textContent = title;
                }
                lightboxModal.show();
            });
        });
    }
});
