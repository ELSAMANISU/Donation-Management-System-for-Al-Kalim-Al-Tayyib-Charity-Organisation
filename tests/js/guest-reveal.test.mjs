import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/guest-reveal.js', import.meta.url), 'utf8');

function fixture({ reduced = false, fail = false } = {}) {
    const track = {};
    const create = (parentElement = track) => ({
        parentElement, dataset: {}, matches: selector => selector === '[data-carousel-item]',
        removeAttribute() { delete this.dataset.reveal; },
        style: {
            setProperty(key, value) { this[key] = value; },
            removeProperty(key) { delete this[key]; },
        },
    });
    const cards = [create(), create(), create({})];
    const observed = new Set();
    const timers = [];
    const events = {};
    class IntersectionObserver {
        constructor(callback, options) {
            assert.equal(options.threshold, 0.12);
            events.intersect = callback;
        }
        observe(element) {
            if (fail) throw new Error('Observer unavailable');
            observed.add(element);
        }
        unobserve(element) { observed.delete(element); }
        disconnect() { observed.clear(); }
    }
    class MutationObserver {
        constructor(callback) { events.append = callback; }
        observe(element) { assert.equal(element, track); }
        disconnect() {}
    }
    const document = {
        addEventListener(type, callback) { events[type] = callback; },
        querySelectorAll(selector) {
            assert.doesNotMatch(selector, /heroCarousel|mainNav/);
            return selector === '[data-carousel-track]' ? [track] : cards;
        },
    };
    const window = {
        IntersectionObserver, MutationObserver,
        matchMedia: () => ({ matches: reduced, addEventListener(type, callback) { events[type] = callback; } }),
        setTimeout(callback, delay) { timers.push(callback); callback.delay = delay; },
    };
    vm.runInNewContext(source, { document, window, IntersectionObserver, MutationObserver });
    const show = (ratio, targets = cards) => events.intersect(targets.map(target =>
        ({ target, intersectionRatio: ratio, isIntersecting: ratio > 0 })));
    return { show, cards, events, create, observed, timers };
}

test('stagger is local to each group and only applies once', () => {
    const { show, cards, observed, timers } = fixture();
    show(0.08);
    assert.ok(cards.every(card => card.dataset.reveal === 'waiting'));
    show(0.12);
    assert.deepEqual(cards.map(card => card.style['--reveal-delay']), ['0ms', '90ms', '0ms']);
    assert.equal(observed.size, 0);
    timers.forEach(callback => callback());
    show(0);
    assert.ok(cards.every(card => !card.dataset.reveal));
});

test('first paint stays visible and appended cards support immediate keyboard focus', () => {
    const { show, cards, events, create, observed } = fixture();
    show(1);
    assert.ok(cards.every(card => !card.dataset.reveal));
    const added = create();
    events.append([{ addedNodes: [added] }]);
    assert.equal(added.dataset.reveal, 'waiting');
    events.focusin({ target: { closest: () => added } });
    assert.equal(added.dataset.reveal, undefined);
    assert.equal(observed.size, 0);
});

test('reduced motion, preference changes and initialization failures leave content visible', () => {
    for (const options of [{ reduced: true }, { fail: true }, {}]) {
        const { cards, events, observed, show } = fixture(options);
        if (observed.size) {
            show(0);
            events.change();
        }
        assert.equal(observed.size, 0);
        assert.ok(cards.every(card => !card.dataset.reveal));
    }
});

test('very tall content remains readable even when the threshold is unreachable', () => {
    const { events, cards, observed } = fixture();
    events.intersect([{ target: cards[0], isIntersecting: false, intersectionRatio: 0,
        boundingClientRect: { height: 5000 }, rootBounds: { height: 480 } }]);
    assert.equal(cards[0].dataset.reveal, undefined);
    assert.equal(observed.has(cards[0]), false);
});

test('the mission sequence finishes its delayed CTA transition before cleanup', () => {
    const { cards, timers, show } = fixture();
    cards[0].dataset.revealDuration = '2050';
    show(0);
    show(1);
    assert.ok(timers[0].delay >= 2050);
    assert.equal(cards[1].style['--reveal-delay'], '90ms');
    timers[0]();
    assert.equal(cards[0].dataset.reveal, undefined);
});
