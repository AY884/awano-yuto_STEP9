document.addEventListener('DOMContentLoaded', function () {
    const confirm_forms = document.querySelectorAll('.js-confirm-form');

    confirm_forms.forEach(function (confirm_form) {
        confirm_form.addEventListener('submit', function (event) {
            const confirm_message = confirm_form.dataset.confirmMessage;

            if (!confirm(confirm_message)) {
                event.preventDefault();
            }
        });
    });
});