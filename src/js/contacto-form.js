// Maneja el envío del formulario de contacto por AJAX.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('.contact__form');
    var submitBtn = document.getElementById('contactSubmit');
    var modal = document.getElementById('contactModal');
    var modalClose = document.getElementById('contactModalClose');

    if (!form || !submitBtn) {
        return;
    }

    function setSubmitting(isSubmitting) {
        if (isSubmitting) {
            submitBtn.disabled = true;
            submitBtn.dataset.originalText = submitBtn.value;
            submitBtn.innerHTML = '<span class="contact__spinner"></span> Enviando...';
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.originalText || 'Enviar mensaje';
        }
    }

    function showModal() {
        if (!modal) return;
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
    }

    function hideModal() {
        if (!modal) return;
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
        if (modalClose) {
            modalClose.blur();
        }
    }

    if (modalClose) {
        modalClose.addEventListener('click', hideModal);
    }
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                hideModal();
            }
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Validación básica en el cliente.
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        setSubmitting(true);

        var formData = new FormData(form);

        fetch(form.getAttribute('action') || '/inicio', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                setSubmitting(false);
                if (data && data.csrf) {
                    var csrfInput = form.querySelector('input[name="csrf_token"]');
                    if (csrfInput) {
                        csrfInput.value = data.csrf;
                    }
                }
                if (data && data.ok) {
                    form.reset();
                    showModal();
                } else {
                    var msg = (data && data.errores && data.errores.length)
                        ? data.errores.join('\n')
                        : 'No se pudo enviar el mensaje. Inténtalo de nuevo.';
                    if (data && data.debug) {
                        msg += '\n\nDetalle: ' + data.debug;
                    }
                    alert(msg);
                }
            })
            .catch(function () {
                setSubmitting(false);
                alert('Ocurrió un error al enviar el mensaje. Inténtalo de nuevo.');
            });
    });
});
