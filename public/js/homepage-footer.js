(() => {
    const footer = document.querySelector('.charity-footer');
    const privacy = footer.querySelector('[aria-controls="mission-privacy"]');
    const dialog = document.getElementById('mission-privacy');
    privacy.addEventListener('click', () => {
        dialog.addEventListener('close', () => privacy.focus({preventScroll:true}), {once:true});
        dialog.showModal();
    });

    const floating = document.getElementById('backToTop');
    footer.querySelector('.cf-top').addEventListener('click', () => {
        document.querySelector('#mainNav .navbar-brand').focus({preventScroll:true});
        floating.click();
    });
    // Avoid covering footer links with the existing floating control.
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(entries => {
            floating.hidden = entries[entries.length - 1].isIntersecting;
        }).observe(footer);
    }
})();
