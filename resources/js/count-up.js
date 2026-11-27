const numberFormatter = new Intl.NumberFormat('en-US');

function formatCount(value, suffix) {
    return `${numberFormatter.format(value)}${suffix}`;
}

function easeOutQuart(progress) {
    return 1 - (1 - progress) ** 4;
}

function animateCount(element) {
    const target = Number(element.dataset.countTarget);
    const suffix = element.dataset.countSuffix ?? '';
    const display = element.querySelector('[data-count-display]');

    if (!display || Number.isNaN(target)) {
        return;
    }

    const duration = 1400;
    const delay = Number(element.dataset.countDelay ?? 0) * 130;
    const startAt = performance.now() + delay;

    const tick = (now) => {
        if (now < startAt) {
            requestAnimationFrame(tick);

            return;
        }

        const progress = Math.min((now - startAt) / duration, 1);
        const value = Math.round(easeOutQuart(progress) * target);

        display.textContent = formatCount(value, suffix);

        if (progress < 1) {
            requestAnimationFrame(tick);
        } else {
            element.classList.add('is-counted');
        }
    };

    display.textContent = formatCount(0, suffix);
    requestAnimationFrame(tick);
}

export function initCountUp() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const elements = [...document.querySelectorAll('[data-count-up]')];

    if (elements.length === 0) {
        return;
    }

    if (reduceMotion) {
        elements.forEach((element) => {
            const target = Number(element.dataset.countTarget);
            const suffix = element.dataset.countSuffix ?? '';
            const display = element.querySelector('[data-count-display]');

            if (display && !Number.isNaN(target)) {
                display.textContent = formatCount(target, suffix);
            }

            element.classList.add('is-counted');
        });

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting || entry.target.classList.contains('is-counted')) {
                    return;
                }

                animateCount(entry.target);
                observer.unobserve(entry.target);
            });
        },
        {
            root: null,
            rootMargin: '0px 0px -8% 0px',
            threshold: 0.2,
        },
    );

    elements.forEach((element) => observer.observe(element));
}