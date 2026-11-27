import { initCountUp } from './count-up';
import { initTimeline } from './timeline';

/**
 * Scroll reveal and light page entrance. Disabled when prefers-reduced-motion.
 */
export function initMotion() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const main = document.getElementById('main');

    if (main) {
        main.classList.add('page-enter');
        if (reduceMotion) {
            main.classList.add('page-enter--done');
        } else {
            requestAnimationFrame(() => main.classList.add('page-enter--active'));
        }
    }

    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        group.querySelectorAll('[data-reveal]').forEach((element, index) => {
            if (!element.dataset.revealDelay) {
                element.dataset.revealDelay = String(index);
            }
        });
    });

    const revealTargets = [...document.querySelectorAll('[data-reveal]')];

    if (reduceMotion) {
        revealTargets.forEach((element) => element.classList.add('is-revealed'));
        if (main) {
            main.classList.add('page-enter--done');
        }
        initCountUp();
        initTimeline();

        return;
    }

    if (revealTargets.length === 0) {
        initCountUp();
        initTimeline();

        return;
    }

    revealTargets.forEach((element) => {
        const delay = Number(element.dataset.revealDelay ?? 0);
        if (delay > 0) {
            element.style.setProperty('--reveal-delay', `${delay * 75}ms`);
        }
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        },
        {
            root: null,
            rootMargin: '0px 0px -6% 0px',
            threshold: 0.12,
        },
    );

    revealTargets.forEach((element) => observer.observe(element));

    initCountUp();
    initTimeline();
}