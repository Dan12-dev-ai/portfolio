/* ==========================================================================
   Daniel Degu Demelash — Portfolio
   Vanilla JavaScript interactions: navigation, reveal, filters, project
   details, experience accordion, testimonial carousel, contact form,
   scroll-to-top.
   ========================================================================== */

const $ = (selector, scope = document) => scope.querySelector(selector);
const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));
const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* --------------------------------------------------------------------------
   1. Header state
   -------------------------------------------------------------------------- */
function initHeader() {
    const header = $('[data-site-header]');
    if (!header) return;

    const update = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* --------------------------------------------------------------------------
   2. Mobile navigation
   -------------------------------------------------------------------------- */
function initNav() {
    const toggle = $('[data-nav-toggle]');
    const nav = $('[data-site-nav]');
    if (!toggle || !nav) return;

    const backdrop = $('.nav-backdrop');
    const setOpen = (open) => {
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('nav-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.querySelector('.visually-hidden').textContent = open ? 'Close menu' : 'Open menu';
        if (open) {
            const firstLink = $('a', nav);
            if (firstLink) setTimeout(() => firstLink.focus(), 60);
        }
    };
    const isOpen = () => nav.classList.contains('is-open');

    toggle.addEventListener('click', () => setOpen(!isOpen()));

    if (backdrop) {
        backdrop.addEventListener('click', () => setOpen(false));
    }

    nav.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (link) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 860 && isOpen()) setOpen(false);
    });
}

/* --------------------------------------------------------------------------
   3. Scrollspy for homepage sections
   -------------------------------------------------------------------------- */
function initScrollSpy() {
    if (document.body.classList.contains('page-about') || document.body.classList.contains('page-contact')) {
        return;
    }

    const allLinks = $$('.nav-link');
    const links = allLinks.filter((link) => link.dataset.navSection);
    if (!links.length || !('IntersectionObserver' in window)) return;

    const sections = links
        .map((link) => ({ link, section: document.getElementById(link.dataset.navSection) }))
        .filter((entry) => entry.section);
    if (!sections.length) return;

    const setCurrent = (activeLink) => {
        allLinks.forEach((link) => {
            const isActive = link === activeLink;
            link.classList.toggle('is-current', isActive);
            link.classList.toggle('is-active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const match = sections.find((item) => item.section === entry.target);
                if (match) setCurrent(match.link);
            });
        },
        { rootMargin: '-38% 0px -50% 0px', threshold: 0 }
    );

    sections.forEach((item) => observer.observe(item.section));
    if (window.scrollY < 40) setCurrent(links[0]);
}

/* --------------------------------------------------------------------------
   4. Reveal on scroll
   -------------------------------------------------------------------------- */
function initReveal() {
    const items = $$('.reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window) || prefersReducedMotion()) {
        items.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.06 }
    );

    items.forEach((item) => observer.observe(item));
}

/* --------------------------------------------------------------------------
   5. Project filtering
   -------------------------------------------------------------------------- */
function initProjectFilters() {
    const buttons = $$('[data-filter]');
    const cards = $$('[data-project-card]');
    const emptyState = $('[data-projects-empty]');
    if (!buttons.length || !cards.length) return;

    let current = 'all';
    let busy = false;

    const applyFilter = (filter) => {
        if (busy || filter === current) return;
        busy = true;
        current = filter;

        buttons.forEach((button) => {
            const isActive = button.dataset.filter === filter;
            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        let visibleCount = 0;
        const outgoing = [];

        cards.forEach((card) => {
            const categories = (card.dataset.categories || '').split(/\s+/).filter(Boolean);
            const matches = filter === 'all' || categories.includes(filter);
            const isHidden = card.classList.contains('is-hidden');

            if (matches) {
                visibleCount += 1;
                if (isHidden) {
                    card.classList.remove('is-hidden');
                    card.classList.add('is-filtering-out');
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => card.classList.remove('is-filtering-out'));
                    });
                }
            } else if (!isHidden) {
                card.classList.add('is-filtering-out');
                outgoing.push(card);
            }
        });

        window.setTimeout(() => {
            outgoing.forEach((card) => {
                card.classList.add('is-hidden');
                card.classList.remove('is-filtering-out');
            });
            if (emptyState) {
                emptyState.hidden = visibleCount !== 0;
            }
            busy = false;
        }, 220);
    };

    buttons.forEach((button) => {
        button.setAttribute('aria-pressed', button.dataset.filter === current ? 'true' : 'false');
        button.addEventListener('click', () => applyFilter(button.dataset.filter));
    });
}

