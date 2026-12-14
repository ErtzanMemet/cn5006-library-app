/**
 * @file Επικύρωση των φορμών εγγραφής και σύνδεσης στον browser (w11).
 *
 * Οι κανόνες είναι ίδιοι με τους ελέγχους PHP στα includes/User.php και login.php.
 * Ο server ελέγχει πάντα ξανά, επειδή η JavaScript μπορεί να απενεργοποιηθεί.
 * Τα σφάλματα εμφανίζονται κάτω από κάθε πεδίο καθώς γράφει ο χρήστης και κατά την υποβολή.
 */
'use strict';

/** @const {number} Ίδια όρια με τα USERNAME_MIN / USERNAME_MAX / PASSWORD_MIN του config.php. */
const USERNAME_MIN = 3;
const USERNAME_MAX = 30;
const PASSWORD_MIN = 8;

/** @const {RegExp} Μόνο γράμματα, αριθμοί και κάτω παύλα. */
const USERNAME_PATTERN = /^[A-Za-z0-9_]+$/;

/** @const {RegExp} Απλός έλεγχος email: κείμενο@κείμενο.κείμενο χωρίς κενά. */
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/**
 * Κανόνες επικύρωσης για κάθε φόρμα. Κάθε κανόνας δέχεται την τιμή του πεδίου
 * και τη φόρμα, και επιστρέφει μήνυμα σφάλματος, ή κενό string αν η τιμή είναι σωστή.
 *
 * @type {Object<string, Object<string, function(string, HTMLFormElement): string>>}
 */
const RULES = {
    register: {
        username: function (value) {
            if (value === '') {
                return 'Το όνομα χρήστη είναι υποχρεωτικό.';
            }
            if (value.length < USERNAME_MIN || value.length > USERNAME_MAX || !USERNAME_PATTERN.test(value)) {
                return 'Το όνομα χρήστη πρέπει να έχει ' + USERNAME_MIN + '-' + USERNAME_MAX +
                    ' χαρακτήρες: λατινικά γράμματα, αριθμούς ή _.';
            }
            return '';
        },
        email: validateEmail,
        password: function (value) {
            if (value === '') {
                return 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.';
            }
            if (value.length < PASSWORD_MIN || !/[A-Za-z]/.test(value) || !/[0-9]/.test(value)) {
                return 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον ' + PASSWORD_MIN +
                    ' χαρακτήρες, με ένα γράμμα και έναν αριθμό.';
            }
            return '';
        },
        confirm_password: function (value, form) {
            if (value === '') {
                return 'Επιβεβαιώστε τον κωδικό πρόσβασης.';
            }
            return value === form.elements.password.value ? '' : 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.';
        },
        role_id: function (value) {
            return value === '' ? 'Επιλέξτε Μέλος ή Βιβλιοθηκονόμος.' : '';
        },
        reg_code: function (value) {
            // Ο πραγματικός κωδικός ελέγχεται μόνο στον server, οπότε δεν υπάρχει ποτέ μέσα στη σελίδα.
            return value === '' ? 'Ο κωδικός εγγραφής είναι υποχρεωτικός.' : '';
        }
    },
    login: {
        email: validateEmail,
        password: function (value) {
            return value === '' ? 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.' : '';
        }
    }
};

/**
 * Ελέγχει ένα πεδίο email (κοινό και για τις δύο φόρμες).
 *
 * @param {string} value Η τιμή του πεδίου χωρίς κενά στα άκρα.
 * @returns {string} Μήνυμα σφάλματος, ή '' αν είναι σωστό.
 */
function validateEmail(value) {
    if (value === '') {
        return 'Το email είναι υποχρεωτικό.';
    }
    return EMAIL_PATTERN.test(value) ? '' : 'Συμπληρώστε ένα έγκυρο email.';
}

/**
 * Εμφανίζει ή καθαρίζει το μήνυμα σφάλματος ενός πεδίου.
 *
 * @param {HTMLElement} field   Το input ή το select.
 * @param {string}      message Το κείμενο του σφάλματος, ή '' για καθάρισμα.
 * @returns {void}
 */
function showFieldError(field, message) {
    const wrapper = field.closest('.field');
    const errorBox = document.getElementById(field.name + '-error');

    if (errorBox) {
        errorBox.textContent = message;
    }
    if (wrapper) {
        wrapper.classList.toggle('has-error', message !== '');
    }
    field.setAttribute('aria-invalid', message !== '' ? 'true' : 'false');
}

/**
 * Επικυρώνει ένα πεδίο με τον κανόνα του και εμφανίζει το αποτέλεσμα.
 *
 * @param {HTMLFormElement} form  Η φόρμα στην οποία ανήκει το πεδίο.
 * @param {string}          name  Το όνομα του πεδίου (κλειδί στο RULES).
 * @param {Object}          rules Οι κανόνες αυτής της φόρμας.
 * @returns {boolean} True αν το πεδίο είναι σωστό.
 */
function validateField(form, name, rules) {
    const field = form.elements[name];
    // Οι κωδικοί ελέγχονται ακριβώς όπως γράφτηκαν· στα άλλα πεδία γίνεται trim όπως στην PHP.
    const value = field.type === 'password' ? field.value : field.value.trim();
    const message = rules[name](value, form);

    showFieldError(field, message);
    return message === '';
}

/**
 * Συνδέει την επικύρωση σε μια φόρμα που έχει attribute data-validate.
 * Τα πεδία ελέγχονται όταν χάνουν το focus, και ξανά σε κάθε πλήκτρο αφού
 * δείξουν σφάλμα. Κατά την υποβολή ελέγχονται όλα τα πεδία· αν κάποιο αποτύχει,
 * η φόρμα δεν στέλνεται και το πρώτο λάθος πεδίο παίρνει το focus.
 *
 * @param {HTMLFormElement} form Το στοιχείο της φόρμας.
 * @returns {void}
 */
function initFormValidation(form) {
    const rules = RULES[form.dataset.validate];
    if (!rules) {
        return;
    }

    Object.keys(rules).forEach(function (name) {
        const field = form.elements[name];
        if (!field) {
            return;
        }
        field.addEventListener('blur', function () {
            validateField(form, name, rules);
        });
        field.addEventListener('input', function () {
            if (field.getAttribute('aria-invalid') === 'true') {
                validateField(form, name, rules);
            }
        });
    });

    form.addEventListener('submit', function (event) {
        let firstInvalid = null;

        Object.keys(rules).forEach(function (name) {
            if (form.elements[name] && !validateField(form, name, rules) && firstInvalid === null) {
                firstInvalid = form.elements[name];
            }
        });

        if (firstInvalid !== null) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-validate]').forEach(initFormValidation);
});
