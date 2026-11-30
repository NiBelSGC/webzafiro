// Toggles the mobile navigation menu when the hamburger button is pressed.
document.addEventListener('DOMContentLoaded', function () {
    var hamburger = document.getElementById('hamburger');
    var nav = document.getElementById('nav');

    if (!hamburger || !nav) {
        return;
    }

    hamburger.addEventListener('click', function () {
        var isOpen = nav.classList.toggle('open');
        hamburger.classList.toggle('open', isOpen);
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
});