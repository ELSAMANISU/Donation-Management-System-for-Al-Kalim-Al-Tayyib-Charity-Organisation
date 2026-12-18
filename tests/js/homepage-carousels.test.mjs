import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/homepage-carousels.js', import.meta.url), 'utf8');
function fixture(count, size, step, { dir = 'ltr', desktop = true, cursor = null, failInit = false, wide = false } = {}) {
  const element = () => ({ hidden: false, disabled: false, dataset: {}, attributes: {}, listeners: {},
    setAttribute(name, value) { this.attributes[name] = value; },
    addEventListener(name, fn) { this.listeners[name] = fn; } });
  const card = id => {
    const classes = new Set(size === 8 ? ['fade-up'] : []);
    return { ...element(), id, offsetLeft: id * (dir === 'rtl' ? -300 : 300), dataset: { carouselKey: String(id) }, matches: () => true,
      classList: { contains: name => classes.has(name), add: name => classes.add(name) } };
  };
  const items = Array.from({ length: count }, (_, id) => card(id));
  const previous = element(), next = element(), position = element(), status = element();
  status.dataset = { loadingText: 'Loading', errorText: 'Retry' };
  const scroller = { ...element(), scrollLeft: 0, clientWidth: 300,
    get scrollWidth() { return items.length * 300; },
    scrollBy({ left }) { this.scrollLeft += left; this.listeners.scroll(); } };
  const track = { parentElement: scroller, append(item) { items.push(item); } };
  const nodes = { '[data-carousel-item]': items, '[data-carousel-previous]': previous, '[data-carousel-next]': next,
    '[data-carousel-position]': size === 4 ? position : null,
    '[data-carousel-status]': status, '[data-carousel-track]': track, button: [previous, next] };
  const classes = new Set();
  const root = { ...element(), dir, dataset: { pageSize: String(size), widePageSize: size === 4 ? '5' : String(size), step: String(step), batchSize: size === 8 ? '8' : '20',
    nextCursor: cursor || '', batchUrl: `/${dir === 'rtl' ? 'ar' : 'en'}/home/${size === 8 ? 'categories' : 'campaigns'}` },
    classList: { toggle(name, enabled) { if (enabled) classes.add(name); else classes.delete(name); },
      remove(...names) { names.forEach(name => classes.delete(name)); } },
    querySelectorAll: key => nodes[key], querySelector: key => nodes[key] };
  if (failInit) root.setAttribute = () => { throw new Error('Initialization failed'); };
  const media = { matches: desktop, addEventListener(name, fn) { this.change = fn; } };
  const wideMedia = { matches: wide, addEventListener(name, fn) { this.change = fn; } };
  const requests = [], pending = [];
  vm.runInNewContext(source, { document: {
    querySelectorAll: () => [root],
    createElement(name) {
      assert.equal(name, 'template');
      return { content: { children: [] }, set innerHTML(html) {
        this.content.children = [...html.matchAll(/data-carousel-key="([^"]+)"/g)].map(match => card(Number(match[1])));
      } };
    }
  }, window: { addEventListener() {}, location: { href: 'https://example.test/en' }, matchMedia(query) {
    if (query === '(prefers-reduced-motion: reduce)') return { matches: false };
    if (query === '(min-width: 1800px)') return wideMedia;
    assert.equal(query, '(min-width: 1200px)'); return media;
  } }, URL,
  fetch(url, options) {
    requests.push({ url: String(url), options });
    return new Promise((resolve, reject) => pending.push({ resolve, reject }));
  }, setInterval() { throw new Error('Autoplay forbidden'); }, setTimeout() { throw new Error('Autoplay forbidden'); } });
  return { scroller, previous, next, position, status, classes, requests, root,
    visible: () => items.filter(item => !item.hidden).map(item => item.id),
    all: () => items.map(item => item.id),
    nextClick: () => next.listeners.click(), previousClick: () => previous.listeners.click(),
    respond(ids, nextCursor = null) {
      pending.shift().resolve({ ok: true, json: async () => ({
        html: ids.map(id => `<article data-carousel-item data-carousel-key="${id}"></article>`).join(''),
        next_cursor: nextCursor, has_more: nextCursor !== null,
      }) });
    },
    reject() { pending.shift().reject(new Error('Private diagnostics')); },
    invalid() { pending.shift().resolve({ ok: true, json: async () => ({ html: '', next_cursor: {}, has_more: true }) }); },
    serverFailure() { pending.shift().resolve({ ok: false }); },
    resize(matches) { media.matches = matches; media.change(); },
    resizeWide(matches) { wideMedia.matches = matches; wideMedia.change(); } };
}
for (const dir of ['ltr', 'rtl']) {
  test(`categories request only the next group, cache previous groups and deduplicate (${dir})`, async () => {
    const f = fixture(8, 8, 8, { dir, cursor: 'category-token' });
    assert.deepEqual(f.visible(), [0,1,2,3,4,5,6,7]); assert.equal(f.requests.length, 0);
    assert.equal(f.previous.disabled, true); assert.equal(f.next.disabled, false);
    const first = f.nextClick(); const repeated = f.nextClick();
    assert.equal(f.requests.length, 1); assert.equal(f.root.attributes['aria-busy'], 'true');
    assert.equal(f.next.disabled, true); assert.equal(f.previous.disabled, true);
    assert.equal(f.status.textContent, 'Loading');
    assert.ok(f.requests[0].url.includes(dir === 'rtl' ? '/ar/home/categories' : '/en/home/categories'));
    assert.ok(f.requests[0].url.endsWith('?cursor=category-token'));
    assert.equal(f.requests[0].options.cache, 'no-store');
    f.respond([7,8,9]); await first; await repeated;
    assert.deepEqual(f.visible(), [8,9]); assert.equal(f.all().length, 10); assert.equal(f.next.disabled, true);
    assert.equal(f.status.hidden, true); assert.equal(f.root.attributes['aria-busy'], 'false');
    f.previousClick(); assert.deepEqual(f.visible(), [0,1,2,3,4,5,6,7]);
    await f.nextClick(); assert.deepEqual(f.visible(), [8,9]);
    await f.nextClick(); assert.equal(f.requests.length, 1);
  });
  test(`category groups advance by eight through multiple server batches (${dir})`, async () => {
    const f = fixture(8, 8, 8, { dir, cursor: 'first' });
    const first = f.nextClick(); f.respond([8,9,10,11,12,13,14,15], 'second'); await first;
    assert.deepEqual(f.visible(), [8,9,10,11,12,13,14,15]);
    f.previousClick(); await f.nextClick(); assert.equal(f.requests.length, 1);
    const second = f.nextClick(); f.respond([16]); await second;
    assert.deepEqual(f.visible(), [16]); assert.equal(f.next.disabled, true); assert.equal(f.requests.length, 2);
    f.previousClick(); assert.deepEqual(f.visible(), [8,9,10,11,12,13,14,15]);
  });
  test(`campaigns advance by one, fetch near boundary and update loaded progress (${dir})`, async () => {
    const f = fixture(20, 4, 1, { dir, cursor: 'first' });
    assert.deepEqual(f.visible(), [0,1,2,3]); assert.equal(f.position.textContent, '1–4 / 20+');
    for (let i = 0; i < 15; i++) await f.nextClick();
    assert.deepEqual(f.visible(), [15,16,17,18]); assert.equal(f.requests.length, 0);
    const loading = f.nextClick(); const fast = f.nextClick();
    assert.equal(f.requests.length, 1);
    f.respond(Array.from({ length: 20 }, (_, i) => i + 20), 'second'); await loading; await fast;
    assert.deepEqual(f.visible(), [16,17,18,19]); assert.equal(f.position.textContent, '17–20 / 40+');

    for (let i = 0; i < 19; i++) await f.nextClick();
    assert.deepEqual(f.visible(), [35,36,37,38]); assert.equal(f.requests.length, 1);
    const final = f.nextClick(); f.respond([40,41]); await final;
    assert.deepEqual(f.visible(), [36,37,38,39]); assert.equal(f.position.textContent, '37–40 / 42');
    await f.nextClick(); await f.nextClick(); assert.deepEqual(f.visible(), [38,39,40,41]);
    assert.equal(f.next.disabled, true);
    await f.nextClick(); assert.equal(f.requests.length, 2);
    f.previousClick(); assert.deepEqual(f.visible(), [37,38,39,40]);
    for (let i = 0; i < 37; i++) f.previousClick();
    assert.deepEqual(f.visible(), [0,1,2,3]); assert.equal(f.previous.disabled, true);
    for (let i = 0; i < 38; i++) await f.nextClick();
    assert.deepEqual(f.visible(), [38,39,40,41]); assert.equal(f.requests.length, 2);
  });
}
test('failure preserves current content and cursor, restores controls, and allows retry', async () => {
  const f = fixture(8, 8, 8, { cursor: 'retry-token' });
  for (const failure of ['reject', 'serverFailure', 'invalid']) {
    const request = f.nextClick(); f[failure](); await request;
    assert.deepEqual(f.visible(), [0,1,2,3,4,5,6,7]); assert.equal(f.next.disabled, false);
    assert.equal(f.status.textContent, 'Retry'); assert.equal(f.root.attributes['aria-busy'], 'false');
  }
  const retry = f.nextClick(); f.respond([8,9]); await retry;
  assert.deepEqual(f.visible(), [8,9]); assert.equal(f.requests.length, 4);
  assert.ok(f.requests.every(request => request.url.endsWith('?cursor=retry-token')));
});
test('empty final batch permanently stops requests without hiding existing cards', async () => {
  const f = fixture(8, 8, 8, { cursor: 'last' });
  const request = f.nextClick(); f.respond([]); await request;
  assert.deepEqual(f.visible(), [0,1,2,3,4,5,6,7]); assert.equal(f.next.disabled, true);
  assert.equal(f.classes.has('has-controls'), false); await f.nextClick(); assert.equal(f.requests.length, 1);
});
test('exact capacity, fewer items and empty carousels without a cursor reserve no control spacing', () => {
  for (const size of [4,8]) for (const count of [0,1,size]) {
    const f = fixture(count, size, size === 8 ? 8 : 1);
    assert.equal(f.previous.hidden, true); assert.equal(f.next.hidden, true);
    if (size === 4) { assert.equal(f.position.hidden, true); }
    assert.equal(f.classes.has('has-controls'), false); assert.equal(f.visible().length, count);
  }
});
test('mobile retains loaded content and a pending fetch cannot hide cards after resize', async () => {
  const f = fixture(8, 8, 8, { dir: 'rtl', desktop: false, cursor: 'first' });
  assert.equal(f.visible().length, 8); assert.equal(f.classes.has('is-enhanced'), false);
  assert.equal(f.requests.length, 0); f.resize(true);
  const request = f.nextClick(); f.resize(false); f.respond([8,9]); await request;
  assert.equal(f.visible().length, 10); assert.equal(f.next.hidden, true);
  f.resize(true); assert.deepEqual(f.visible(), [0,1,2,3,4,5,6,7]);
});
test('mobile can load additional enabled categories without hiding the initial cards', async () => {
  const f = fixture(8, 8, 8, { desktop: false, cursor: 'first' });
  assert.equal(f.next.hidden, false);
  const request = f.nextClick();
  f.respond([8, 9]);
  await request;
  assert.equal(f.visible().length, 10);
  assert.equal(f.next.hidden, true);
});
test('initialization failure preserves server-rendered content', () => {
  const f = fixture(20, 4, 1, { cursor: 'first', failInit: true });
  assert.equal(f.visible().length, 20); assert.equal(f.classes.has('is-enhanced'), false);
  assert.equal(f.next.hidden, true); assert.equal(f.requests.length, 0);
});
test('local initializer targets only the homepage carousels and never autoplays', () => {
  assert.ok(source.includes('#impactAreas [data-home-carousel], #donationCases [data-home-carousel]'));
  assert.doesNotMatch(source, /setInterval|setTimeout|keydown/);
});

