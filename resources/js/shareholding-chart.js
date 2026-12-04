function easeOutQuart(progress) {
    return 1 - (1 - progress) ** 4;
}

const TRACK_COLOR = '#e7e5e4';
const SEGMENT_GAP = 0.45;

/**
 * @param {Array<{ color: string, percent: number }>} holdings
 * @param {number} filledPercent 0–100, filled clockwise from the top
 */
function buildConicGradient(holdings, filledPercent) {
    const stops = [];
    let cursor = 0;

    holdings.forEach((holding, index) => {
        const segmentStart = cursor;
        const segmentEnd = cursor + holding.percent;

        if (filledPercent <= segmentStart) {
            return;
        }

        const paintEnd = Math.min(segmentEnd, filledPercent);

        if (paintEnd > segmentStart) {
            const innerStart = segmentStart + (index === 0 ? 0 : SEGMENT_GAP / 2);
            const innerEnd =
                paintEnd - (paintEnd >= segmentEnd && index < holdings.length - 1 ? SEGMENT_GAP / 2 : 0);

            if (innerEnd > innerStart) {
                stops.push(`${holding.color} ${innerStart}% ${innerEnd}%`);
            }
        }

        if (filledPercent >= segmentEnd && index < holdings.length - 1) {
            stops.push(`#ffffff ${Math.max(segmentEnd - SEGMENT_GAP, segmentStart)}% ${segmentEnd}%`);
        }

        cursor = segmentEnd;
    });

    if (filledPercent < 100) {
        stops.push(`${TRACK_COLOR} ${Math.max(filledPercent, 0)}% 100%`);
    }

    return `conic-gradient(from -90deg, ${stops.join(', ')})`;
}

function animateDonut(donut, holdings) {
    const duration = 1600;
    const startAt = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - startAt) / duration, 1);
        const filled = easeOutQuart(progress) * 100;

        donut.style.background = buildConicGradient(holdings, filled);
        donut.style.transform = `scale(${0.94 + easeOutQuart(progress) * 0.06})`;

        if (progress < 1) {
            requestAnimationFrame(tick);
        } else {
            donut.style.transform = '';
        }
    };

    donut.style.background = buildConicGradient(holdings, 0);
    requestAnimationFrame(tick);
}

function animateBars(bars) {
    bars.forEach((bar, index) => {
        const target = Number(bar.dataset.percent);

        if (Number.isNaN(target)) {
            return;
        }

        const delay = index * 120;
        const duration = 900;

        bar.style.width = '0%';

        const startAt = performance.now() + delay;

        const tick = (now) => {
            if (now < startAt) {
                requestAnimationFrame(tick);

                return;
            }

            const progress = Math.min((now - startAt) / duration, 1);
            const width = easeOutQuart(progress) * target;

            bar.style.width = `${width}%`;

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    });
}

function setFinalState(root, holdings) {
    const donut = root.querySelector('[data-shareholding-donut]');

    if (donut) {
        donut.style.background = buildConicGradient(holdings, 100);
    }

    root.querySelectorAll('[data-shareholding-bar]').forEach((bar) => {
        const target = Number(bar.dataset.percent);

        if (!Number.isNaN(target)) {
            bar.style.width = `${target}%`;
        }
    });

    root.classList.add('is-animated');
}

function parseHoldings(root) {
    const dataEl = root.querySelector('[data-shareholding-data]');

    if (!dataEl) {
        return null;
    }

    try {
        return JSON.parse(dataEl.textContent);
    } catch {
        return null;
    }
}

function runAnimation(root, holdings) {
    const donut = root.querySelector('[data-shareholding-donut]');
    const bars = [...root.querySelectorAll('[data-shareholding-bar]')];

    root.classList.add('is-animated');

    if (donut) {
        animateDonut(donut, holdings);
    }

    if (bars.length > 0) {
        animateBars(bars);
    }
}

export function initShareholdingChart() {
    const roots = [...document.querySelectorAll('[data-shareholding-chart]')];

    if (roots.length === 0) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    roots.forEach((root) => {
        const holdings = parseHoldings(root);

        if (!holdings || holdings.length === 0) {
            return;
        }

        if (reduceMotion) {
            setFinalState(root, holdings);

            return;
        }

        const donut = root.querySelector('[data-shareholding-donut]');

        if (donut) {
            donut.style.background = buildConicGradient(holdings, 0);
        }

        root.querySelectorAll('[data-shareholding-bar]').forEach((bar) => {
            bar.style.width = '0%';
        });

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting || root.classList.contains('is-animated')) {
                        return;
                    }

                    runAnimation(root, holdings);
                    observer.unobserve(root);
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -10% 0px',
                threshold: 0.25,
            },
        );

        observer.observe(root);
    });
}