<?php
/**
 * Αρχικοποίηση της εφαρμογής. ΚΑΘΕ σελίδα κάνει require αυτό το αρχείο πρώτο,
 * πριν από οποιαδήποτε έξοδο (output).
 *
 * Ορίζει τις ρυθμίσεις, ξεκινά το session και φορτώνει τις κοινές
 * κλάσεις και συναρτήσεις, ώστε κάθε σελίδα να χρειάζεται μόνο μία γραμμή require_once.
 *
 * @package MunicipalLibrary
 */

// ---- Ρυθμίσεις βάσης δεδομένων ----
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'library_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- Ρυθμίσεις ιστότοπου ----
define('SITE_NAME', 'Δημοτική Βιβλιοθήκη');
/**
 * Βρίσκει μόνη της τη διαδρομή URL της εφαρμογής, 
 * ώστε η εφαρμογή να δουλεύει σε όποιον φάκελο του htdocs κι αν αντιγραφεί.
 *
 * @return string Η διαδρομή URL με '/' στο τέλος· '/library/' αν δεν μπορεί να βρεθεί.
 */
function detect_base_url(): string
{
    $appRoot    = realpath(dirname(__DIR__));
    $scriptFile = realpath($_SERVER['SCRIPT_FILENAME'] ?? '');
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

    if ($appRoot === false || $scriptFile === false || $scriptName === '') {
        return '/library/';
    }

    $appRoot    = rtrim(str_replace(DIRECTORY_SEPARATOR, '/', $appRoot), '/') . '/';
    $scriptFile = str_replace(DIRECTORY_SEPARATOR, '/', $scriptFile);

    if (stripos($scriptFile, $appRoot) !== 0) {
        return '/library/';
    }

    $relative = substr($scriptFile, strlen($appRoot));          // π.χ. 'member/catalogue.php'
    $base     = substr($scriptName, 0, -strlen($relative));      // π.χ. '/library/'

    return ($base === '' || $base === false) ? '/' : $base;
}

// Η διαδρομή URL της εφαρμογής στον server
define('BASE_URL', detect_base_url());

// Τοποθεσία της βιβλιοθήκης για τον χάρτη Leaflet.
define('LIBRARY_LAT', 37.9792);
define('LIBRARY_LNG', 23.7276);
define('LIBRARY_ADDRESS', 'Παπύρων 44, 105 52 Αθήνα');

//  Κωδικοί ρόλων (role ids)
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

// Κανόνες επικύρωσης, κοινοί για το register.php και την κλάση User
define('USERNAME_MIN', 3);
define('USERNAME_MAX', 30);
define('PASSWORD_MIN', 8);

// Σφάλματα: καταγράφονται όλα στο log του PHP, αλλά ΔΕΝ εμφανίζονται στη σελίδα,
// ώστε ο επισκέπτης να μη βλέπει διαδρομές αρχείων ή λεπτομέρειες του server.
// (Κατά την ανάπτυξη μπορείτε προσωρινά να βάλετε '1' για να τα βλέπετε.)
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Session (w08): ξεκινά πριν σταλεί οποιοδήποτε HTML, αλλιώς το cookie δεν στέλνεται.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,          
        'path'     => BASE_URL,
        'httponly' => true,       
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Κοινός κώδικας 
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
