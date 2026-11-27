/**
 * Cross-fades stacked hero images on the home page (enhances CSS fallback when JS runs).
 */
export function initHeroSlideshow() {
    const root = document.querySelector('[data-hero-slideshow]');

    if (!root) {
        return;
    }

    const slides = [...root.querySelectorAll('[data-hero-slide]')];
    const dots = [...root.querySelectorAll('[data-hero-dot]')];
    const captionEl = root.querySelector('[data-hero-caption]');
    const captionTitleEl = root.querySelector('[data-hero-caption-title]');
    const captionTextEl = root.querySelector('[data-hero-caption-text]');

    if (slides.length <= 1) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.classList.add('home-hero--controlled');

    let index = 0;
    const intervalMs = 6500;
    let timer = null;

    const setActiveDot = () => {
        dots.forEach((dot, i) => {
            const on = i === index;
            const marker = dot.querySelector('[data-hero-dot-marker]');

            dot.setAttribute('aria-current', on ? 'true' : 'false');

            if (marker) {
                marker.classList.toggle('bg-white', on);
                marker.classList.toggle('bg-white/35', !on);
            }
        });
    };

    const show = (next) => {
        index = (next + slides.length) % slides.length;

        slides.forEach((el, i) => {
            const active = i === index;
            el.classList.toggle('opacity-100', active);
            el.classList.toggle('opacity-0', !active);
            el.classList.toggle('z-[1]', active);
            el.classList.toggle('z-0', !active);
        });

        setActiveDot();

        if (captionEl) {
            const title = slides[index].dataset.captionTitle || '';
            const text = slides[index].dataset.caption || '';

            if (captionTitleEl) {
                captionTitleEl.textContent = title;
                captionTitleEl.classList.toggle('hidden', title === '');
            }

            if (captionTextEl) {
                captionTextEl.textContent = text;
                captionTextEl.classList.toggle('mt-4', title !== '');
                captionTextEl.classList.toggle('mt-1.5', false);
            } else if (text) {
                captionEl.textContent = text;
            }
        }
    };

    const start = () => {
        if (reducedMotion || timer !== null) {
            return;
        }

        timer = window.setInterval(() => show(index + 1), intervalMs);
    };

    const stop = () => {
        if (timer === null) {
            return;
        }

        window.clearInterval(timer);
        timer = null;
    };

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            show(i);
            stop();
            start();
        });
    });

    show(0);
    start();

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
}