const menuToggle = document.querySelector('[data-book-menu-toggle]');
const menuPanel = document.querySelector('[data-book-menu]');

if (menuToggle && menuPanel) {
    const setMenu = (open) => {
        menuToggle.dataset.open = String(open);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuPanel.dataset.open = String(open);
    };

    menuToggle.addEventListener('click', () => {
        setMenu(menuToggle.dataset.open !== 'true');
    });

    menuPanel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenu(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.dataset.open === 'true') {
            setMenu(false);
            menuToggle.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768 && menuToggle.dataset.open === 'true') {
            setMenu(false);
        }
    });
}
