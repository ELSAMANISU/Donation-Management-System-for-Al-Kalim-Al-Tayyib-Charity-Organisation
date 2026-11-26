import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/homepage-hero.js', import.meta.url), 'utf8');
function fixture({ reduced = false, bootstrap = true } = {}) {
  const events = {}, visibility = {}, listeners = {};
  const button = { hidden: true, dataset: { play: 'Play', pause: 'Pause' },
    attributes: {}, addEventListener(name, fn) { listeners[name] = fn; },
    setAttribute(name, value) { this.attributes[name] = value; } };
  const control = { addEventListener(name, fn) { this[name] = fn; } };
  const root = { querySelector: () => button, querySelectorAll: () => [control], addEventListener(name, fn) { events[name] = fn; } };
  const media = { matches: reduced, addEventListener(name, fn) { this.change = fn; } };
  let cycles = 0, pauses = 0;
  const document = { hidden: false, getElementById: () => root, addEventListener(name, fn) { visibility[name] = fn; } };
  vm.runInNewContext(source, { document, window: { matchMedia(query) { assert.equal(query, '(prefers-reduced-motion: reduce)'); return media; },
    bootstrap: bootstrap ? { Carousel: { getOrCreateInstance(element, options) {
      assert.equal(element, root); assert.equal(options.interval, 7000); assert.equal(options.ride, false);
      return { cycle() { cycles++; }, pause() { pauses++; } };
    } } } : undefined } });
  return { button, control, events, document, cycles: () => cycles, pauses: () => pauses,
    click() { if (!button.disabled) listeners.click(); },
    reduce(value) { media.matches = value; media.change(); },
    visible(value) { document.hidden = !value; visibility.visibilitychange(); } };
}
test('hero has deliberate play/pause control and stops after manual navigation', () => {
  const f = fixture();
  assert.equal(f.button.hidden, false); assert.equal(f.button.textContent, 'Pause'); assert.equal(f.cycles(), 1);
  f.click(); assert.equal(f.button.textContent, 'Play'); assert.equal(f.button.attributes['aria-pressed'], 'false');
  f.click(); assert.equal(f.cycles(), 2);
  f.control.click(); assert.equal(f.button.textContent, 'Play');
  f.visible(false); f.visible(true); assert.equal(f.cycles(), 2);
});
test('reduced motion prevents automatic movement on load and preference changes', () => {
  const f = fixture({ reduced: true });
  assert.equal(f.cycles(), 0); assert.equal(f.button.disabled, true); assert.equal(f.button.textContent, 'Play');
  f.click(); assert.equal(f.cycles(), 0);
  f.reduce(false); assert.equal(f.cycles(), 0); assert.equal(f.button.disabled, false);
  f.click(); assert.equal(f.cycles(), 1);
  f.reduce(true); assert.equal(f.button.textContent, 'Play'); assert.equal(f.button.disabled, true);
});
test('focus, pointer and arrow navigation pause autoplay; hidden tabs stop cycling', () => {
  for (const [event, data] of [['focusin', { target: {} }], ['pointerdown', { target: {} }], ['keydown', { key: 'ArrowRight' }]]) {
    const f = fixture(); f.events[event](data); assert.equal(f.button.textContent, 'Play');
    f.visible(false); f.visible(true); assert.equal(f.cycles(), 1);
  }
  const f = fixture(); f.visible(false); assert.ok(f.pauses() > 0); f.visible(true); assert.equal(f.cycles(), 2);
});
test('missing Bootstrap leaves server-rendered content and hides unavailable playback', () => {
  assert.equal(fixture({ bootstrap: false }).button.hidden, true);
});
