import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import { runInNewContext } from 'node:vm';

const script = name => readFileSync(new URL('../../public/js/donation-' + name + '.js', import.meta.url), 'utf8');

function setup() {
    const window = new EventTarget();
    const status = {};
    const button = {firstElementChild: {}, querySelector: () => status};
    const form = Object.assign(new EventTarget(), {querySelector: () => button});
    const brand = {};
    const elements = {'[data-processing-form]': form, '[data-brand] i': brand,
        '#card-error': {}, '.bank': {}, '.checkout-cancel': {}};
    const fields = ['card_number', 'cardholder_name', 'expiry', 'cvv'].map(id => Object.assign(new EventTarget(), {
        id, dataset: {error: id}, focus() {}, setSelectionRange() {}, removeAttribute() {}, setAttribute() {},
    }));
    const document = {querySelector: key => elements[key], querySelectorAll: () => fields};
    runInNewContext(script('checkout'), {document, window});
    function fill(index, value) {
        const field = fields[index];
        field.value = value;
        field.selectionStart = value.length;
        field.dispatchEvent(new Event('input'));
    }
    ['4242424242424242', 'أحمد علي', '1299', '000'].forEach((value, i) => fill(i, value));
    return {fields, fill, button, brand, status, window, submit: () => form.dispatchEvent(new Event('submit', {cancelable:true}))};
}

test('fictional cards accept arbitrary digits, format locally, clear and submit once', () => {
    for (const [number, logo] of [['4242424242424242','visa'], ['5512345678901234','master'], ['0000000000000000','generic']]) {
        const {fields, fill, brand, button, status, window, submit} = setup();
        fill(0, number);
        if (logo === 'master') fill(1, 'Ahmed Ali');
        assert.equal(brand.className, logo);
        assert.equal(fields[0].value, number.match(/.{4}/g).join(' '));
        assert.equal(fields[2].value, '12/99');
        assert.ok(submit());
        assert.ok(fields.every(field => field.value === ''));
        assert.ok(button.disabled);
        assert.equal(status.hidden, false);
        assert.ok(!submit());
        window.dispatchEvent(Object.assign(new Event('pageshow'), {persisted: true}));
        assert.ok(!button.disabled);
    }
});

test('malformed or oversized pastes cannot become valid, errors are correctable', () => {
    const bad = [['123456789012','12345678901234567890','1234 5678 9012 3456 7','a1234567890123456'],
        ['', '   '], ['00/99','13/99','01/01','1/299','12123'], ['', '12','1234','1a2']];
    bad.forEach((values, i) => {
        for (const value of values) {
            const {fields, fill, button, submit} = setup();
            const original = fields[i].value;
            fill(i, value);
            assert.equal(submit(), false, value);
            assert.equal(button.disabled, false);
            fill(i, original);
            assert.ok(submit());
        }
    });
});

test('journey tracks forward and backward navigation including restored pages', () => {
    const window = new EventTarget();
    let stage, direction;
    const journey = {dataset: {}, classList: {remove() {}, add(value) { direction = value; }}};
    const sessionStorage = {getItem: () => stage, setItem: (_, value) => {stage = value;}};
    runInNewContext(script('steps'), {window, document: {querySelector: () => journey}, sessionStorage});
    for (const next of [1, 2, 3, 2, 1, 2, 3, 4]) {
        const previous = stage;
        journey.dataset.stage = String(next);
        window.dispatchEvent(new Event('pageshow'));
        assert.equal(direction, previous > next ? 'retreat' : 'advance');
        assert.equal(stage, String(next));
    }
});
