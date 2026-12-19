(() => {
    if (!window.IntersectionObserver || !window.matchMedia) return;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reduced.matches) return;

    const targets = [
        '#platformMessage', '.section-intro', '[data-carousel-item]', '.campaigns-directory-action',
        '#publishedImpact .impact-banner-content > div', '#publishedImpact img', '.fade-up', 'footer .row',
        '#pageHeader .header-title', '#pageHeader .header-subtitle', '.campaign-grid .case-card',
        '.completion-panel', '.suggestions h2', '.formal-report-header', '.formal-impact', '.report-table',
        '.campaign-details .campaign-story', '.campaign-details .campaign-totals', '.donation-activity',
        '#casesSection article.col-lg-8', '#casesSection aside.col-lg-4',
    ];
    const threshold = 0.12;
    const seen = new WeakSet();
    let observer, additions;

    function finish(element) {
        element.removeAttribute('data-reveal');
        element.style.removeProperty('--reveal-delay');
    }

    function stop() {
        observer?.disconnect();
        additions?.disconnect();
        document.querySelectorAll('[data-reveal]').forEach(finish);
    }

    function reveal(entries) {
        const groups = new Map();
        for (const { target, isIntersecting, intersectionRatio, boundingClientRect, rootBounds } of entries) {
            if (seen.has(target)) continue;
            // A long campaign story may never reach 12% visibility on a small screen.
            const oversized = rootBounds && boundingClientRect.height * threshold > rootBounds.height;
            if (!oversized && (!isIntersecting || intersectionRatio < threshold) && !target.matches(':focus-within')) {
                target.dataset.reveal = 'waiting';
                continue;
            }

            seen.add(target);
            observer.unobserve(target);
            // Never hide content already visible on first paint or a restored scroll position.
            if (oversized) finish(target);
            if (!target.dataset.reveal) continue;
            const parent = target.parentElement;
            const index = groups.get(parent) || 0;
            groups.set(parent, index + 1);
            target.style.setProperty('--reveal-delay', index * 90 + 'ms');
            target.dataset.reveal = 'entering';
            // Also clean up if a carousel hides the card during its transition.
            const duration = Number(target.dataset.revealDuration) || 680;
            window.setTimeout(() => finish(target), duration + 70 + index * 90);
        }
    }

    try {
        observer = new IntersectionObserver(entries => {
            try { reveal(entries); } catch { stop(); }
        }, { threshold });
        document.addEventListener('focusin', event => {
            const target = event.target.closest('[data-reveal]');
            if (!target) return;
            seen.add(target);
            observer.unobserve(target);
            finish(target);
        });
        reduced.addEventListener('change', stop, { once: true });
        document.querySelectorAll(targets.join(',')).forEach(element => {
            // The verse also enters once when already in view beneath the hero.
            if (element.id === 'platformMessage') element.dataset.reveal = 'waiting';
            observer.observe(element);
        });

        // Observe only direct additions to the two batch tracks.
        if (window.MutationObserver) {
            additions = new MutationObserver(records => {
                for (const record of records) {
                    for (const card of record.addedNodes) {
                        if (!card.matches?.('[data-carousel-item]') || seen.has(card)) continue;
                        observer.observe(card);
                        card.dataset.reveal = 'waiting';
                    }
                }
            });
            document.querySelectorAll('[data-carousel-track]').forEach(track => {
                additions.observe(track, { childList: true });
            });
        }
    } catch {
        stop();
    }
})();
