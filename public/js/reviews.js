(() => {
    const section = document.getElementById('reviews');
    const editor = section.querySelector('#review-editor');
    const full = section.querySelector('#review-full');
    if (editor) {
        const text = editor.querySelector('textarea');
        const count = () => editor.querySelector('output').textContent = text.value.length + ' / 500';
        text.addEventListener('input', count);
        count();
        section.querySelector('.rv-controls a').addEventListener('click', event => {
            event.preventDefault();
            editor.showModal();
        });
        editor.querySelectorAll('[data-close]').forEach(button => button.onclick = () => editor.close());
        editor.addEventListener('submit', event => {
            const message = event.target.dataset.confirm;
            if (message && !confirm(message)) event.preventDefault();
            else if (event.submitter) event.submitter.disabled = true;
        });
        if (editor.hasAttribute('data-invalid')) editor.showModal();
    }
    section.querySelectorAll('dialog').forEach(dialog => {
        dialog.onclick = event => {
            if (event.target !== dialog) return;
            const {left,right,top,bottom} = dialog.getBoundingClientRect();
            if (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom) dialog.close();
        };
    });

    const track = section.querySelector('.rv-window');
    if (!track) return;
    const cards = [...track.children];
    const control = section.querySelector('.rv-motion');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    let animations = [];
    let step, duration, drag;
    let paused = false;
    let hovering = false;

    function sync() {
        const stop = paused || hovering || drag || track.matches(':focus-within') || full.open || editor?.open || document.hidden;
        animations.forEach(animation => stop ? animation.pause() : animation.play());
        control.textContent = paused ? '▶' : 'Ⅱ';
        control.title = paused ? control.dataset.play : control.dataset.pause;
        control.setAttribute('aria-label',control.title);
    }

    function shift(px) {
        const time = animations[0]?.currentTime || 0;
        const next = ((time + px * 1000 / 25) % duration + duration) % duration;
        animations.forEach(animation => animation.currentTime = next);
    }

    function layout() {
        animations.forEach(animation => animation.cancel());
        animations = [];
        cards.forEach(card => {
            const paragraph = card.querySelector('p');
            const more = card.querySelector('button');
            more.hidden = true;
            more.hidden = paragraph.scrollHeight <= paragraph.clientHeight + 1;
            more.onclick = () => {
                full.querySelector('h3').textContent = card.querySelector('bdi').textContent;
                full.querySelector('p').textContent = paragraph.textContent;
                full.showModal();
                sync();
            };
        });
        // Reserve a full offscreen card for wrapping, even on wide displays.
        step = cards[0].getBoundingClientRect().width + 20;
        control.hidden = reduced.matches || Math.round((cards.length - 1) * step) < track.clientWidth || !track.animate;
        track.classList.toggle('moving', !control.hidden);
        if (control.hidden) return;
        track.scrollLeft = 0;
        duration = step * cards.length * 1000 / 25;
        // Wrap each card in the spare space outside the viewport, without clones.
        animations = cards.map((card,index) => {
            const start = -(index + 1) * step;
            return card.animate([
                {transform: 'translateX(' + start + 'px)'},
                {transform: 'translateX(' + (start + cards.length * step) + 'px)'}
            ], {duration, iterations: Infinity, easing: 'linear', delay: start * 1000 / 25});
        });
        sync();
    }

    control.onclick = () => { paused = !paused; sync(); };
    track.onpointerenter = event => { hovering = event.pointerType === 'mouse'; sync(); };
    track.onpointerleave = () => { hovering = false; sync(); };
    track.addEventListener('focusin', event => {
        sync();
        if (!animations.length || event.target === track) return;
        const rect = event.target.closest('article').getBoundingClientRect();
        const windowRect = track.getBoundingClientRect();
        if (rect.left < windowRect.left || rect.right > windowRect.right) shift(windowRect.left - rect.left);
    });
    track.addEventListener('focusout', () => queueMicrotask(sync));
    track.onkeydown = event => {
        if (!animations.length || !['ArrowLeft','ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        shift(event.key === 'ArrowRight' ? -step : step);
    };
    track.onpointerdown = event => {
        if (event.pointerType === 'mouse' || !animations.length || event.target.closest('button')) return;
        drag = {x:event.clientX};
        track.setPointerCapture(event.pointerId);
        sync();
    };
    track.onpointermove = event => {
        if (!drag) return;
        shift(event.clientX - drag.x);
        drag.x = event.clientX;
    };
    track.onlostpointercapture = () => { drag = null; sync(); };
    section.querySelectorAll('dialog').forEach(dialog => dialog.addEventListener('close',sync));
    editor?.addEventListener('toggle',sync);
    document.addEventListener('visibilitychange',sync);
    reduced.addEventListener('change',layout);
    new ResizeObserver(layout).observe(track);
    document.fonts.ready.then(layout);
})();
