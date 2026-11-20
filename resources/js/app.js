const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.getElementById('mobile-menu');

if (toggle && menu) {
    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.querySelector('.sr-only').textContent = open ? 'Close menu' : 'Open menu';
        toggle.querySelector('[data-menu-icon="open"]').classList.toggle('hidden', open);
        toggle.querySelector('[data-menu-icon="close"]').classList.toggle('hidden', !open);
    };

    toggle.addEventListener('click', () => setOpen(menu.classList.contains('hidden')));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
            setOpen(false);
            toggle.focus();
        }
    });

    window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });

    // Links to a section of the current page don't reload it, so close the menu ourselves.
    menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
}

document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
    const button = dropdown.querySelector('[data-dropdown-toggle]');

    const setOpen = (open) => {
        dropdown.toggleAttribute('data-open', open);
        button.setAttribute('aria-expanded', String(open));
    };

    button.addEventListener('click', () => setOpen(!dropdown.hasAttribute('data-open')));

    dropdown.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dropdown.hasAttribute('data-open')) {
            setOpen(false);
            button.focus();
        }
    });

    dropdown.addEventListener('focusout', (event) => {
        if (!dropdown.contains(event.relatedTarget)) setOpen(false);
    });

    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) setOpen(false);
    });

    dropdown.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
});
