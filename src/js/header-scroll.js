// Adds a solid background to the header once the user scrolls down.
document.addEventListener('DOMContentLoaded', function () {
    var header = document.getElementById('header');

    if (!header) {
        return;
    }

    function onScroll() {
        if (window.scrollY > 40) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});