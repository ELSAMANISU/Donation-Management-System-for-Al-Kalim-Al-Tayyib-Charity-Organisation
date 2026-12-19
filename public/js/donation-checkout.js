(() => {
    const image = document.querySelector('[data-checkout-image]');
    if (image) {
        image.addEventListener('error', () => { image.hidden = true; });
        if (image.complete && !image.naturalWidth) image.hidden = true;
    }

    const form = document.querySelector('[data-processing-form]');
    if (!form) return;
    const button = form.querySelector('button');
    const fields = [...document.querySelectorAll('[data-card-field]')];
    const brand = document.querySelector('[data-brand] i');
    const error = document.querySelector('#card-error');
    const panel = document.querySelector('.bank');
    let processing = false;
    let attempted = false;

    function valid(field) {
        const value = field.value;
        switch (field.id) {
            case 'card_number': return /^\d{16}$/.test(value.replaceAll(' ', ''));
            case 'cardholder_name': return value.trim().length > 0;
            case 'cvv': return /^\d{3}$/.test(value);
            case 'expiry': {
                if (!/^(0[1-9]|1[012])\/\d{2}$/.test(value)) return false;
                const [month, year] = value.split('/').map(Number);
                return new Date(2000 + year, month, 1) > new Date();
            }
            default: return false;
        }
    }

    function validate() {
        let first;
        for (const field of fields) {
            const invalid = !valid(field);
            field.setAttribute('aria-invalid', String(invalid));
            if (invalid) first ??= field;
        }
        error.textContent = first?.dataset.error ?? '';
        return first;
    }

    function format(field) {
        const number = field.id === 'card_number';
        if (!number && field.id !== 'expiry') return;
        const raw = field.value;
        const digits = number ? raw.replaceAll(' ', '') : raw.replace('/', '');
        if (number) {
            brand.className = /^4\d*$/.test(digits) ? 'visa'
                : /^(5[1-5]|222[1-9]|22[3-9]\d|2[3-6]\d\d|27[01]\d|2720)\d*$/.test(digits) ? 'master' : 'generic';
            brand.textContent = brand.className === 'visa' ? 'Visa' : '';
        }
        // Preserve every invalid character and excess digit for validation.
        if (number ? !/^\d{0,16}$/.test(digits) : !/^(?:\d{0,4}|\d{2}\/\d{0,2})$/.test(raw)) return;
        const offset = field.selectionStart;
        const before = raw.slice(0, offset).replace(/\D/g, '').length;
        const formatted = number ? digits.replace(/(\d{4})(?=\d)/g, '$1 ')
            : digits.replace(/^(\d\d)(\d)/, '$1/$2');
        if (raw === formatted || (!number && /^\d\d\/$/.test(raw))) return;
        field.value = formatted;
        const caret = before + (number ? Math.floor(Math.max(0, before - 1) / 4) : Number(before > 2));
        field.setSelectionRange(caret, caret);
    }

    for (const field of fields) {
        field.addEventListener('input', () => {
            format(field);
            if (attempted) validate();
        });
        field.addEventListener('keydown', event => {
            if (event.key === 'Enter' && !event.isComposing) {
                event.preventDefault();
                form.requestSubmit();
            }
        });
    }

    function clearFields() {
        for (const field of fields) {
            field.value = '';
            field.removeAttribute('aria-invalid');
        }
        brand.className = 'generic';
        brand.textContent = '';
        attempted = false;
    }

    function busy(active) {
        processing = active;
        button.disabled = active;
        button.firstElementChild.hidden = active;
        button.querySelector('[data-processing-status]').hidden = !active;
        document.querySelector('.checkout-cancel').disabled = active;
    }

    form.addEventListener('submit', event => {
        if (processing) return event.preventDefault();
        attempted = true;
        const first = validate();
        if (first || fields.length !== 4) {
            event.preventDefault();
            panel.open = true;
            first?.focus();
            return;
        }
        clearFields();
        busy(true);
    });
    window.addEventListener('pagehide', clearFields);
    window.addEventListener('pageshow', event => {
        if (event.persisted) busy(false);
    });
    busy(false);
})();
