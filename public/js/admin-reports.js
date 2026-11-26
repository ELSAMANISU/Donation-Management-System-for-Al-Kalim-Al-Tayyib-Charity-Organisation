(() => {
    const report = document.querySelector('[data-admin-reports]');
    const translations = JSON.parse(report.querySelector('[data-report-translations]').textContent);
    const root = document.documentElement;

    function applyLocale() {
        const locale = root.lang === 'ar' ? 'ar' : 'en';
        report.lang = locale;
        report.dir = locale === 'ar' ? 'rtl' : 'ltr';

        for (const label of report.querySelectorAll('[data-report-label]')) {
            label.textContent = translations[locale][label.dataset.reportLabel];
        }
        for (const name of report.querySelectorAll('[data-report-en][data-report-ar]')) {
            name.textContent = name.getAttribute('data-report-' + locale);
        }
        for (const option of report.querySelectorAll('[data-report-options] option')) {
            option.textContent = translations[locale][option.value];
        }
    }

    applyLocale();
    new MutationObserver(applyLocale).observe(root, { attributes: true, attributeFilter: ['lang'] });

    const tabList = report.querySelector('[data-report-tabs]');
    const tabs = Array.from(tabList.querySelectorAll('[data-report-tab]'));
    const panels = Array.from(report.querySelectorAll('[data-report-panel]'));
    const fragments = new Map(panels.map((panel, index) => ['#' + panel.id, index]));
    fragments.set('#report-category-data', 0);
    fragments.set('#report-campaign-data', 2);

    function selectTab(index) {
        tabs.forEach((tab, i) => {
            const selected = index === i;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[i].hidden = !selected;
        });
    }

    function restoreSection() {
        selectTab(fragments.get(location.hash) ?? 0);
        if (location.hash === '#report-category-data') {
            report.querySelector('#report-category-data').closest('details').open = true;
        }
    }

    tabList.setAttribute('role', 'tablist');
    tabs.forEach((tab, index) => {
        tab.setAttribute('role', 'tab');
        panels[index].setAttribute('role', 'tabpanel');
        panels[index].tabIndex = 0;

        tab.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (location.hash !== tab.hash) history.pushState(null, '', tab.hash);
            selectTab(index);
        });
    });

    tabList.addEventListener('keydown', (event) => {
        const current = tabs.indexOf(event.target);
        if (current === -1) return;
        const forward = report.dir === 'rtl' ? -1 : 1;
        const offsets = { ArrowRight: forward, ArrowLeft: -forward };
        let next;
        if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabs.length - 1;
        else if (event.key in offsets) next = (current + offsets[event.key] + tabs.length) % tabs.length;
        else if (event.key === ' ') {
            event.preventDefault();
            event.target.click();
            return;
        } else return;

        event.preventDefault();
        tabs[next].focus();
        tabs[next].click();
    });

    window.addEventListener('hashchange', restoreSection);
    restoreSection();
})();
