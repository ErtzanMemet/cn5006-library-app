<?php
/**
 * Librarian: καταχώριση επιστροφής βιβλίου.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Librarian μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_LIBRARIAN);

$pageTitle       = 'Καταχώριση επιστροφής';
$pagePurpose     = [
    'Λίστα με τους ενεργούς δανεισμούς.',
    'Καταχώριση της ημερομηνίας επιστροφής, ώστε το αντίτυπο να γίνει ξανά διαθέσιμο.',
];
require __DIR__ . '/../includes/placeholder.php';
