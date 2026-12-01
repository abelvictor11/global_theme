(() => {
    const mobile = window.matchMedia('(max-width: 959px)');
    const header = document.querySelector('.gp-masthead');
    if (!header) return;
    const menuButton = header.querySelector('.gp-masthead__toggle');
    const navigation = document.getElementById(menuButton.getAttribute('aria-controls'));
    const catalog = document.querySelector('[data-gp-catalog-details]');

    function connect(button, panel) {
        function setOpen(open) {
            button.setAttribute('aria-expanded', String(open));
            panel.hidden = !open;
        }

        setOpen(button.getAttribute('aria-expanded') === 'true');
        button.addEventListener('click', () => setOpen(panel.hidden));
        return setOpen;
    }

    const menuPanels = Array.from(navigation.querySelectorAll('li'), (item, index) => {
        const panel = item.querySelector(':scope > ul');
        const link = item.querySelector(':scope > a');
        if (!panel || !link) return null;

        panel.id ||= 'gp-navigation-submenu-' + index;
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'gp-disclosure gp-submenu-toggle';
        button.setAttribute('aria-controls', panel.id);
        button.setAttribute('aria-label', link.textContent.trim() + ' · ' + navigation.dataset.submenuLabel);
        link.after(button);

        return { button, panel, setOpen: connect(button, panel) };
    }).filter(Boolean);

    const setMenuOpen = connect(menuButton, navigation);
    menuButton.addEventListener('click', () => {
        if (navigation.hidden) menuPanels.forEach(({ setOpen }) => setOpen(false));
    });
    function syncLayout() {
        menuButton.hidden = !mobile.matches;
        setMenuOpen(!mobile.matches);
        menuPanels.forEach(({ setOpen }) => setOpen(false));
        if (catalog) catalog.open = !mobile.matches;
    }
    header.dataset.gpEnhanced = "";
    syncLayout();
    mobile.addEventListener('change', syncLayout);

    header.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const submenu = menuPanels.slice().reverse().find(({ button, panel }) =>
            !panel.hidden && (panel.contains(event.target) || button === event.target));
        if (submenu) {
            submenu.setOpen(false);
            submenu.button.focus();
        } else if (mobile.matches && !navigation.hidden) {
            setMenuOpen(false);
            menuButton.focus();
        } else {
            return;
        }
        event.preventDefault();
    });

    document.addEventListener('click', (event) => {
        if (!header.contains(event.target)) {
            menuPanels.forEach(({ setOpen }) => setOpen(false));
            if (mobile.matches) setMenuOpen(false);
        }
    });

    document.querySelectorAll('.gp-category-toggle').forEach((button) => {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        if (!panel) return;
        connect(button, panel);
        button.hidden = false;
    });
})();
