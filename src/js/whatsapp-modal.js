// Opens and closes the WhatsApp contact modal.
document.addEventListener('DOMContentLoaded', function () {
    var floatButton = document.getElementById('whatsappFloat');
    var modal = document.getElementById('whatsappModal');
    var closeButton = document.getElementById('whatsappClose');

    if (!floatButton || !modal) {
        return;
    }

    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        floatButton.setAttribute('aria-expanded', 'true');
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        floatButton.setAttribute('aria-expanded', 'false');
    }

    floatButton.addEventListener('click', function () {
        if (modal.classList.contains('is-open')) {
            closeModal();
        } else {
            openModal();
        }
    });

    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }

    document.addEventListener('click', function (event) {
        if (!modal.classList.contains('is-open')) {
            return;
        }
        var clickedInsideModal = modal.contains(event.target);
        var clickedButton = floatButton.contains(event.target);
        if (!clickedInsideModal && !clickedButton) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
});