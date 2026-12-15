document.addEventListener('DOMContentLoaded', () => {
    // Dynamic copyright year
    document.querySelectorAll('[data-year]').forEach((element) => {
        element.textContent = new Date().getFullYear();
    });

    // Dark / Light theme toggle
    const themeToggleButtons = document.querySelectorAll('[data-theme-toggle]');
    const applyTheme = (theme, persist = false) => {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', normalized);
        document.documentElement.setAttribute('data-bs-theme', normalized);

        if (persist) {
            try {
                localStorage.setItem('megha-theme', normalized);
            } catch (e) { }
        }

        themeToggleButtons.forEach((btn) => {
            const isDark = normalized === 'dark';
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        });
    };

    const initialTheme = document.documentElement.getAttribute('data-theme') || 'light';
    applyTheme(initialTheme, false);

    themeToggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            applyTheme(current === 'dark' ? 'light' : 'dark', true);
        });
    });

    // Sticky header elevation & Scroll-to-Top button visibility
    const siteHeader = document.querySelector('.site-header');
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const handleScroll = () => {
        const scrollY = window.scrollY || window.pageYOffset || 0;
        if (siteHeader) {
            siteHeader.classList.toggle('is-scrolled', scrollY > 12);
        }
        if (scrollToTopBtn) {
            scrollToTopBtn.classList.toggle('is-visible', scrollY > 340);
        }
    };

    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });

    if (scrollToTopBtn) {
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: reducedMotion ? 'auto' : 'smooth',
            });
        });
    }

    // Homepage Hero Slider manual pause on interaction + Bootstrap carousel initialization
    const heroSliderEl = document.getElementById('heroBannerSlider');
    if (heroSliderEl && window.bootstrap && window.bootstrap.Carousel) {
        const heroCarousel = window.bootstrap.Carousel.getOrCreateInstance(heroSliderEl, {
            interval: reducedMotion ? false : 4500,
            pause: 'hover',
            touch: true,
            wrap: true,
        });

        heroSliderEl.querySelectorAll('.hero-slider-control, .carousel-indicators button, .hero-slide-cta').forEach((control) => {
            control.addEventListener('click', () => {
                heroCarousel.pause();
            });
        });
    }

    // Scroll reveal animation with automatic sibling stagger
    const revealElements = document.querySelectorAll('[data-reveal]');
    if (revealElements.length > 0) {
        if (!reducedMotion) {
            const parentBuckets = new Map();
            revealElements.forEach((element) => {
                const container = element.parentElement || document.body;
                const count = parentBuckets.get(container) || 0;
                const delayMs = Math.min(count * 75, 300);
                if (delayMs > 0) {
                    element.style.transitionDelay = `${delayMs}ms`;
                }
                parentBuckets.set(container, count + 1);
            });
        }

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

    // Services page category filter
    const filterButtons = document.querySelectorAll('[data-service-filter]');
    const serviceCards = document.querySelectorAll('[data-service-item]');
    const serviceDetails = document.querySelectorAll('[data-service-detail]');
    if (filterButtons.length > 0 && (serviceCards.length > 0 || serviceDetails.length > 0)) {
        const applyServiceFilter = (selected) => {
            filterButtons.forEach((btn) => {
                const isActive = btn.getAttribute('data-service-filter') === selected;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            const toggleFilteredElements = (elements) => {
                elements.forEach((el) => {
                    const cat = el.getAttribute('data-service-category');
                    const show = cat === selected;
                    el.classList.toggle('d-none', !show);
                    if (show) {
                        el.classList.add('is-visible');
                        el.querySelectorAll('[data-reveal]').forEach((child) => {
                            child.classList.add('is-visible');
                        });
                    }
                });
            };

            toggleFilteredElements(serviceCards);
            toggleFilteredElements(serviceDetails);
        };

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selected = button.getAttribute('data-service-filter');
                if (selected) {
                    applyServiceFilter(selected);
                }
            });
        });

        const hashTarget = window.location.hash
            ? document.getElementById(window.location.hash.slice(1))
            : null;
        const hashCategory = hashTarget?.getAttribute('data-service-category');
        const initialButton = Array.from(filterButtons).find((btn) => btn.classList.contains('is-active')) || filterButtons[0];
        const initialFilter = hashCategory || initialButton?.getAttribute('data-service-filter');

        if (initialFilter) {
            applyServiceFilter(initialFilter);
            if (hashCategory && hashTarget) {
                hashTarget.scrollIntoView({ behavior: 'auto', block: 'start' });
            }
        }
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
