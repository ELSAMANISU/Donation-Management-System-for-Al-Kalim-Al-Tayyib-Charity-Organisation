import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/reviews.js',import.meta.url),'utf8');

function ticker(reduce = false, width = 1920, cardWidth = 380) {
    const listeners = {};
    const motion = {matches: reduce, addEventListener(_,fn) { this.change = fn; }};
    const control = {dataset:{pause:'Pause', play:'Play'}, setAttribute() {}};
    const full = {open:false};
    const cards = Array.from({length:10}, () => ({
        querySelector: () => ({}),
        getBoundingClientRect: () => ({width:cardWidth}),
        animate(frames,options) {
            return this.animation = {
                frames, options, currentTime:0,
                pause() { this.paused = true; },
                play() { this.paused = false; },
                cancel() { this.cancelled = true; },
            };
        },
    }));
    const track = {
        clientWidth:width, children:cards, classList:{toggle() {}}, animate() {},
        matches() { return this.focused; },
        addEventListener(name,fn) { listeners[name] = fn; },
    };
    const section = {
        querySelector: key => ({'#review-full':full,'.rv-motion':control,'.rv-window':track})[key],
        querySelectorAll: () => [],
    };
    vm.runInNewContext(source, {
        document:{getElementById:()=>section,addEventListener(){},fonts:{ready:{then:fn=>fn()}}},
        matchMedia:()=>motion, getComputedStyle:()=>({getPropertyValue:()=>3}),
        ResizeObserver:class {observe(){}}, queueMicrotask,
    });
    return {cards,track,control,listeners,motion};
}

test('fractional desktop card widths keep the ticker running at 3840px', () => {
    assert.equal(ticker(false, 3840, 406.65625).control.hidden, false);
});

test('every card moves right at 25 pixels per second with a one-card phase offset', () => {
    const {cards} = ticker();
    cards.forEach(({animation},index) => {
        const [from,to] = animation.frames.map(frame=>Number(frame.transform.match(/-?\d+/)[0]));
        assert.equal((to-from)*1000/animation.options.duration,25);
        assert.equal(animation.options.delay,-16000*(index+1));
        assert.equal(animation.options.iterations,Infinity);
        assert.equal(animation.options.easing,'linear');
    });
});

test('hover, manual pause and keyboard focus respect one another without resetting position', async () => {
    const {track,cards,control,listeners} = ticker();
    const a = cards[0].animation;
    a.currentTime = 456;
    track.onpointerenter({pointerType:'mouse'});
    assert.equal(a.paused,true);
    control.onclick();
    track.onpointerleave();
    assert.equal(a.paused,true);
    control.onclick();
    assert.equal(a.paused,false);
    assert.equal(a.currentTime,456);
    track.focused = true;
    listeners.focusin({target:track});
    assert.equal(a.paused,true);
    track.onkeydown({key:'ArrowRight',preventDefault(){}});
    assert.equal(a.currentTime,144456);
    track.focused = false;
    listeners.focusout();
    await Promise.resolve();
    assert.equal(a.paused,false);
});

test('reduced motion leaves the original ten cards available for native scrolling', () => {
    const {track,control,cards,motion} = ticker(true);
    assert.equal(control.hidden,true);
    assert.equal(cards[0].animation,undefined);
    motion.matches = false;
    motion.change();
    assert.equal(control.hidden,false);
    motion.matches = true;
    motion.change();
    assert.equal(cards[0].animation.cancelled,true);
    assert.equal(track.children.length,10);
});
