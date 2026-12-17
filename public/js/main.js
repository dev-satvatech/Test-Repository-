/**
 * Formline — site interactions (vanilla JS, no dependencies).
 * Each feature is a small self-contained init function.
 */
(() => {
    'use strict';

    const root = document.documentElement;
    const $ = (selector, scope = document) => scope.querySelector(selector);
    const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const prefersReducedMotion = () => reducedMotion.matches;

    /* Header: background on scroll + back-to-top visibility -------------- */
    function initScrollState() {
        const header = $('[data-header]');
        const backToTop = $('[data-back-to-top]');
        let ticking = false;

        const update = () => {
            const y = window.scrollY;
            header?.classList.toggle('is-scrolled', y > 24);
            backToTop?.classList.toggle('is-visible', y > window.innerHeight * 0.9);
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
        update();

        backToTop?.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
            $('.logo')?.focus({ preventScroll: true });
        });
    }

    /* Mobile navigation ------------------------------------------------- */
    function initMobileNav() {
        const toggle = $('[data-nav-toggle]');
        const nav = $('[data-nav]');
        if (!toggle || !nav) return;

        const desktop = window.matchMedia('(min-width: 1024px)');

        const setOpen = (open) => {
            document.body.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            if (open) {
                $('.nav__link', nav)?.focus({ preventScroll: true });
            }
        };
        const isOpen = () => document.body.classList.contains('nav-open');

        toggle.addEventListener('click', () => setOpen(!isOpen()));

        $$('a', nav).forEach((link) => link.addEventListener('click', () => {
            if (isOpen()) setOpen(false);
        }));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen()) {
                setOpen(false);
                toggle.focus();
            }
            // Keep focus inside the open menu
            if (event.key === 'Tab' && isOpen()) {
                const focusables = [toggle, ...$$('a', nav)];
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        desktop.addEventListener('change', (event) => {
            if (event.matches && isOpen()) setOpen(false);
        });
    }

    /* Smooth scrolling for in-page links (handles reduced motion + URL) -- */
    function initSmoothScroll() {
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href^="#"]');
            if (!link) return;
            const id = link.getAttribute('href').slice(1);
            const target = id ? document.getElementById(id) : null;
            if (!target) return;

            event.preventDefault();
            const headerHeight = $('[data-header]')?.offsetHeight ?? 0;
            const top = id === 'home' ? 0 : target.getBoundingClientRect().top + window.scrollY - headerHeight + 1;
            window.scrollTo({ top, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
            history.pushState(null, '', `#${id}`);

            // Move focus for keyboard and screen-reader users
            if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
            target.focus({ preventScroll: true });
        });
    }

    /* Active navigation state ------------------------------------------ */
    function initActiveNav() {
        const links = $$('.nav__link');
        const sections = links
            .map((link) => document.getElementById(link.getAttribute('href').slice(1)))
            .filter(Boolean);
        if (!sections.length || !('IntersectionObserver' in window)) return;

        const setActive = (id) => {
            links.forEach((link) => {
                const active = link.getAttribute('href') === `#${id}`;
                link.classList.toggle('is-active', active);
                if (active) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
        };

        const visible = new Map();
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => visible.set(entry.target.id, entry.isIntersecting));
            // Pick the last section (in document order) whose top band is in view
            const current = sections.filter((section) => visible.get(section.id)).pop();
            if (current) setActive(current.id);
        }, { rootMargin: '-35% 0px -60% 0px' });

        sections.forEach((section) => observer.observe(section));
        setActive(sections[0].id);
    }

    /* Hero entrance ----------------------------------------------------- */
    function initEntrance() {
        // Two frames so the initial hidden state paints before transitioning
        requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add('is-loaded')));
    }

    /* Scroll reveal ----------------------------------------------------- */
    function initReveal() {
        const items = $$('[data-reveal]');
        if (!('IntersectionObserver' in window) || prefersReducedMotion()) {
            items.forEach((el) => el.classList.add('is-visible', 'is-revealed'));
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                el.classList.add('is-visible');
                obs.unobserve(el);
                // Hand control back to hover transitions once the reveal is done
                el.addEventListener('transitionend', () => el.classList.add('is-revealed'), { once: true });
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

        items.forEach((el) => observer.observe(el));
    }

    /* Animated counters ------------------------------------------------- */
    function initCounters() {
        const counters = $$('[data-counter]');
        const format = (value, decimals) => value.toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });

        const run = (el) => {
            const target = parseFloat(el.dataset.counter);
            const decimals = parseInt(el.dataset.decimals || '0', 10);
            if (prefersReducedMotion()) {
                el.textContent = format(target, decimals);
                return;
            }
            const duration = 1800;
            const start = performance.now();
            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 4);
                el.textContent = format(target * eased, decimals);
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        };

        if (!('IntersectionObserver' in window)) return;
        counters.forEach((el) => {
            el.textContent = format(0, parseInt(el.dataset.decimals || '0', 10));
        });
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    run(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });
        counters.forEach((el) => observer.observe(el));
    }

    /* Parallax (transform only, rAF-throttled) -------------------------- */
    function initParallax() {
        const layers = $$('[data-parallax]');
        if (!layers.length || prefersReducedMotion()) return;

        let ticking = false;
        const update = () => {
            const viewportCenter = window.innerHeight / 2;
            layers.forEach((el) => {
                const host = el.closest('section') || el.parentElement;
                const rect = host.getBoundingClientRect();
                if (rect.bottom < 0 || rect.top > window.innerHeight) return;
                const speed = parseFloat(el.dataset.parallax) || 0;
                const offset = (rect.top + rect.height / 2 - viewportCenter) * speed * -1;
                el.style.translate = `0 ${offset.toFixed(1)}px`;
            });
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        update();
    }

    /* Service cards: pointer-follow glow -------------------------------- */
    function initCardGlow() {
        if (!window.matchMedia('(hover: hover)').matches) return;
        $$('[data-tilt]').forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
                card.style.setProperty('--my', `${event.clientY - rect.top}px`);
            });
        });
    }

    /* Portfolio filters ------------------------------------------------- */
    function initWorkFilter() {
        const buttons = $$('[data-filter]');
        const grid = $('[data-work-grid]');
        const empty = $('[data-work-empty]');
        if (!buttons.length || !grid) return;
        const projects = $$('[data-category]', grid);

        const apply = (filter) => {
            buttons.forEach((btn) => {
                const active = btn.dataset.filter === filter;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', String(active));
            });

            const show = () => {
                let count = 0;
                projects.forEach((project) => {
                    const match = filter === 'all' || project.dataset.category === filter;
                    project.classList.toggle('is-hidden', !match);
                    project.classList.add('is-visible', 'is-revealed');
                    if (match) {
                        count += 1;
                        project.classList.add('is-filtering');
                    }
                });
                grid.classList.toggle('is-filtered', filter !== 'all');
                if (empty) empty.hidden = count > 0;
                requestAnimationFrame(() => requestAnimationFrame(() => {
                    projects.forEach((project) => project.classList.remove('is-filtering'));
                }));
            };

            if (prefersReducedMotion()) {
                show();
                projects.forEach((project) => project.classList.remove('is-filtering'));
                return;
            }
            projects.forEach((project) => {
                if (!project.classList.contains('is-hidden')) project.classList.add('is-filtering');
            });
            window.setTimeout(show, 280);
        };

        buttons.forEach((btn) => btn.addEventListener('click', () => apply(btn.dataset.filter)));
    }

    /* Process timeline progress ---------------------------------------- */
    function initProcess() {
        const wrap = $('[data-process]');
        if (!wrap) return;
        const steps = $$('.process__step', wrap);
        let ticking = false;

        const update = () => {
            const rect = wrap.getBoundingClientRect();
            const start = window.innerHeight * 0.8;
            const progress = Math.min(Math.max((start - rect.top) / (rect.height + start * 0.4), 0), 1);
            wrap.style.setProperty('--progress', progress.toFixed(3));
            const activeCount = Math.ceil(progress * steps.length);
            steps.forEach((step, i) => step.classList.toggle('is-active', i < activeCount));
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
        update();
    }

    /* Testimonial slider (native scroll-snap + controls) ---------------- */
    function initSlider() {
        const slider = $('[data-slider]');
        if (!slider) return;
        const track = $('[data-slider-track]', slider);
        const slides = $$('.testimonial', track);
        const dots = $$('[data-slider-dot]', slider);
        const prev = $('[data-slider-prev]');
        const next = $('[data-slider-next]');
        if (!track || !slides.length) return;

        const behavior = () => (prefersReducedMotion() ? 'auto' : 'smooth');
        const currentIndex = () => {
            const trackLeft = track.getBoundingClientRect().left + parseFloat(getComputedStyle(track).scrollPaddingLeft || 0);
            let closest = 0;
            let min = Infinity;
            slides.forEach((slide, i) => {
                const distance = Math.abs(slide.getBoundingClientRect().left - trackLeft);
                if (distance < min) { min = distance; closest = i; }
            });
            return closest;
        };
        const goTo = (index) => {
            const clamped = Math.max(0, Math.min(index, slides.length - 1));
            const padding = parseFloat(getComputedStyle(track).scrollPaddingLeft || 0);
            track.scrollTo({ left: slides[clamped].offsetLeft - padding, behavior: behavior() });
        };
        const sync = () => {
            const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
            const index = atEnd ? slides.length - 1 : currentIndex();
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === index);
                dot.setAttribute('aria-current', String(i === index));
            });
            if (prev) prev.disabled = track.scrollLeft <= 4;
            if (next) next.disabled = atEnd;
        };

        prev?.addEventListener('click', () => goTo(currentIndex() - 1));
        next?.addEventListener('click', () => goTo(currentIndex() + 1));
        dots.forEach((dot) => dot.addEventListener('click', () => goTo(parseInt(dot.dataset.sliderDot, 10))));
        track.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') { event.preventDefault(); goTo(currentIndex() + 1); }
            if (event.key === 'ArrowLeft') { event.preventDefault(); goTo(currentIndex() - 1); }
        });

        let frame;
        track.addEventListener('scroll', () => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(sync);
        }, { passive: true });
        window.addEventListener('resize', sync, { passive: true });
        sync();
    }

    /* Contact form: AJAX submit with Laravel validation feedback -------- */
    function initContactForm() {
        const form = $('[data-contact-form]');
        if (!form || !window.fetch) return;

        const success = $('[data-form-success]', form);
        const successText = $('[data-form-success-text]', form);
        const errorBox = $('[data-form-error]', form);
        const errorText = $('[data-form-error-text]', form);
        const submitLabel = $('[data-submit-label]', form);
        const defaultLabel = submitLabel?.textContent;

        const setFieldError = (name, message) => {
            const field = $(`[data-field="${name}"]`, form);
            if (!field) return;
            const control = $('.field__control', field);
            const error = $('[data-error-for]', field);
            field.classList.toggle('has-error', Boolean(message));
            if (message) control?.setAttribute('aria-invalid', 'true');
            else control?.removeAttribute('aria-invalid');
            if (error) error.textContent = message || '';
        };
        const clearErrors = () => {
            $$('[data-field]', form).forEach((field) => setFieldError(field.dataset.field, ''));
            errorBox.hidden = true;
        };

        // Clear a field's error as soon as the visitor edits it
        form.addEventListener('input', (event) => {
            const field = event.target.closest('[data-field]');
            if (field?.classList.contains('has-error')) setFieldError(field.dataset.field, '');
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearErrors();
            success.hidden = true;
            form.classList.add('is-loading');
            if (submitLabel) submitLabel.textContent = 'Sending…';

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
                const data = await response.json().catch(() => ({}));

                if (response.ok) {
                    form.reset();
                    successText.textContent = data.message || 'Thank you! Your message has been sent.';
                    success.hidden = false;
                    success.scrollIntoView({ block: 'nearest', behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
                    return;
                }

                if (response.status === 422 && data.errors) {
                    Object.entries(data.errors).forEach(([name, messages]) => setFieldError(name, messages[0]));
                    errorText.textContent = 'Please fix the highlighted fields and try again.';
                    const firstInvalid = $('[aria-invalid="true"]', form);
                    firstInvalid?.focus();
                } else if (response.status === 419) {
                    errorText.textContent = 'Your session expired. Please refresh the page and try again.';
                } else if (response.status === 429) {
                    errorText.textContent = 'Too many attempts. Please wait a minute and try again.';
                } else {
                    errorText.textContent = 'Something went wrong on our side. Please try again or email us directly.';
                }
                errorBox.hidden = false;
            } catch (error) {
                errorText.textContent = 'We could not reach the server. Check your connection and try again.';
                errorBox.hidden = false;
            } finally {
                form.classList.remove('is-loading');
                if (submitLabel) submitLabel.textContent = defaultLabel;
            }
        });
    }

    /* Boot -------------------------------------------------------------- */
    const init = () => {
        initScrollState();
        initMobileNav();
        initSmoothScroll();
        initActiveNav();
        initEntrance();
        initReveal();
        initCounters();
        initParallax();
        initCardGlow();
        initWorkFilter();
        initProcess();
        initSlider();
        initContactForm();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
