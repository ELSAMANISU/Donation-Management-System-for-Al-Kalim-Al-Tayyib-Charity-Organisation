export async function shareReport(url, browserNavigator, document) {
    if (typeof browserNavigator.share === 'function') {
        try {
            await browserNavigator.share({ url });
            return 'success';
        } catch (error) {
            if (error?.name === 'AbortError') return 'cancelled';
        }
    }
    if (typeof browserNavigator.clipboard?.writeText === 'function') {
        try {
            await browserNavigator.clipboard.writeText(url);
            return 'success';
        } catch {
            // Fall through to the browser copy command.
        }
    }
    if (document?.body && typeof document.execCommand === 'function') {
        const previousFocus = document.activeElement;
        const field = document.createElement('textarea');
        field.value = url;
        field.readOnly = true;
        field.style.cssText = 'position:fixed;inset-inline-start:-9999px;top:0;opacity:0';
        document.body.appendChild(field);
        try {
            field.select();
            if (document.execCommand('copy')) return 'success';
        } catch {
            // Announce failure without exposing a URL field.
        } finally {
            field.remove();
            previousFocus?.focus();
        }
    }
    return 'failure';
}

export function initializeImpactTools(document, browserNavigator, print) {
    const tools = document.querySelector('[data-impact-tools]');
    if (!tools) return;
    const share = tools.querySelector('[data-share-report]');
    const printButton = tools.querySelector('[data-print-report]');
    const url = tools.dataset.reportUrl;
    const feedback = tools.querySelector('[data-report-feedback]');
    share.hidden = false;
    printButton.hidden = false;
    share.addEventListener('click', async () => {
        share.disabled = true;
        const result = await shareReport(url, browserNavigator, document);
        feedback.textContent = result === 'cancelled' ? '' : tools.dataset[result];
        share.disabled = false;
    });
    printButton.addEventListener('click', () => print());
}

if (typeof document !== 'undefined') {
    initializeImpactTools(document, navigator, () => window.print());
}
