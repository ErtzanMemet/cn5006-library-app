<?php
/**
 * Μοντέλο User: όλα τα queries στους πίνακες `users` και `roles`.
 *
 * Κάθε τιμή που έρχεται από τον επισκέπτη περνά από prepared statements με
 * ονομαστικά placeholders, ώστε να μην μπορεί ποτέ να αλλάξει το SQL
 * (καμία δυνατότητα SQL injection).
 *
 * @package MunicipalLibrary
 */
class User
{
    /** @var PDO Η κοινή σύνδεση με τη βάση δεδομένων. */
    private PDO $db;

    /**
     * @param PDO $db Η σύνδεση από το Database::getConnection().
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Βρίσκει χρήστη με βάση το email, για τη σύνδεση (login).
     *
     * @param string $email Το email που πληκτρολογήθηκε στη φόρμα σύνδεσης.
     * @return array|null Η εγγραφή του χρήστη (user_id, username, email, password_hash, role_id) ή null.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, username, email, password_hash, role_id
             FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    /**
     * Ελέγχει αν ένα username χρησιμοποιείται ήδη.
     *
     * @param string $username Το username που αναζητούμε.
     * @return bool True αν το χρησιμοποιεί ήδη άλλος λογαριασμός.
     */
    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Ελέγχει αν ένα email είναι ήδη καταχωρημένο.
     *
     * @param string $email Το email που αναζητούμε.
     * @return bool True αν το χρησιμοποιεί ήδη άλλος λογαριασμός.
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Ελέγχει τον κωδικό εγγραφής σε σχέση με τον κωδικό που είναι αποθηκευμένος
     * για τον ρόλο που επιλέχθηκε.
     *
     * @param int    $roleId Ο ρόλος που επιλέχθηκε στη φόρμα.
     * @param string $code   Ο κωδικός που πληκτρολογήθηκε στη φόρμα.
     * @return bool True αν ο κωδικός ανήκει σε αυτόν τον ρόλο.
     */
    public function registrationCodeMatches(int $roleId, string $code): bool
    {
        $stmt = $this->db->prepare('SELECT registration_code FROM roles WHERE role_id = :role_id');
        $stmt->execute([':role_id' => $roleId]);
        $expected = $stmt->fetchColumn();

        return $expected !== false && hash_equals((string) $expected, $code);
    }

    /**
     * Επιστρέφει όλους τους ρόλους για τη λίστα επιλογής της φόρμας εγγραφής.
     *
     * @return array Λίστα από ['role_id' => int, 'role_name' => string].
     */
    public function getRoles(): array
    {
        return $this->db->query('SELECT role_id, role_name FROM roles ORDER BY role_id')->fetchAll();
    }

    /**
     * Δημιουργεί νέο λογαριασμό. Ο κωδικός γίνεται hash εδώ και δεν
     * αποθηκεύεται ποτέ ως απλό κείμενο.
     *
     * @param string $username Το επικυρωμένο username.
     * @param string $email    Το επικυρωμένο email.
     * @param string $password Ο κωδικός από τη φόρμα (γίνεται hash πριν την αποθήκευση).
     * @param int    $roleId   ROLE_MEMBER ή ROLE_LIBRARIAN.
     * @return int Το user_id του νέου χρήστη.
     */
    public function create(string $username, string $email, string $password, int $roleId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );
        $stmt->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':role_id'       => $roleId,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Επικυρώνει τη φόρμα εγγραφής στον server.
     *
     * @param array $data Οι τιμές της φόρμας χωρίς κενά στα άκρα: username, email,
     *                    password, confirm_password, role_id, reg_code.
     * @return array Μηνύματα σφάλματος με κλειδί το όνομα του πεδίου· κενό αν όλα είναι σωστά.
     */
    public function validateRegistration(array $data): array
    {
        $errors = [];

        // Username: 3-30 γράμματα, ψηφία ή κάτω παύλα.
        $username = $data['username'];
        if ($username === '') {
            $errors['username'] = 'Το όνομα χρήστη είναι υποχρεωτικό.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{' . USERNAME_MIN . ',' . USERNAME_MAX . '}$/', $username)) {
            $errors['username'] = 'Το όνομα χρήστη πρέπει να έχει ' . USERNAME_MIN . '-' . USERNAME_MAX
                . ' χαρακτήρες: λατινικά γράμματα, αριθμούς ή _.';
        } elseif ($this->usernameExists($username)) {
            $errors['username'] = 'Αυτό το όνομα χρήστη χρησιμοποιείται ήδη.';
        }

        // Email: σωστή μορφή και να μην έχει ξαναχρησιμοποιηθεί.
        $email = $data['email'];
        if ($email === '') {
            $errors['email'] = 'Το email είναι υποχρεωτικό.';
        } elseif (strlen($email) > 100 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Συμπληρώστε ένα έγκυρο email.';
        } elseif ($this->emailExists($email)) {
            $errors['email'] = 'Υπάρχει ήδη λογαριασμός με αυτό το email.';
        }

        // Κωδικός: τουλάχιστον 8 χαρακτήρες, με ένα γράμμα και έναν αριθμό.
        $password = $data['password'];
        if ($password === '') {
            $errors['password'] = 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.';
        } elseif (strlen($password) < PASSWORD_MIN
            || !preg_match('/[A-Za-z]/', $password)
            || !preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον ' . PASSWORD_MIN
                . ' χαρακτήρες, με ένα γράμμα και έναν αριθμό.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'Ο κωδικός πρόσβασης πρέπει να έχει έως 72 χαρακτήρες.';
        }

        if ($data['confirm_password'] !== $password) {
            $errors['confirm_password'] = 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.';
        }

        // Ρόλος: μόνο οι δύο γνωστοί ρόλοι.
        $roleId = (int) $data['role_id'];
        if (!in_array($roleId, [ROLE_MEMBER, ROLE_LIBRARIAN], true)) {
            $errors['role_id'] = 'Επιλέξτε Μέλος ή Βιβλιοθηκονόμος.';
        }

        // Ο κωδικός εγγραφής πρέπει να ανήκει στον ρόλο που επιλέχθηκε.
        if ($data['reg_code'] === '') {
            $errors['reg_code'] = 'Ο κωδικός εγγραφής είναι υποχρεωτικός.';
        } elseif (!isset($errors['role_id'])
            && !$this->registrationCodeMatches($roleId, $data['reg_code'])) {
            $errors['reg_code'] = 'Λάθος κωδικός εγγραφής για τον ρόλο που επιλέξατε.';
        }

        return $errors;
    }
}
