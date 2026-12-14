<?php
/**
 * Librarian: προβολή των κρατήσεων των μελών.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Librarian μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_LIBRARIAN);

$pageTitle       = 'Κρατήσεις μελών';
$pagePurpose     = [
    'Λίστα με όλες τις ενεργές κρατήσεις ανά βιβλίο και μέλος.',
];
require __DIR__ . '/../includes/placeholder.php';
