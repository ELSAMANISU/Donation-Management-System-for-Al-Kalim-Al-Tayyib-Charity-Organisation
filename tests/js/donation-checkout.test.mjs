import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import { runInNewContext } from 'node:vm';

const script = readFileSync(new URL('../../public/js/donation-checkout.js', import.meta.url), 'utf8');

function setup() {
    const document = { activeElement: null };
    const element = (properties = {}) => {
        const listeners = new Map();
        return {
            addEventListener: (event, listener) => listeners.set(event, listener),
            fire(event, data = {}) {
                const payload = { target: this, preventDefault() { this.prevented = true; }, ...data };
                listeners.get(event)?.(payload);
                return payload;
            },
            focus() { document.activeElement = this; },
            ...properties,
        };
    };
    const trigger = element({ hidden: true });
    const close = element();
    const card = element();
    const wallet = element();
    const drawer = element({
        querySelector: () => close,
        querySelectorAll: () => [close, card, wallet],
        showModal() { this.open = true; },
        close() { this.open = false; this.fire('close'); },
        getBoundingClientRect: () => ({ left: 500, right: 900, top: 0, bottom: 600 }),
    });
    const button = element({ disabled: true });
    const status = element({ hidden: true });
    const payload = [];
    const makeField = (key, value, fixture) => element({
        id: key, value, dataset: { cardField: key, fixture },
        setAttribute(name, value) { this[name] = value; },
        removeAttribute(name) { delete this[name]; },
    });
    const fields = [
        makeField('card_number', '0000 0000 0000 0001'),
        makeField('expiry_month', '12', '12'),
        makeField('expiry_year', '2099', '2099'),
        makeField('cvv', '000', '000'),
        makeField('cardholder_name', 'Fictional name'),
    ];
    const error = { dataset: { cardError: 'Localized field error' } };
    const form = element({
        dataset: { testCards: '0000000000000001,0000000000000002' },
        querySelector: (selector) => selector.startsWith('button') ? button : status,
        querySelectorAll: (selector) => selector === '[data-card-field]' ? fields : payload,
        append(input) { payload.push(input); },
        reset() { this.resetCalled = true; },
    });
    const classes = new Set();
    Object.assign(document, {
        documentElement: { classList: { add: (name) => classes.add(name), remove: (name) => classes.delete(name) } },
        querySelector: (selector) => selector === '[data-payment-drawer]' ? drawer : trigger,
        querySelectorAll: (selector) => selector === '[data-processing-form]' ? [form] : [],
        getElementById: () => error,
        createElement: () => ({ dataset: {}, remove() { this.removed = true; } }),
    });
    const window = element({ location: { hash: '#change-method' } });
    runInNewContext(script, { document, window });
    return { document, trigger, close, drawer, wallet, form, fields, payload, button, status, error, classes, window };
}

test('drawer restores focus, wraps Tab, locks scroll, and closes by Escape, backdrop or close button', () => {
    const { document, trigger, close, drawer, wallet, classes } = setup();
    assert.equal(document.activeElement, trigger);
    trigger.fire('click');
    assert.equal(drawer.open, true);
    assert.equal(document.activeElement, close);
    assert.equal(classes.has('checkout-scroll-lock'), true);
    assert.equal(drawer.fire('keydown', { key: 'Tab', shiftKey: true }).prevented, true);
    assert.equal(document.activeElement, wallet);
    assert.equal(drawer.fire('keydown', { key: 'Tab' }).prevented, true);
    assert.equal(document.activeElement, close);
    assert.equal(drawer.fire('cancel').prevented, true);
    assert.equal(document.activeElement, trigger);
    assert.equal(classes.has('checkout-scroll-lock'), false);
    trigger.fire('click');
    drawer.fire('click', { clientX: 510, clientY: 50 });
    assert.equal(drawer.open, true);
    drawer.fire('click', { clientX: 20, clientY: 50 });
    assert.equal(drawer.open, false);
    trigger.fire('click');
    close.fire('click');
    assert.equal(drawer.open, false);
    assert.equal(document.activeElement, trigger);
});

test('card submission uses localized errors and only fictional payload values, then locks', () => {
    const { document, form, fields, payload, button, status, error, window } = setup();
    fields[0].value = 'unapproved value';
    assert.equal(form.fire('submit').prevented, true);
    assert.equal(error.dataset.cardError, 'Localized field error');
    assert.equal(document.activeElement, fields[0]);
    assert.equal(fields[0]['aria-invalid'], 'true');
    assert.equal(payload.length, 0);
    fields[0].value = '0000 0000 0000 0002';
    assert.equal(form.fire('submit').prevented, undefined);
    assert.deepEqual(payload.map(({ name, value }) => [name, value]), [
        ['card_number', '0000000000000002'], ['expiry_month', '12'], ['expiry_year', '2099'], ['cvv', '000'],
    ]);
    assert.equal(button.disabled, true);
    assert.equal(status.hidden, false);
    assert.equal(form.fire('submit').prevented, true);
    assert.equal(payload.length, 4);
    window.fire('pageshow');
    assert.equal(form.resetCalled, true);
    assert.equal(payload.every((input) => input.removed), true);
    assert.equal(button.disabled, false);
    assert.equal(status.hidden, true);
});