for (const dir of ['ltr', 'rtl']) {
  test('wide desktop uses five campaigns, rebalances the final window and preserves cached cards (' + dir + ')', async () => {
    const f = fixture(20, 4, 1, { dir, wide: true, cursor: 'first' });
    assert.deepEqual(f.visible(), [0,1,2,3,4]);
    assert.equal(f.position.textContent, '1–5 / 20+');
    for (let i = 0; i < 14; i++) await f.nextClick();
    assert.equal(f.requests.length, 0);
    const next = f.nextClick(); f.respond([20,21]); await next;
    assert.deepEqual(f.visible(), [15,16,17,18,19]);
    await f.nextClick(); await f.nextClick();
    assert.deepEqual(f.visible(), [17,18,19,20,21]);
    assert.equal(f.next.disabled, true);
    f.resizeWide(false);
    assert.deepEqual(f.visible(), [17,18,19,20]);
    await f.nextClick(); assert.deepEqual(f.visible(), [18,19,20,21]);
    f.resizeWide(true); assert.deepEqual(f.visible(), [17,18,19,20,21]);
    assert.equal(f.requests.length, 1);
  });
}

for (const dir of ['ltr', 'rtl']) {
  test('mobile arrows scroll and request the next batch at the edge (' + dir + ')', async () => {
    const f = fixture(2, 4, 1, { dir, desktop: false, cursor: 'first' });
    assert.equal(f.previous.disabled, true);
    await f.nextClick();
    assert.equal(f.scroller.scrollLeft, dir === 'rtl' ? -300 : 300);
    const request = f.nextClick();
    f.respond([1, 2]);
    await request;
    assert.deepEqual(f.all(), [0, 1, 2]);
    assert.equal(f.next.disabled, true);
    f.previousClick();
    assert.equal(f.next.disabled, false);
  });
}
