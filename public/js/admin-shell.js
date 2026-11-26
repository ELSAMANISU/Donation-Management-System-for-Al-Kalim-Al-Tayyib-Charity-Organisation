(() => {
    const shell = document.querySelector('[data-admin-shell]');
    const translations = JSON.parse(shell.querySelector('[data-admin-translations]').textContent);
    const root = document.documentElement;
    const labels = shell.querySelectorAll('[data-admin-label]');
    const language = shell.querySelector('.admin-language');
    const languageButtons = language.querySelectorAll('[data-admin-lang]');
    const publicLink = shell.querySelector('[data-admin-public]');
    const toggle = shell.querySelector('.admin-nav-toggle');
    const sidebar = shell.querySelector('#admin-navigation');
    const account = shell.querySelector('.admin-account');

    function applyLanguage(locale) {
        root.lang = locale;
        root.dir = locale === 'ar' ? 'rtl' : 'ltr';
        labels.forEach((label) => {
            label.textContent = translations[locale][label.dataset.adminLabel];
        });
        languageButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.adminLang === locale));
        });
        publicLink.href = translations.publicLinks[locale];
    }

    let locale = root.lang;
    try {
        const saved = localStorage.getItem('alkLang');
        if (saved === 'ar' || saved === 'en') locale = saved;
    } catch {
        // The configured locale still works when browser storage is unavailable.
    }
    applyLanguage(locale);
    language.hidden = false;
    languageButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selected = button.dataset.adminLang;
            applyLanguage(selected);
            try {
                localStorage.setItem('alkLang', selected);
            } catch {
                // Apply the choice to this page even when it cannot be saved.
            }
        });
    });

    toggle.hidden = false;
    shell.dataset.adminEnhanced = '';
    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!expanded));
        if (!expanded) sidebar.querySelector('a').focus();
    });

    function closeAccount() {
        account.open = false;
        account.querySelector('summary').focus();
    }

    document.addEventListener('click', (event) => {
        if (account.open && !account.contains(event.target)) {
            if (account.contains(document.activeElement)) closeAccount();
            else account.open = false;
        }
    });
    shell.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (account.open && account.contains(event.target)) {
            closeAccount();
        } else if (toggle.offsetWidth && toggle.getAttribute('aria-expanded') === 'true') {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        }
    });
})();
