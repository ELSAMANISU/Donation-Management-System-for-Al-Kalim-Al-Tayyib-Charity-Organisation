(() => {
    const menu = document.getElementById('navMain');
    if (!menu) return;

    const indicator = menu.querySelector('.public-nav-indicator');
    const links = [...menu.querySelectorAll('[data-nav-target]')];

    const sections = links.filter(link => link.dataset.navTarget.startsWith('#'))
        .map(link => [link, document.getElementById(link.dataset.navTarget.slice(1))])
        .filter(([, section]) => section);
    let preview = null;
    let current = null;

    function followHash() {
        const hash = window.location.hash;
        select(links.find(link => link.dataset.navTarget === hash));
    }

    function select(active) {
        current = active;
        for (const link of links) {
            if (link === active) link.setAttribute('aria-current', link.dataset.navTarget ? 'location' : 'page');
            else link.removeAttribute('aria-current');
        }
        updateIndicator();
    }

    function updateIndicator() {
        const active = preview || current;

        if (!active) {
            indicator.hidden = true;
            return;
        }

        const target = active.getBoundingClientRect();
        const bounds = menu.getBoundingClientRect();
        indicator.hidden = target.width === 0;
        indicator.style.setProperty('--indicator-x', `${target.left - bounds.left}px`);
        indicator.style.setProperty('--indicator-y', `${target.top - bounds.top}px`);
        indicator.style.setProperty('--indicator-width', `${target.width}px`);
        indicator.style.setProperty('--indicator-height', `${target.height}px`);
    }

    // Preview without changing the page's actual aria-current selection.
    function previewLink(target) {
        const link = target?.closest?.('[data-nav-target]');
        const next = links.includes(link) ? link : null;
        if (preview === next) return;
        preview = next;
        updateIndicator();
    }
    menu.addEventListener('pointerover', event => {
        if (event.pointerType === 'mouse') previewLink(event.target);
    });
    menu.addEventListener('pointerleave', () => previewLink(null));
    menu.addEventListener('focusin', event => previewLink(event.target));
    menu.addEventListener('focusout', event => previewLink(event.relatedTarget));

    followHash();
    window.addEventListener('hashchange', followHash);
    if (sections.length) {
        let scheduled = false;
        window.addEventListener('scroll', () => {
            if (scheduled) return;
            scheduled = true;
            requestAnimationFrame(() => {
                scheduled = false;
                // DOM order differs from link order. Use the nearest visible section.
                const marker = window.innerHeight * .25;
                let active = links[0];
                let nearest = -Infinity;
                for (const [link, section] of sections) {
                    const { top } = section.getBoundingClientRect();
                    if (top <= marker && top > nearest) {
                        active = link;
                        nearest = top;
                    }
                }
                if (menu.getBoundingClientRect().bottom <= 0) preview = null;
                if (current !== active) select(active);
            });
        }, { passive: true });
    }
    window.addEventListener('resize', updateIndicator);
    menu.addEventListener('shown.bs.collapse', updateIndicator);
    document.fonts?.ready.then(updateIndicator);

    if (typeof ResizeObserver === 'function') {
        const observer = new ResizeObserver(updateIndicator);
        observer.observe(menu);
        links.forEach(link => observer.observe(link));
    }
})();
