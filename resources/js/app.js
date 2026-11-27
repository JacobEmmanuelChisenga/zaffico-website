import { initHeroSlideshow } from './hero-slideshow';
import { initMotion } from './motion';

document.documentElement.classList.add('js');

initMotion();

const runAfterDomReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

runAfterDomReady(() => initHeroSlideshow());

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

const memberDialog = document.getElementById('member-dialog');

if (memberDialog) {
    const photo = document.getElementById('member-dialog-photo');
    const name = document.getElementById('member-dialog-name');
    const position = document.getElementById('member-dialog-position');
    const text = document.getElementById('member-dialog-text');

    const openMember = (card) => {
        const bio = card.querySelector('[data-member-bio]');
        if (!bio) return;

        photo.replaceChildren(bio.content.querySelector('[data-member-photo]').cloneNode(true));
        name.replaceChildren(bio.content.querySelector('[data-member-name]').cloneNode(true));
        position.replaceChildren(bio.content.querySelector('[data-member-position]').cloneNode(true));
        text.replaceChildren(...bio.content.querySelector('[data-member-text]').cloneNode(true).childNodes);
        memberDialog.showModal();
    };

    document.querySelectorAll('[data-member-open]').forEach((card) => {
        card.addEventListener('click', () => openMember(card));
        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openMember(card);
            }
        });
    });

    memberDialog.querySelector('[data-member-close]').addEventListener('click', () => memberDialog.close());

    memberDialog.addEventListener('click', (event) => {
        if (event.target === memberDialog) memberDialog.close();
    });
}

const galleryDialog = document.getElementById('gallery-lightbox');
const galleryDataEl = document.getElementById('gallery-lightbox-data');

if (galleryDialog && galleryDataEl) {
    const slides = JSON.parse(galleryDataEl.textContent);
    const imageEl = galleryDialog.querySelector('[data-gallery-image]');
    const captionEl = galleryDialog.querySelector('[data-gallery-caption]');
    let index = 0;

    const showSlide = (nextIndex) => {
        index = (nextIndex + slides.length) % slides.length;
        const slide = slides[index];
        imageEl.src = slide.url;
        imageEl.alt = slide.caption || 'Gallery image';
        captionEl.textContent = slide.caption || '';
        captionEl.classList.toggle('hidden', !slide.caption);
    };

    const openGallery = (startIndex) => {
        showSlide(startIndex);
        galleryDialog.showModal();
    };

    document.querySelectorAll('[data-gallery-open]').forEach((button) => {
        button.addEventListener('click', () => openGallery(Number(button.dataset.galleryIndex)));
    });

    galleryDialog.querySelector('[data-gallery-close]').addEventListener('click', () => galleryDialog.close());

    galleryDialog.querySelector('[data-gallery-prev]').addEventListener('click', () => showSlide(index - 1));
    galleryDialog.querySelector('[data-gallery-next]').addEventListener('click', () => showSlide(index + 1));

    galleryDialog.addEventListener('click', (event) => {
        if (event.target === galleryDialog) galleryDialog.close();
    });

    galleryDialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') showSlide(index - 1);
        if (event.key === 'ArrowRight') showSlide(index + 1);
        if (event.key === 'Escape') galleryDialog.close();
    });

    let touchStartX = 0;
    galleryDialog.addEventListener(
        'touchstart',
        (event) => {
            touchStartX = event.changedTouches[0].screenX;
        },
        { passive: true },
    );
    galleryDialog.addEventListener(
        'touchend',
        (event) => {
            const delta = event.changedTouches[0].screenX - touchStartX;
            if (Math.abs(delta) > 48) {
                showSlide(index + (delta < 0 ? 1 : -1));
            }
        },
        { passive: true },
    );
}

