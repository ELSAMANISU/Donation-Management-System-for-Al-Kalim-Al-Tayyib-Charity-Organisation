import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/homepage-hero.js', import.meta.url), 'utf8');

function setup(dir = 'ltr', reduce = false) {
    const element = () => {
        const classes = new Set();
        return {
            addEventListener(event, fn) { this[event] = fn; },
            setAttribute(name, value) { this[name] = value; },
            removeAttribute(name) { delete this[name]; },
            contains: () => false,
            querySelector: () => ({decode: () => Promise.resolve()}),
            classList: {
                add: name => classes.add(name),
                remove: name => classes.delete(name),
                toggle: (name, on) => on ? classes.add(name) : classes.delete(name),
                replace(from, to) { classes.delete(from); classes.add(to); },
            },
            classes,
        };
    };
    const slides = [element(), element(), element()];
    slides[0].classList.add('active');
    const dots = [element(), element(), element()];
    const playback = {...element(), dataset:{play:'Play', pause:'Pause'}};
    const root = {...element(), closest: () => ({dir}), querySelector: () => playback,
        querySelectorAll: selector => selector === '.hero-slide' ? slides : dots};
    const document = {...element(), getElementById: () => root};
    const media = {...element(), matches:reduce};
    const clock = {};
    vm.runInNewContext(source, {
        document, matchMedia: () => media,
        setInterval(fn, ms) { clock.tick = fn; clock.interval = ms; },
        clearInterval() { clock.tick = null; },
        setTimeout(fn) { clock.cleanup = fn; }, clearTimeout() {},
    });
    return {root, slides, dots, playback, document, media, clock};
}

const settle = () => new Promise(resolve => setImmediate(resolve));

test('hero cycles every seven seconds, wraps and keeps one interactive slide', async () => {
    const {clock,slides,dots} = setup();
    assert.equal(clock.interval, 7000);
    for (const n of [1,2,0]) {
        clock.tick();
        await settle();
        assert.equal(slides[n].inert, false);
        assert.equal(dots[n]['aria-current'], 'true');
        assert.equal(slides.filter(s => s.classes.has('active')).length, 1);
        assert.equal(slides[(n+2)%3].inert, true);
        clock.cleanup();
        assert.ok(slides.every(s => !s.classes.has('outgoing')));
    }
});

test('manual selection, focus and reduced motion stop autoplay', async () => {
    const {clock,root,dots,playback,document,media} = setup();
    dots[2].click();
    await settle();
    assert.equal(dots[2]['aria-current'], 'true');
    assert.equal(clock.tick, null);
    playback.click();
    assert.ok(clock.tick);
    document.hidden = true;
    document.visibilitychange();
    assert.equal(clock.tick, null);
    document.hidden = false;
    document.visibilitychange();
    assert.ok(clock.tick);
    root.focusin({target:dots[2]});
    assert.equal(clock.tick, null);
    media.matches = true;
    media.change();
    assert.ok(playback.hidden);
    assert.equal(clock.tick, null);
});

test('RTL reverses arrows and touch swipes while vertical gestures leave the slide alone', async () => {
    const {root,dots,clock} = setup('rtl', true);
    assert.equal(clock.tick, null);
    root.keydown({key:'ArrowRight', preventDefault() {}});
    await settle();
    assert.equal(dots[2]['aria-current'], 'true');
    const start = {target:{closest:()=>null},pointerId:1,pointerType:'touch',isPrimary:true,clientX:100,clientY:100};
    root.pointerdown(start);
    root.pointerup({...start,clientX:152,clientY:190});
    await settle();
    assert.equal(dots[2]['aria-current'], 'true');
    root.pointerdown(start);
    root.pointerup({...start,clientX:210});
    await settle();
    assert.equal(dots[0]['aria-current'], 'true');
});

test('playback works without Bootstrap and its accessible label follows the icon', () => {
    const {playback,clock} = setup();
    assert.equal(playback.hidden, false);
    assert.equal(playback['aria-label'], 'Pause');
    playback.click();
    assert.equal(playback['aria-label'], 'Play');
    assert.equal(playback['aria-pressed'], 'false');
    assert.equal(clock.tick, null);
    playback.click();
    assert.equal(playback['aria-pressed'], 'true');
    assert.ok(clock.tick);
});

test('pointer interaction and changes in reduced motion require explicit resume', () => {
    const {root,clock,document,media,playback} = setup();
    root.pointerdown({target:{closest:()=>null},pointerType:'mouse'});
    document.hidden = true;
    document.visibilitychange();
    document.hidden = false;
    document.visibilitychange();
    assert.equal(clock.tick, null);
    playback.click();
    media.matches = true;
    media.change();
    assert.equal(clock.tick, null);
    media.matches = false;
    media.change();
    assert.equal(clock.tick, null);
    assert.equal(playback.hidden, false);
});
