function initSidebarDropdown() {
    const dropdowns = document.querySelectorAll(
        '.sidebar-menu .menu-heading[data-dropdown="true"]'
    );

    dropdowns.forEach(function (heading) {
        if (heading.dataset.dropdownInitialized === 'true') {
            return;
        }

        heading.dataset.dropdownInitialized = 'true';

        heading.addEventListener('click', function () {
            heading.classList.toggle('open');
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSidebarDropdown);
} else {
    initSidebarDropdown();
}