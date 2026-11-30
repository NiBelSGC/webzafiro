// Smooth scroll for anchor links in the navigation menu.
// Handles in-page navigation and closes the mobile menu after selection.
document.addEventListener('DOMContentLoaded', function () {
    var links = document.querySelectorAll('a[href^="#"]');

    links.forEach(function (link) {
        link.addEventListener('click', function (event) {
            var targetId = this.getAttribute('href');

            if (!targetId || targetId === '#') {
                return;
            }

            var target = document.querySelector(targetId);

            if (target) {
                event.preventDefault();

                var header = document.getElementById('header');
                var offset = header ? header.offsetHeight : 0;
                var top = target.getBoundingClientRect().top + window.pageYOffset - offset;

                window.scrollTo({ top: top, behavior: 'smooth' });

                var nav = document.getElementById('nav');
                var hamburger = document.getElementById('hamburger');

                if (nav && nav.classList.contains('open')) {
                    nav.classList.remove('open');
                    hamburger.classList.remove('open');
                    hamburger.setAttribute('aria-expanded', 'false');
                }
            }
        });
    });
});