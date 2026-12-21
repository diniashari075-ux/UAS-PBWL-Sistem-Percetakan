document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('wrapper');
    const toggleButtons = document.querySelectorAll('.menu-toggle');
    const sidebarLinks = document.querySelectorAll('#sidebar-wrapper nav a');
    const mobileBreakpoint = 768;

    if (!wrapper) return;

    function setSidebar(open) {
        wrapper.classList.toggle('toggled', open);
        document.body.classList.toggle('sidebar-open', open && window.innerWidth < mobileBreakpoint);

        toggleButtons.forEach(function (button) {
            if (button.hasAttribute('aria-expanded')) {
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        });
    }

    toggleButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            // Overlay dan tombol tutup selalu menutup menu; tombol navbar mengubah statusnya.
            if (button.classList.contains('sidebar-overlay') || button.closest('#sidebar-wrapper')) {
                setSidebar(false);
            } else {
                setSidebar(!wrapper.classList.contains('toggled'));
            }
        });
    });

    sidebarLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < mobileBreakpoint) setSidebar(false);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && wrapper.classList.contains('toggled')) {
            setSidebar(false);
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= mobileBreakpoint) {
            setSidebar(false);
        } else if (!wrapper.classList.contains('toggled')) {
            document.body.classList.remove('sidebar-open');
        }
    });
});
