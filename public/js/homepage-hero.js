(() => {
  const root = document.getElementById('heroCarousel');
  const button = root?.querySelector('[data-hero-playback]');
  if (!root || !button || !window.bootstrap?.Carousel || !window.matchMedia) return;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const carousel = window.bootstrap.Carousel.getOrCreateInstance(root, { interval: 7000, ride: false, pause: 'hover' });
  let playing = !reduced.matches;
  const render = () => {
    if (reduced.matches) playing = false;
    button.disabled = reduced.matches;
    if (playing && !document.hidden && !reduced.matches) carousel.cycle();
    else carousel.pause();
    button.textContent = playing ? button.dataset.pause : button.dataset.play;
    button.setAttribute('aria-pressed', String(playing));
  };
  const pause = () => { playing = false; render(); };
  button.hidden = false;
  button.addEventListener('click', () => { playing = !playing; render(); });
  // User navigation and focus stop automatic advancement until explicitly resumed.
  root.querySelectorAll('[data-bs-slide], [data-bs-slide-to], .btn-hero').forEach(control => control.addEventListener('click', pause));
  root.addEventListener('keydown', event => { if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') pause(); });
  root.addEventListener('focusin', event => { if (event.target !== button) pause(); });
  root.addEventListener('pointerdown', event => { if (event.target !== button) pause(); });
  reduced.addEventListener('change', () => { if (reduced.matches) playing = false; render(); });
  document.addEventListener('visibilitychange', render);
  render();
})();
