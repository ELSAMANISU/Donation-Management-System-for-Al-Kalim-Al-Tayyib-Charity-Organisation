(() => {
  if (typeof window.matchMedia !== 'function') return;
  const desktop = window.matchMedia('(min-width: 1200px)');
  const wide = window.matchMedia('(min-width: 1800px)');
  document.querySelectorAll('#impactAreas [data-home-carousel], #donationCases [data-home-carousel]').forEach(root => {
    const items = [...root.querySelectorAll('[data-carousel-item]')];
    try {
      const baseSize = Number(root.dataset.pageSize);
      const wideSize = Number(root.dataset.widePageSize) || baseSize;
      let size = wide.matches ? wideSize : baseSize;
      const step = Number(root.dataset.step);
      const pagedCategories = step === baseSize;
      const batchSize = Number(root.dataset.batchSize);
      const track = root.querySelector('[data-carousel-track]');
      const scroller = !pagedCategories && track?.parentElement;
      const previous = root.querySelector('[data-carousel-previous]');
      const next = root.querySelector('[data-carousel-next]');
      const position = root.querySelector('[data-carousel-position]');
      const status = root.querySelector('[data-carousel-status]');
      if (!track || !previous || !next || !status || !size || !step || !batchSize) return;
      const keys = new Set(items.map(item => item.dataset.carouselKey));
      let cursor = root.dataset.nextCursor || null;
      let start = 0;
      let loading = false;
      const last = () => step === size
        ? Math.floor(Math.max(0, items.length - 1) / size) * size
        : Math.max(0, items.length - size);
      const mobile = () => scroller && !desktop.matches;
      const atEnd = () => Math.abs(scroller.scrollLeft) + scroller.clientWidth >= scroller.scrollWidth - 1;
      const slide = direction => {
        if (items.length < 2) return;
        const distance = items[1].offsetLeft - items[0].offsetLeft;
        scroller.scrollBy({
          left: direction * distance,
          behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
        });
      };
      const render = () => {
        const active = desktop.matches;
        const controls = mobile()
          ? (items.length > 1 && scroller.scrollWidth > scroller.clientWidth) || cursor !== null
          : active && (items.length > size || cursor !== null);
        root.classList.toggle('is-enhanced', active);
        root.classList.toggle('has-controls', controls);
        root.setAttribute('aria-busy', String(loading));
        items.forEach((item, index) => {
          const hidden = active && (index < start || index >= start + size);
          if (item.hidden && !hidden && !item.dataset.reveal) item.dataset.carouselReturn = '';
          item.hidden = hidden;
        });
        previous.hidden = !controls;
        next.hidden = !controls && !(pagedCategories && !active && cursor);
        previous.disabled = loading || (mobile() ? Math.abs(scroller.scrollLeft) < 1 : start === 0);
        next.disabled = loading || ((mobile() ? atEnd() : start >= last()) && cursor === null);
        if (position) {
          position.hidden = !controls || !active;
          position.textContent = `${start + 1}–${Math.min(start + size, items.length)} / ${items.length}${cursor ? '+' : ''}`;
        }
      };
      const load = async () => {
        loading = true;
        status.hidden = false;
        status.textContent = status.dataset.loadingText;
        render();
        try {
          const url = new URL(root.dataset.batchUrl, window.location.href);
          url.searchParams.set('cursor', cursor);
          const response = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin', cache: 'no-store' });
          if (!response.ok) throw new Error('Batch unavailable');
          const data = await response.json();
          if (typeof data.html !== 'string' || typeof data.has_more !== 'boolean'
            || !(data.next_cursor === null || (typeof data.next_cursor === 'string' && data.next_cursor.length > 0))
            || data.has_more !== (data.next_cursor !== null)) throw new Error('Invalid batch');
          const template = document.createElement('template');
          template.innerHTML = data.html;
          const cards = [...template.content.children];
          if (cards.length > batchSize || cards.some(card => !card.matches('[data-carousel-item][data-carousel-key]') || !card.dataset.carouselKey)) {
            throw new Error('Invalid cards');
          }
          cards.forEach(card => {
            if (!keys.has(card.dataset.carouselKey)) {
              keys.add(card.dataset.carouselKey);
              track.append(card);
              items.push(card);
            }
          });
          cursor = data.next_cursor;
          status.hidden = true;
          return true;
        } catch {
          status.textContent = status.dataset.errorText;
          return false;
        } finally {
          loading = false;
          render();
        }
      };
      previous.addEventListener('click', () => {
        if (loading) return;
        if (mobile()) return slide(-1);
        start = Math.max(0, start - step);
        status.hidden = true;
        render();
      });
      next.addEventListener('click', async () => {
        if (loading || next.disabled) return;
        if (mobile()) {
          if (atEnd() && cursor && !(await load())) return;
          if (!atEnd()) slide(1);
          return;
        }
        if (!desktop.matches && pagedCategories) {
          await load();
          return;
        }
        const wanted = start + step;
        const needsBatch = step === size ? wanted >= items.length : wanted + size >= items.length;
        if (cursor && needsBatch && !(await load())) return;
        if (desktop.matches) start = Math.min(last(), wanted);
        status.hidden = true;
        render();
      });
      if (scroller) {
        scroller.addEventListener('scroll', () => {
          if (!mobile()) return;
          previous.disabled = loading || Math.abs(scroller.scrollLeft) < 1;
          next.disabled = loading || (atEnd() && !cursor);
        }, { passive: true });
        window.addEventListener('resize', render);
      }
      desktop.addEventListener('change', () => { start = 0; render(); });
      wide.addEventListener('change', () => {
        size = wide.matches ? wideSize : baseSize;
        start = Math.min(start, last());
        render();
      });
      render();
    } catch {
      // An initialization failure must leave the server-rendered cards available.
      items.forEach(item => { item.hidden = false; });
      root.classList.remove('is-enhanced', 'has-controls');
      root.querySelectorAll('button').forEach(button => { button.hidden = true; });
    }
  });
})();
