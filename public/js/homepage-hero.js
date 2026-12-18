(() => {
    const root = document.getElementById('heroCarousel');
    if (!root) return;
    const slides = [...root.querySelectorAll('.hero-slide')];
    const dots = [...root.querySelectorAll('[data-hero-slide]')];
    const playback = root.querySelector('[data-hero-playback]');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const direction = root.closest('[dir]').dir === 'rtl' ? -1 : 1;
    let playing = !reduced.matches;
    let current = 0;
    let timer, cleanup, gesture;
    let request = 0;
    let suppressTap = false;

    // Start decoding immediately. Keep the current photo visible until the next is ready.
    const ready = slides.map((slide, index) => {
        const image = slide.querySelector('img');
        if (!image.decode) return Promise.resolve(true);
        return image.decode().then(() => true, () => {
            dots[index].disabled = true;
            return false;
        });
    });

    function schedule() {
        clearInterval(timer);
        const running = playing && !document.hidden && !reduced.matches;
        root.classList.toggle('paused', !running);
        playback.hidden = reduced.matches;
        playback.setAttribute('aria-pressed', String(playing));
        playback.setAttribute('aria-label', playing ? playback.dataset.pause : playback.dataset.play);
        if (running) timer = setInterval(() => advance(1), 7000);
    }

    function pause() {
        playing = false;
        schedule();
    }

    async function show(index) {
        const token = ++request;
        if (index === current || !await ready[index] || token !== request) return;
        clearTimeout(cleanup);
        const previous = slides[current];
        slides.forEach(slide => slide.classList.remove('outgoing'));
        previous.classList.replace('active', 'outgoing');
        if (previous.contains(document.activeElement)) dots[index].focus({preventScroll: true});
        previous.inert = true;
        dots[current].removeAttribute('aria-current');
        current = index;
        slides[current].classList.add('active');
        slides[current].inert = false;
        dots[current].setAttribute('aria-current', 'true');
        cleanup = setTimeout(() => previous.classList.remove('outgoing'), reduced.matches ? 0 : 1550);
    }

    function advance(step) {
        let index = current;
        do {
            index = (index + step + slides.length) % slides.length;
        } while (index !== current && dots[index].disabled);
        show(index);
    }

    dots.forEach((dot, index) => dot.addEventListener('click', () => {
        pause();
        show(index);
    }));
    playback.addEventListener('click', () => {
        playing = !playing;
        schedule();
    });
    root.addEventListener('focusin', event => {
        if (event.target !== playback) pause();
    });
    root.addEventListener('keydown', event => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        pause();
        advance(event.key === 'ArrowRight' ? direction : -direction);
    });
    root.addEventListener('pointerdown', event => {
        suppressTap = false;
        if (event.target.closest('button')) return;
        pause();
        if (event.pointerType === 'touch' && event.isPrimary) gesture = event;
    });
    root.addEventListener('pointercancel', () => { gesture = null; });
    root.addEventListener('pointerup', event => {
        if (gesture?.pointerId !== event.pointerId) return;
        const dx = event.clientX - gesture.clientX;
        const dy = event.clientY - gesture.clientY;
        gesture = null;
        if (Math.abs(dx) > Math.max(45, Math.abs(dy))) {
            suppressTap = true;
            advance(dx < 0 ? direction : -direction);
        }
    });
    root.addEventListener('click', event => {
        if (suppressTap && event.detail) event.preventDefault();
        suppressTap = false;
    });
    reduced.addEventListener('change', pause);
    document.addEventListener('visibilitychange', schedule);
    schedule();
})();
