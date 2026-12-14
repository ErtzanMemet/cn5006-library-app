/**
 * @file Κοινή συμπεριφορά του UI σε κάθε σελίδα.
 * Ανοίγει και κλείνει το μενού στο κινητό με το κουμπί hamburger.
 */
'use strict';

/**
 * Συνδέει το κουμπί hamburger με το κύριο μενού.
 * Σε μικρές οθόνες το μενού είναι κρυφό μέχρι να πατηθεί το κουμπί· το aria-expanded
 * ενημερώνεται ώστε οι αναγνώστες οθόνης να ξέρουν αν το μενού είναι ανοιχτό.
 * Το πλήκτρο Escape κλείνει το μενού.
 *
 * @returns {void}
 */
function initNavToggle() {
    const button = document.querySelector('.nav-toggle');
    const nav = document.getElementById('main-nav');
    if (!button || !nav) {
        return;
    }

    button.addEventListener('click', function () {
        const isOpen = nav.classList.toggle('open');
        button.setAttribute('aria-expanded', String(isOpen));
    });

    // Κλείσιμο του μενού με το πλήκτρο Escape (προσβασιμότητα από το πληκτρολόγιο).
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && nav.classList.contains('open')) {
            nav.classList.remove('open');
            button.setAttribute('aria-expanded', 'false');
            button.focus();
        }
    });
}

document.addEventListener('DOMContentLoaded', initNavToggle);
