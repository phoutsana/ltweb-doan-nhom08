// Keep the original mobile-menu behavior, without calling legacy PHP APIs.
document.documentElement.classList.add('js');
const nutMenu = document.querySelector('.nut-menu');
const menu = document.querySelector('.menu');
if (nutMenu && menu) {
    nutMenu.addEventListener('click', () => {
        nutMenu.setAttribute('aria-expanded', String(menu.classList.toggle('mo')));
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menu.classList.contains('mo')) {
            menu.classList.remove('mo');
            nutMenu.setAttribute('aria-expanded', 'false');
            nutMenu.focus();
        }
    });
}
