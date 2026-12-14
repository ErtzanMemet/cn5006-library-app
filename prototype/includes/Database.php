<?php
/**
 * Σύνδεση με τη βάση δεδομένων
 *
 * @package MunicipalLibrary
 */
class Database
{
    /** @var PDO|null Η μοναδική κοινή σύνδεση, δημιουργείται την πρώτη φορά που χρειάζεται. */
    private static ?PDO $connection = null;

    /**
     * Επιστρέφει την κοινή σύνδεση PDO και την ανοίγει την πρώτη φορά.
     *
     * Τα σφάλματα πετούν PDOException (ERRMODE_EXCEPTION), οι εγγραφές
     * επιστρέφονται ως associative arrays και χρησιμοποιούνται πραγματικά
     * prepared statements.
     *
     * @return PDO Η σύνδεση με τη library_db.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

            try {
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Καταγράφουμε την πραγματική αιτία· ο επισκέπτης βλέπει μόνο ένα σύντομο μήνυμα.
                error_log('DB connection failed: ' . $e->getMessage());
                http_response_code(500);
                exit('Η βάση δεδομένων της βιβλιοθήκης δεν είναι διαθέσιμη αυτή τη στιγμή. '
                    . 'Ελέγξτε ότι το MySQL τρέχει στο XAMPP και ότι έχει γίνει εισαγωγή της library_db.');
            }
        }

        return self::$connection;
    }
}
