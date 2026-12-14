<?php
/**
 * Librarian: δημιουργία και διαχείριση του καταλόγου βιβλίων.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Librarian μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_LIBRARIAN);

$pageTitle       = 'Διαχείριση βιβλίων';
$pagePurpose     = [
    'Προσθήκη νέου αντιτύπου στον κατάλογο.',
    'Επεξεργασία των στοιχείων ενός αντιτύπου.',
    'Διαγραφή αντιτύπου χωρίς ιστορικό δανεισμών.',
];
require __DIR__ . '/../includes/placeholder.php';
