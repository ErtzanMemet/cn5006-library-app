<?php
/**
 * Member: προβολή των δικών του παλαιότερων δανεισμών.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Member μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_MEMBER);

$pageTitle       = 'Ιστορικό δανεισμών';
$pagePurpose     = [
    'Λίστα με τα βιβλία που δανειστήκατε και επιστρέψατε, με ημερομηνίες.',
];
require __DIR__ . '/../includes/placeholder.php';
