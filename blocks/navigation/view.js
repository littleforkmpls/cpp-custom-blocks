(function () {
    const MQ = window.matchMedia('(max-width: 1100px)');

    document.querySelectorAll('[data-cpp-nav]').forEach((root) => {
        const openBtn = root.querySelector('.cpp-nav__open');
        const drawer = root.querySelector('.cpp-nav__drawer');
        const desktop = root.querySelector('.cpp-nav__desktop');

        /* ---------- Submenus (desktop dropdowns and drawer accordions) ---------- */

        const panelFor = (btn) => document.getElementById(btn.getAttribute('aria-controls'));

        const setSub = (btn, state) => {
            btn.setAttribute('aria-expanded', String(state));
            panelFor(btn).classList.toggle('is-open', state);
        };

        const openDesktopToggles = () => (
            desktop ? desktop.querySelectorAll('.cpp-nav__sub-toggle[aria-expanded="true"]') : []
        );

        const closeDesktop = (except) => {
            openDesktopToggles().forEach((btn) => {
                if (btn === except) {
                    return;
                }
                if (except && btn.parentElement.contains(except)) {
                    return; // keep ancestors open
                }
                setSub(btn, false);
            });
        };

        root.querySelectorAll('.cpp-nav__sub-toggle').forEach((btn) => {
            btn.addEventListener('click', () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';

                if (!expanded && desktop && desktop.contains(btn)) {
                    closeDesktop(btn);
                }

                setSub(btn, !expanded);
            });
        });

        if (desktop) {
            document.addEventListener('click', (e) => {
                if (!desktop.contains(e.target)) {
                    closeDesktop();
                }
            });

            // Close each dropdown as soon as focus leaves its own menu item.
            desktop.addEventListener('focusout', (e) => {
                openDesktopToggles().forEach((btn) => {
                    if (!btn.parentElement.contains(e.relatedTarget)) {
                        setSub(btn, false);
                    }
                });
            });

            desktop.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') {
                    return;
                }

                const item = e.target.closest('.cpp-nav__item.has-children');
                const toggle = item && item.querySelector(':scope > .cpp-nav__sub-toggle[aria-expanded="true"]');

                if (toggle) {
                    setSub(toggle, false);
                    toggle.focus();
                }
            });
        }

        /* ---------- Drawer ---------- */

        if (!openBtn || !drawer) {
            return;
        }

        const isVisible = (el) => el.getClientRects().length > 0 && getComputedStyle(el).visibility !== 'hidden';

        const focusables = () => Array.from(drawer.querySelectorAll('a[href], button:not([disabled])')).filter(isVisible);

        const open = (e) => {
            root.classList.add('is-open');
            openBtn.setAttribute('aria-expanded', 'true');
            document.documentElement.classList.add('cpp-nav-lock');

            // Keyboard (Enter/Space) reports detail 0: jump to the first link.
            // Tap or click: focus the panel itself, so no focus ring shows.
            const viaKeyboard = e && e.detail === 0;
            const target = viaKeyboard
                ? drawer.querySelector('.cpp-nav__drawer-body a[href]') || drawer.querySelector('.cpp-nav__close')
                : drawer;

            requestAnimationFrame(() => target && target.focus());
        };

        const close = (returnFocus = true) => {
            if (!root.classList.contains('is-open')) {
                return;
            }

            root.classList.remove('is-open');
            openBtn.setAttribute('aria-expanded', 'false');
            document.documentElement.classList.remove('cpp-nav-lock');

            if (returnFocus) {
                openBtn.focus();
            }
        };

        openBtn.addEventListener('click', open);

        root.querySelectorAll('[data-cpp-nav-close]').forEach((el) => {
            el.addEventListener('click', () => close());
        });

        drawer.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                e.preventDefault();
                close();
                return;
            }

            if (e.key !== 'Tab') {
                return;
            }

            const items = focusables();

            if (!items.length) {
                return;
            }

            const first = items[0];
            const last = items[items.length - 1];

            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        });

        MQ.addEventListener('change', (e) => {
            if (!e.matches) {
                close(false);
            }
        });
    });
})();
