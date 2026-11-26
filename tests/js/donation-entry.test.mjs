import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/donation-entry.js', import.meta.url), 'utf8');

for (const direction of ['ltr', 'rtl']) {
    test(`presets populate the submitted field and custom input deselects them (${direction})`, () => {
        const events = {};
        const amount = { value: '', name: 'amount', focused: false, focus() { this.focused = true; }, addEventListener(name, fn) { events[name] = fn; } };
        const buttons = ['10', '15', '20'].map((value) => ({
            dataset: { donationAmount: value }, attributes: {},
            setAttribute(name, value) { this.attributes[name] = value; },
            addEventListener(name, fn) { this[name] = fn; },
        }));
        const form = { querySelector: () => amount, querySelectorAll: () => buttons };
        vm.runInNewContext(source, { document: { dir: direction, querySelectorAll: () => [form] } });
        buttons.forEach((button) => {
            button.click();
            assert.equal(amount.value, button.dataset.donationAmount);
            assert.equal(amount.focused, true);
            buttons.forEach((candidate) => assert.equal(candidate.attributes['aria-pressed'], String(candidate === button)));
        });
        amount.value = '12.34';
        events.input();
        assert.equal(amount.value, '12.34');
        buttons.forEach((button) => assert.equal(button.attributes['aria-pressed'], 'false'));
    });
}

test('script leaves other pages untouched', () => {
    assert.doesNotThrow(() => vm.runInNewContext(source, { document: { querySelectorAll: () => [] } }));
});