/* --------------------------------------------------------------------------
   6. Project detail dialog
   -------------------------------------------------------------------------- */
function initProjectModal() {
    const dialog = $('[data-project-modal]');
    const dataNode = $('#projects-data');
    if (!dialog || !dataNode) return;

    let projects = [];
    try {
        projects = JSON.parse(dataNode.textContent || '[]');
    } catch (error) {
        projects = [];
    }
    const byId = new Map(projects.map((project) => [project.id, project]));

    const els = {
        cover: $('[data-modal-cover]', dialog),
        category: $('[data-modal-category]', dialog),
        status: $('[data-modal-status]', dialog),
        title: $('[data-modal-title]', dialog),
        role: $('[data-modal-role]', dialog),
        details: $('[data-modal-details]', dialog),
        stack: $('[data-modal-stack]', dialog),
        actions: $('[data-modal-actions]', dialog),
        close: $$('[data-modal-close]', dialog),
    };

    let opener = null;

    const openProject = (id, trigger) => {
        const project = byId.get(id);
        if (!project) return;

        opener = trigger || null;
        els.cover.src = project.image;
        els.cover.alt = project.name + ' cover image';
        els.category.textContent = project.category || '';
        els.status.textContent = project.status || '';
        els.title.textContent = project.name || '';
        els.role.textContent = project.role ? 'Role: ' + project.role : '';
        els.details.textContent = project.details || project.description || '';

        els.stack.textContent = '';
        (project.stack || []).forEach((item) => {
            const chip = document.createElement('span');
            chip.className = 'skill-chip';
            chip.textContent = item;
            els.stack.appendChild(chip);
        });

        els.actions.textContent = '';
        if (project.link) {
            const link = document.createElement('a');
            link.className = 'btn btn--purple btn--sm';
            link.href = project.link;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.textContent = project.link_label || 'Open project';
            const arrow = document.createElement('span');
            arrow.setAttribute('aria-hidden', 'true');
            arrow.textContent = '↗';
            link.appendChild(document.createTextNode(' '));
            link.appendChild(arrow);
            els.actions.appendChild(link);
        } else {
            const note = document.createElement('p');
            note.className = 'modal-role';
            note.textContent = 'No public link yet. This work is in progress.';
            els.actions.appendChild(note);
        }

        document.body.classList.add('modal-open');
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }
        const closeBtn = els.close[0];
        if (closeBtn) closeBtn.focus();
    };

    const closeModal = () => {
        if (typeof dialog.close === 'function' && dialog.open) {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
        }
        document.body.classList.remove('modal-open');
        if (opener) opener.focus();
    };

    $$('[data-project-open]').forEach((button) => {
        button.addEventListener('click', () => openProject(button.dataset.projectOpen, button));
    });

    els.close.forEach((button) => button.addEventListener('click', closeModal));

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) closeModal();
    });

    dialog.addEventListener('close', () => {
        document.body.classList.remove('modal-open');
    });
}

/* --------------------------------------------------------------------------
   7. Experience accordion
   -------------------------------------------------------------------------- */
