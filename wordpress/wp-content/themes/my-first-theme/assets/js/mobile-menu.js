/**
 * Mobile Menu Toggle
 *
 * Handles hamburger menu open/close on mobile devices.
 */

document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const primaryMenu = document.querySelector('.primary-menu');

    // Toggle menu when hamburger button is clicked
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenuToggle.classList.toggle('active');
            primaryMenu.classList.toggle('active');
        });
    }

    // Close menu when a link is clicked
    const menuLinks = primaryMenu ? primaryMenu.querySelectorAll('a') : [];
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            mobileMenuToggle.classList.remove('active');
            primaryMenu.classList.remove('active');
        });
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.site-header-top')) {
            mobileMenuToggle.classList.remove('active');
            primaryMenu.classList.remove('active');
        }
    });
});
