// Muestra el banner de cookies y guarda la preferencia en localStorage.
document.addEventListener('DOMContentLoaded', function () {
    var banner = document.getElementById('cookieBanner');
    var acceptButton = document.getElementById('cookieAccept');
    var rejectButton = document.getElementById('cookieReject');

    if (!banner) {
        return;
    }

    var consent = null;
    try {
        consent = localStorage.getItem('zafiro_cookie_consent');
    } catch (e) {
        consent = null;
    }

    function showBanner() {
        banner.classList.add('is-visible');
        banner.setAttribute('aria-hidden', 'false');
    }

    if (!consent) {
        showBanner();
    }

    function save(choice) {
        try {
            localStorage.setItem('zafiro_cookie_consent', choice);
        } catch (e) {
            // Ignorar errores de almacenamiento.
        }
        banner.classList.remove('is-visible');
        banner.setAttribute('aria-hidden', 'true');
    }

    if (acceptButton) {
        acceptButton.addEventListener('click', function () {
            save('accepted');
        });
    }

    if (rejectButton) {
        rejectButton.addEventListener('click', function () {
            save('rejected');
        });
    }

    var cookieSettings = document.getElementById('cookieSettings');
    if (cookieSettings) {
        cookieSettings.addEventListener('click', function (e) {
            e.preventDefault();
            try {
                localStorage.removeItem('zafiro_cookie_consent');
            } catch (e) {
                // Ignorar errores de almacenamiento.
            }
            showBanner();
        });
    }
});