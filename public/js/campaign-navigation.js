(() => {
    const toggle = document.querySelector('#mainNav .navbar-toggler');
    if (toggle && !window.bootstrap?.Collapse) {
        const menu = document.getElementById('navMain');
        toggle.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', String(menu.classList.toggle('show')));
        });
    }

    const back = document.querySelector('.campaign-back');
    if (!back || !document.referrer) return;
    const previous = new URL(document.referrer);
    if (previous.origin !== location.origin) return;

    // Walk up the browsing hierarchy only. Never replay a payment or arbitrary URL.
    const directory = /^\/(en|ar)\/cases$/;
    if (directory.test(location.pathname)) return;
    if (/^\/(en|ar)?$/.test(previous.pathname)) {
        back.href = previous.pathname + '#donationCases';
    } else if (directory.test(previous.pathname)) {
        const destination = new URL(previous.pathname, location.origin);
        const allowed = {
            status: /^(active|completed)$/,
            category: /^[a-z0-9]+(-[a-z0-9]+)*$/,
            page: /^[1-9]\d*$/,
        };
        for (const [key, pattern] of Object.entries(allowed)) {
            const value = previous.searchParams.get(key);
            if (value && pattern.test(value)) destination.searchParams.set(key, value);
        }
        back.href = destination.href;
    } else if (location.pathname === previous.pathname + '/impact'
        && /^\/(en|ar)\/cases\/[a-z0-9-]+$/.test(previous.pathname)) {
        back.href = previous.pathname;
    }
})();
