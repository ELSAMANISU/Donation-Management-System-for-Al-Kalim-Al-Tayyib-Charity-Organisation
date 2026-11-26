import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';

const source = await readFile(new URL('../../public/js/impact-report.js', import.meta.url), 'utf8');
const { shareReport, initializeImpactTools } = await import(`data:text/javascript;base64,${Buffer.from(source).toString('base64')}`);
const canonical = 'https://example.test/ar/cases/public-campaign/impact';

test('Web Share sends only the server-rendered canonical URL', async () => {
    assert.equal(await shareReport(canonical, { share: async data => assert.deepEqual(data, { url: canonical }) }), 'success');
});
test('unsupported or failed native sharing copies the same canonical URL', async () => {
    for (const share of [undefined, async () => { throw Error('unavailable'); }]) {
        let copied;
        assert.equal(await shareReport(canonical, { share, clipboard: { writeText: async text => { copied = text; } } }), 'success');
        assert.equal(copied, canonical);
    }
});
test('cancelled sharing does not copy unexpectedly', async () => {
    assert.equal(await shareReport(canonical, { share: async () => { throw { name: 'AbortError' }; }, clipboard: { writeText: () => assert.fail('must not copy') } }), 'cancelled');
});
test('denied clipboard or unsupported APIs leave a manual fallback', async () => {
    assert.equal(await shareReport(canonical, {}), 'failure');
    assert.equal(await shareReport(canonical, { clipboard: { writeText: async () => { throw Error('denied'); } } }), 'failure');
});
test('controls use the canonical data attribute, localized feedback and browser print', async () => {
    const elements = Object.fromEntries(['share-report', 'print-report', 'report-feedback'].map(key => [key, { hidden: true, addEventListener(name, action) { this.action = action; } }]));
    let printed = 0;
    const tools = { dataset: { reportUrl: canonical, success: 'Copied', failure: 'Unavailable' }, querySelector(selector) { return elements[selector.slice(6, -1)]; } };
    initializeImpactTools({ querySelector: () => tools }, { clipboard: { writeText: async value => assert.equal(value, canonical) } }, () => printed++);
    assert.equal(elements['share-report'].hidden, false);
    assert.equal(elements['print-report'].hidden, false);
    await elements['share-report'].action();
    assert.equal(elements['report-feedback'].textContent, 'Copied');
    assert.equal(elements['share-report'].disabled, false);
    elements['print-report'].action();
    assert.equal(printed, 1);
    initializeImpactTools({ querySelector: () => null }, {}, () => assert.fail('wrong page'));
});

test('legacy copy fallback stays invisible, removes its temporary field and restores focus', async () => {
    for (const mode of ['success', 'denied', 'throws']) {
        let removed = false;
        let restored = false;
        let selected = false;
        const field = { style: {}, select() { selected = true; }, remove() { removed = true; } };
        const document = {
            activeElement: { focus() { restored = true; } },
            createElement(tag) { assert.equal(tag, 'textarea'); return field; },
            body: { appendChild(item) { assert.equal(item, field); } },
            execCommand(command) {
                assert.equal(command, 'copy');
                assert.equal(field.value, canonical);
                assert.equal(field.readOnly, true);
                assert.match(field.style.cssText, /-9999px/);
                if (mode === 'throws') throw Error('denied');
                return mode === 'success';
            },
        };
        assert.equal(await shareReport(canonical, {}, document), mode === 'success' ? 'success' : 'failure');
        assert.ok(selected && removed && restored);
    }
});
