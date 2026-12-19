(() => {
    const journey = document.querySelector('.journey');
    window.addEventListener('pageshow', () => {
        const stage = Number(journey.dataset.stage);
        let previous = stage - 1;
        try {
            previous = Number(sessionStorage.getItem('donation-stage')) || previous;
            sessionStorage.setItem('donation-stage', String(stage));
        } catch { /* Storage is optional. The server renders the current step. */ }
        journey.classList.remove('advance', 'retreat');
        if (previous === stage) return;
        void journey.offsetWidth;
        journey.classList.add(previous > stage ? 'retreat' : 'advance');
    });
})();
