(() => {
    const dialog = document.getElementById('mission-privacy');
    const trigger = document.querySelector('#mission [aria-controls="mission-privacy"]');
    if (!trigger || !dialog?.showModal) return;

    // Older browsers support native dialogs but not declarative command buttons.
    if (!('commandForElement' in trigger)) {
        trigger.addEventListener('click', () => dialog.showModal());
    }
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => trigger.focus({ preventScroll: true }));
})();
