/**
 * Ελεγχος εγκυροτητας της φορμας εγγραφης στον browser.
 */
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('register-form');
    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        const errors = validateRegisterForm(form);
        showErrors(form, errors);

        if (Object.keys(errors).length > 0) {
            event.preventDefault();
        }
    });
});

/**
 * @param {HTMLFormElement}
 * @returns {Object}
 */
function validateRegisterForm(form) {
    const errors = {};

    const username = form.username.value.trim();
    const email = form.email.value.trim();
    const password = form.password.value;
    const confirm = form.password_confirm.value;
    const role = form.role_id.value;
    const code = form.registration_code.value.trim();

    if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) {
        errors.username = 'Το username πρέπει να έχει 3–50 χαρακτήρες (λατινικά, αριθμοί ή _).';
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.email = 'Μη έγκυρο email.';
    }

    if (password.length < 8) {
        errors.password = 'Το password πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    }

    if (password !== confirm) {
        errors.password_confirm = 'Τα password δεν ταιριάζουν.';
    }

    if (role === '') {
        errors.role_id = 'Επιλέξτε ρόλο.';
    }

    if (code === '') {
        errors.registration_code = 'Συμπληρώστε τον κωδικό εγγραφής.';
    }

    return errors;
}

/**
 * Γραφει τα μηνυματα λαθους κατω απο καθε πεδιο
 *
 * @param {HTMLFormElement}
 * @param {Object}
 */
function showErrors(form, errors) {
    form.querySelectorAll('.field-error').forEach(function (element) {
       const fieldName = element.id.replace('-error', '');
       element.textContent = errors[fieldName] || '';
    });
}