<?php
/**
 * Librarian: καταχώριση δανεισμού.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Librarian μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_LIBRARIAN);

$pageTitle       = 'Καταχώριση δανεισμού';
$pagePurpose     = [
    'Μετατροπή μιας κράτησης μέλους σε δανεισμό με ημερομηνία επιστροφής.',
    'Εμφάνιση των κρατήσεων κάθε βιβλίου για επιλογή.',
];
require __DIR__ . '/../includes/placeholder.php';
