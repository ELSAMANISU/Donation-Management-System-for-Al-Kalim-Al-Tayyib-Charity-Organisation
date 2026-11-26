(() => {
    'use strict';
    document.querySelectorAll('[data-donation-entry]').forEach((form) => {
        const amount = form.querySelector('[name="amount"]');
        const presets = Array.from(form.querySelectorAll('[data-donation-amount]'));
        if (!amount) return;
        presets.forEach((button) => {
            button.addEventListener('click', () => {
                amount.value = button.dataset.donationAmount;
                presets.forEach((preset) => preset.setAttribute('aria-pressed', String(preset === button)));
                amount.focus();
            });
        });
        amount.addEventListener('input', () => {
            presets.forEach((preset) => preset.setAttribute('aria-pressed', 'false'));
        });
    });
})();
