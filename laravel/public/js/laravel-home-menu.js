// LTW04 mobile menu v2: open the navigation container and its list together.
(() => {
    const button = document.querySelector('.fs-mobile-menu-btn[aria-controls="menu-chinh"]');
    const menu = document.getElementById('menu-chinh');
    const nav = menu && menu.closest('.fs-nav');
    if (!button || !menu || !nav) return;
    const setOpen = (open) => {
        nav.classList.toggle('is-open', open);
        menu.classList.toggle('mo', open);
        button.setAttribute('aria-expanded', String(open));
    };
    setOpen(false);
    button.addEventListener('click', () => setOpen(!nav.classList.contains('is-open')));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            setOpen(false);
            button.focus();
        }
    });
    document.documentElement.classList.add('js');
})();
