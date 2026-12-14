<?php
/**
 * Member: περιήγηση στον κατάλογο βιβλίων.
 * Σελίδα του πίνακα ελέγχου: μόνο ένας Member μπορεί να την ανοίξει (RBAC).
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/../includes/config.php';
require_role(ROLE_MEMBER);

$pageTitle       = 'Κατάλογος βιβλίων';
$pagePurpose     = [
    'Αναζήτηση και περιήγηση σε όλα τα αντίτυπα της βιβλιοθήκης.',
    'Ένδειξη αν κάθε αντίτυπο είναι διαθέσιμο (χωρίς ενεργή κράτηση ή δανεισμό).',
    'Κράτηση ενός διαθέσιμου αντιτύπου.',
];
require __DIR__ . '/../includes/placeholder.php';
