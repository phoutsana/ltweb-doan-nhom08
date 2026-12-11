(() => {
    const toggleUserDropdown = (trigger) => {
        const dropdown = trigger.closest('.fs-user-dropdown');
        if (!dropdown) {
            return;
        }

        const isOpen = dropdown.classList.toggle('is-open');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };

    const closeAllUserDropdowns = (exceptDropdown = null) => {
        document.querySelectorAll('.fs-user-dropdown.is-open').forEach((openDrop) => {
            if (openDrop === exceptDropdown) {
                return;
            }
            openDrop.classList.remove('is-open');
            const btn = openDrop.querySelector('.fs-user-trigger');
            if (btn) {
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    };

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }

        const trigger = target.closest('#fs-user-trigger, .fs-user-trigger');
        if (trigger) {
            event.preventDefault();
            event.stopPropagation();
            const currentDrop = trigger.closest('.fs-user-dropdown');
            closeAllUserDropdowns(currentDrop);
            toggleUserDropdown(trigger);
            return;
        }

        const insideMenu = target.closest('.fs-user-menu');
        if (!insideMenu) {
            closeAllUserDropdowns(null);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAllUserDropdowns(null);
        }
    });
})();