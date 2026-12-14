<?php
/**
 * Member: προβολή των δικών του ενεργών δανεισμών.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Member μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_MEMBER);

$pageTitle       = 'Οι δανεισμοί μου';
$pagePurpose     = [
    'Λίστα με τα βιβλία που έχετε δανειστεί.',
    'Η ημερομηνία επιστροφής κάθε δανεισμού.',
];
require __DIR__ . '/../includes/placeholder.php';
