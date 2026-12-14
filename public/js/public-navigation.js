(() => {
    const menu = document.getElementById('navMain');
    if (!menu) return;

    const indicator = menu.querySelector('.public-nav-indicator');
    const links = [...menu.querySelectorAll('[data-nav-target]')];

    function updateIndicator() {
        const hash = window.location.hash;
        const active = links.find(link => link.dataset.navTarget === hash);
        for (const link of links) {
            if (link === active) link.setAttribute('aria-current', hash ? 'location' : 'page');
            else link.removeAttribute('aria-current');
        }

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

    updateIndicator();
    window.addEventListener('hashchange', updateIndicator);
    window.addEventListener('resize', updateIndicator);
    menu.addEventListener('shown.bs.collapse', updateIndicator);
    document.fonts?.ready.then(updateIndicator);

    if (typeof ResizeObserver === 'function') {
        const observer = new ResizeObserver(updateIndicator);
        observer.observe(menu);
        links.forEach(link => observer.observe(link));
    }
})();
