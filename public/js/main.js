document.addEventListener('DOMContentLoaded', function () {
    // Dropdowns
    document.addEventListener('click', function (e) {
        const dropdownTrigger = e.target.closest('[data-toggle="dropdown"]');
        const currentDropdown = dropdownTrigger ? dropdownTrigger.closest('.dropdown') : null;

        // Close all other dropdowns
        document.querySelectorAll('.dropdown-content.show').forEach(content => {
            if (!currentDropdown || content !== currentDropdown.querySelector('.dropdown-content')) {
                content.classList.remove('show');
            }
        });

        // Toggle current dropdown
        if (dropdownTrigger) {
            const content = currentDropdown.querySelector('.dropdown-content');
            if (content) {
                content.classList.toggle('show');
            }
        }
    });

    // Mobile Menu
    const mobileMenuTrigger = document.querySelector('[data-toggle="mobile-menu"]');
    const mobileMenu = document.querySelector('[data-role="mobile-menu"]');

    if (mobileMenuTrigger && mobileMenu) {
        mobileMenuTrigger.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }
});