function initExperience() {
    const triggers = $$('[data-exp-toggle]');
    if (!triggers.length) return;

    triggers.forEach((trigger) => {
        const item = trigger.closest('.exp-item');
        const panel = item ? $('.exp-panel-inner', item) : null;
        if (!item || !panel) return;

        const sync = () => {
            const open = item.classList.contains('is-open');
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                panel.removeAttribute('inert');
            } else {
                panel.setAttribute('inert', '');
            }
        };

        trigger.addEventListener('click', () => {
            const willOpen = !item.classList.contains('is-open');
            // Close any other open item (single-open accordion)
            triggers.forEach((other) => {
                if (other === trigger) return;
                const otherItem = other.closest('.exp-item');
                if (!otherItem) return;
                otherItem.classList.remove('is-open');
                other.setAttribute('aria-expanded', 'false');
                const otherPanel = $('.exp-panel-inner', otherItem);
                if (otherPanel) otherPanel.setAttribute('inert', '');
            });
            item.classList.toggle('is-open', willOpen);
            sync();
        });

        sync();
    });
}

/* --------------------------------------------------------------------------
   8. Testimonial carousel (only present when testimonials exist)
   -------------------------------------------------------------------------- */
function initTestimonials() {
    const track = $('[data-testimonial-track]');
    if (!track) return;

    const prev = $('[data-testimonial-prev]');
    const next = $('[data-testimonial-next]');
    const step = () => {
        const tile = $('.testimonial-tile', track);
        if (!tile) return 320;
        const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || '16') || 16;
        return tile.getBoundingClientRect().width + gap;
    };

    if (prev) prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: prefersReducedMotion() ? 'auto' : 'smooth' }));
    if (next) next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: prefersReducedMotion() ? 'auto' : 'smooth' }));
}

/* --------------------------------------------------------------------------
   9. Contact form (fetch + graceful fallback)
   -------------------------------------------------------------------------- */
function initContactForm() {
    $$('[data-contact-form]').forEach((form) => {
        const status = $('[data-form-status]', form);
        const submit = $('button[type="submit"]', form);
        if (!status || !submit) return;

        const showStatus = (type, message, errors = []) => {
            status.classList.remove('is-success', 'is-error');
            status.classList.add('is-visible', type === 'success' ? 'is-success' : 'is-error');
            status.textContent = '';

            const para = document.createElement('p');
            para.textContent = message;
            status.appendChild(para);

            if (errors.length) {
                const list = document.createElement('ul');
                errors.forEach((error) => {
                    const li = document.createElement('li');
                    li.textContent = error;
                    list.appendChild(li);
                });
                status.appendChild(list);
            }
            status.focus({ preventScroll: false });
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const originalLabel = submit.innerHTML;
            submit.disabled = true;
            submit.textContent = 'Sending…';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });

                let data = null;
                try {
                    data = await response.json();
                } catch (error) {
                    data = null;
                }

                if (!data) {
                    throw new Error('Bad response');
                }

                if (response.ok && data.ok) {
                    showStatus('success', data.message || 'Thank you. Your message has been sent.');
                    form.reset();
                } else {
                    showStatus(
                        'error',
                        data.message || 'Your message could not be sent.',
                        Array.isArray(data.errors) ? data.errors : []
                    );
                }
            } catch (error) {
                // Network or server problem: fall back to a normal POST + redirect.
                submit.disabled = false;
                submit.innerHTML = originalLabel;
                HTMLFormElement.prototype.submit.call(form);
                return;
            }

            submit.disabled = false;
            submit.innerHTML = originalLabel;
        });
    });
}

/* --------------------------------------------------------------------------
   10. Scroll-to-top
   -------------------------------------------------------------------------- */
function initScrollTop() {
    const button = $('.scroll-top');
    const triggers = $$('[data-scroll-top]');

    const toTop = () => {
        window.scrollTo({ top: 0, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
    };

    if (button) {
        const update = () => {
            button.classList.toggle('is-visible', window.scrollY > 480);
        };
        update();
        window.addEventListener('scroll', update, { passive: true });
        button.addEventListener('click', toTop);
    }

    triggers.forEach((trigger) => {
        if (trigger === button) return;
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            toTop();
        });
    });
}

/* --------------------------------------------------------------------------
   Boot
   -------------------------------------------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initNav();
    initScrollSpy();
    initReveal();
    initProjectFilters();
    initProjectModal();
    initExperience();
    initTestimonials();
    initContactForm();
    initScrollTop();
});
