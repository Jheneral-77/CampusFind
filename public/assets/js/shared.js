const menu = document.querySelector('.menu');
if (menu) {
    menu.hidden = false;
    menu.addEventListener('click', () => {
        menu.setAttribute('aria-expanded', String(menu.getAttribute('aria-expanded') !== 'true'));
    });
}
