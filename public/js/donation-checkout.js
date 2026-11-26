(() => {
    const drawer = document.querySelector('[data-payment-drawer]');
    const trigger = document.querySelector('[data-drawer-open]');
    if (drawer && trigger && typeof drawer.showModal === 'function') {
        const close = drawer.querySelector('[data-drawer-close]');
        trigger.hidden = false;
        if (window.location.hash === '#change-method') {
            trigger.focus();
        }

        trigger.addEventListener('click', () => {
            drawer.showModal();
            document.documentElement.classList.add('checkout-scroll-lock');
            close.focus();
        });
        close.addEventListener('click', () => drawer.close());
        drawer.addEventListener('close', () => {
            document.documentElement.classList.remove('checkout-scroll-lock');
            trigger.focus();
        });
        drawer.addEventListener('cancel', (event) => {
            event.preventDefault();
            drawer.close();
        });
        drawer.addEventListener('click', (event) => {
            if (event.target !== drawer) return;
            const rect = drawer.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX >= rect.right
                || event.clientY < rect.top || event.clientY >= rect.bottom) {
                drawer.close();
            }
        });
        drawer.addEventListener('keydown', (event) => {
            if (event.key !== 'Tab') return;
            const controls = [...drawer.querySelectorAll('button, a[href]')];
            const first = controls[0];
            const last = controls[controls.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });
    }

    for (const image of document.querySelectorAll('[data-checkout-image]')) {
        const fallback = () => { image.hidden = true; };
        image.addEventListener('error', fallback);
        if (image.complete && image.naturalWidth === 0) fallback();
    }

    for (const form of document.querySelectorAll('[data-processing-form]')) {
        const button = form.querySelector('button[type="submit"]');
        const status = form.querySelector('[data-processing-status] > span');
        const fields = [...form.querySelectorAll('[data-card-field]')];
        let processing = false;
        if (fields.length) form.noValidate = true;

        form.addEventListener('submit', (event) => {
            if (processing) {
                event.preventDefault();
                return;
            }

            if (fields.length) {
                const testCards = form.dataset.testCards.split(',');
                const payload = [];
                let firstInvalid;
                for (const field of fields) {
                    const key = field.dataset.cardField;
                    const value = field.value.trim();
                    const card = key === 'card_number' ? testCards.find((test) => test === value.replaceAll(' ', '')) : undefined;
                    const fixture = field.dataset.fixture;
                    const valid = key === 'cardholder_name' ? value.length > 0
                        : key === 'card_number' ? Boolean(card) : value === fixture;
                    const error = document.getElementById(field.id + '-error');
                    error.textContent = valid ? '' : error.dataset.cardError;
                    if (valid) field.removeAttribute('aria-invalid');
                    else field.setAttribute('aria-invalid', 'true');
                    if (!valid) firstInvalid ??= field;
                    if (valid && (card || fixture)) payload.push([key, card || fixture]);
                }
                if (firstInvalid) {
                    event.preventDefault();
                    firstInvalid.focus();
                    return;
                }

                // Editable fields have no names. Only configured fictional values reach the POST.
                form.reset();
                for (const [key, value] of payload) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    input.dataset.fictionalPayload = '';
                    form.append(input);
                }
            }

            processing = true;
            button.disabled = true;
            status.hidden = false;
        });

        window.addEventListener('pageshow', () => {
            if (processing) {
                form.reset();
                form.querySelectorAll('[data-fictional-payload]').forEach((input) => input.remove());
            }
            processing = false;
            button.disabled = false;
            status.hidden = true;
        });
        button.disabled = false;
    }
})();
