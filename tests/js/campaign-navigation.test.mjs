import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/campaign-navigation.js', import.meta.url), 'utf8');
const origin = 'https://example.test';
function destination(referrer, pathname = '/ar/cases/example/donate') {
    const back = { href: '/ar/cases' };
    const document = { referrer, querySelector: selector => selector === '.campaign-back' ? back : null };
    vm.runInNewContext(source, { document, location: { origin, pathname }, URL });
    return back.href;
}

test('return links retain only public filters and page', () => {
    const filters = '/ar/cases?status=completed&category=clean-water&page=2';
    assert.equal(destination(origin + filters + '&token=private'), origin + filters);
    assert.equal(destination(origin + '/ar'), '/ar#donationCases');
    assert.equal(destination(origin + '/ar/cases/example', '/ar/cases/example/impact'), '/ar/cases/example');
});
test('external, payment and circular return paths fall back safely', () => {
    for (const url of ['', 'https://example.test.invalid/ar/cases', origin + '/payment',
        origin + '/ar/cases/example/donate', origin + '/ar/cases/example/impact']) {
        assert.equal(destination(url), '/ar/cases');
    }
});
