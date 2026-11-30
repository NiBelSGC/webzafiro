// Highlights the active navigation link based on the current scroll position.
document.addEventListener('DOMContentLoaded', function () {
    var sections = document.querySelectorAll('section[id]');
    var links = document.querySelectorAll('.header__link[data-section]');

    function updateActive() {
        var scrollPos = window.scrollY + 140;
        var current = '';

        sections.forEach(function (section) {
            if (section.offsetTop <= scrollPos) {
                current = section.id;
            }
        });

        links.forEach(function (link) {
            var isActive = link.getAttribute('data-section') === current;
            link.classList.toggle('active', isActive);
        });
    }

    window.addEventListener('scroll', updateActive, { passive: true });
    updateActive();
});