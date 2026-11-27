let scrollScheduled = false;

function updateTimelineProgress(timeline) {
    const progress = timeline.querySelector('[data-timeline-progress]');

    if (!progress) {
        return;
    }

    const rect = timeline.getBoundingClientRect();
    const timelineHeight = rect.height;

    if (timelineHeight <= 0) {
        return;
    }

    const viewportAnchor = window.scrollY + window.innerHeight * 0.55;
    const timelineTop = window.scrollY + rect.top;
    const ratio = Math.min(Math.max((viewportAnchor - timelineTop) / timelineHeight, 0), 1);

    progress.style.transform = `scaleY(${ratio})`;
}

function scheduleTimelineProgress(timelines) {
    if (scrollScheduled) {
        return;
    }

    scrollScheduled = true;

    requestAnimationFrame(() => {
        scrollScheduled = false;
        timelines.forEach(updateTimelineProgress);
    });
}

export function initTimeline() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const timelines = [...document.querySelectorAll('[data-timeline]')];

    if (timelines.length === 0) {
        return;
    }

    timelines.forEach((timeline) => {
        const items = [...timeline.querySelectorAll('[data-timeline-item]')];

        if (reduceMotion) {
            const progress = timeline.querySelector('[data-timeline-progress]');
            if (progress) {
                progress.style.transform = 'scaleY(1)';
            }

            items.forEach((item) => item.classList.add('is-timeline-visible'));

            return;
        }

        const itemObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-timeline-visible');
                    itemObserver.unobserve(entry.target);
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -8% 0px',
                threshold: 0.12,
            },
        );

        items.forEach((item) => itemObserver.observe(item));

        updateTimelineProgress(timeline);
    });

    if (reduceMotion) {
        return;
    }

    const onScroll = () => scheduleTimelineProgress(timelines);

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
}