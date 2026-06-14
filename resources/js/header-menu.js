const headerBurger = document.querySelector('.header__burger');
const headerMenu = document.querySelector('.header__menu');

if (headerBurger && headerMenu) {
    const closeHeaderMenu = () => {
        headerBurger.setAttribute('aria-expanded', 'false');
        headerBurger.setAttribute('aria-label', 'Открыть меню');
        headerMenu.classList.remove('is-open');
    };

    headerBurger.addEventListener('click', () => {
        const isExpanded = headerBurger.getAttribute('aria-expanded') === 'true';

        headerBurger.setAttribute('aria-expanded', String(!isExpanded));
        headerBurger.setAttribute('aria-label', isExpanded ? 'Открыть меню' : 'Закрыть меню');
        headerMenu.classList.toggle('is-open', !isExpanded);
    });

    document.addEventListener('click', (event) => {
        if (!headerMenu.contains(event.target) && !headerBurger.contains(event.target)) {
            closeHeaderMenu();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 991) {
            closeHeaderMenu();
        }
    });
}
