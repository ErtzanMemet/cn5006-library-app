<?php
/**
 * Member: προβολή και ακύρωση των δικών του κρατήσεων.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Member μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_MEMBER);

$pageTitle       = 'Οι κρατήσεις μου';
$pagePurpose     = [
    'Λίστα με τις ενεργές κρατήσεις σας και την ημερομηνία λήξης τους.',
    'Ακύρωση μιας δικής σας κράτησης.',
];
require __DIR__ . '/../includes/placeholder.php';
