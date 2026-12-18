import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/public-navigation.js', import.meta.url), 'utf8');

function fixture(hash = '', sections = {}) {
    const events = {};
    const properties = {};
    const indicator = { hidden: true, style: { setProperty: (name, value) => { properties[name] = value; } } };
    const links = ['', '#donationCases', '#services', '#impactAreas'].map((target, index) => ({
        dataset: { navTarget: target },
        box: { left: 120 + index * 100, top: 20, width: 65 + index * 10, height: 41 },
        getBoundingClientRect() { return this.box; },
        setAttribute(name, value) { this[name] = value; },
        removeAttribute(name) { delete this[name]; },
    }));
    const menu = {
        querySelector: () => indicator,
        querySelectorAll: () => links,
        getBoundingClientRect: () => ({ left: 100, top: 16 }),
        addEventListener(name, callback) { events[name] = callback; },
    };
    const window = {
        location: { hash },
        addEventListener(name, callback) { events[name] = callback; },
    };
    class ResizeObserver {
        constructor(callback) { events.observed = callback; }
        observe() {}
    }

    vm.runInNewContext(source, { window, document: { getElementById: id => id === 'navMain' ? menu : sections[id] }, requestAnimationFrame: fn => fn(), ResizeObserver });
    return { links, window, events, indicator, properties };
}

test('the same indicator follows known fragments and clears for unrelated destinations', () => {
    const { links, window, events, indicator, properties } = fixture();
    assert.equal(links[0]['aria-current'], 'page');
    assert.equal(properties['--indicator-x'], '20px');

    window.location.hash = '#services';
    events.hashchange();
    assert.deepEqual(links.map(link => link['aria-current']), [undefined, undefined, 'location', undefined]);
    assert.equal(properties['--indicator-x'], '220px');
    assert.equal(properties['--indicator-width'], '85px');

    window.location.hash = '#unrelated';
    events.hashchange();
    assert.ok(indicator.hidden);
    assert.ok(links.every(link => !link['aria-current']));
});

test('physical coordinates follow RTL layout and remeasure when labels or available space change', () => {
    const { links, events, indicator, properties } = fixture('#donationCases');
    links[1].box = { left: 440, top: 24, width: 117, height: 42 };
    events.observed();
    assert.equal(properties['--indicator-x'], '340px');
    assert.equal(properties['--indicator-y'], '8px');
    assert.equal(properties['--indicator-width'], '117px');

    links[1].box.width = 0;
    events.resize();
    assert.ok(indicator.hidden);

    links[1].box.width = 106;
    events['shown.bs.collapse']();
    assert.equal(indicator.hidden, false);
    assert.equal(properties['--indicator-width'], '106px');
});

test('hover slides the pill without changing the page selection and restores on leave', () => {
    const {events,links,properties} = fixture();
    events.pointerover({pointerType:'mouse', target:{closest:()=>links[2]}});
    assert.equal(properties['--indicator-x'], '220px');
    assert.equal(properties['--indicator-width'], '85px');
    assert.equal(links[0]['aria-current'], 'page');
    events.pointerleave();
    assert.equal(properties['--indicator-x'], '20px');
});

test('scroll follows the nearest section even when displayed out of menu order', () => {
    const {events,window,links} = fixture('', {
        services: {getBoundingClientRect:()=>({top:120})},
        impactAreas: {getBoundingClientRect:()=>({top:-550})},
    });
    window.innerHeight = 800;
    events.scroll();
    assert.equal(links[2]['aria-current'], 'location');
    assert.equal(links[0]['aria-current'], undefined);
});
