<?php
/**
 * Γενικές βοηθητικές συναρτήσεις που χρησιμοποιούνται σε κάθε σελίδα.
 *
 * @package MunicipalLibrary
 */

/**
 * Κάνει escape κείμενο για ασφαλή εμφάνιση σε HTML (προστασία από XSS).
 *
 * @param string|int|null $value Οποιαδήποτε τιμή ήρθε από τον χρήστη ή τη βάση.
 * @return string Το κείμενο μετά το escape.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Φτιάχνει την πλήρη διαδρομή URL μέσα στην εφαρμογή.
 *
 * @param string $path Διαδρομή σε σχέση με τη ρίζα της εφαρμογής, π.χ. 'login.php'.
 * @return string Για παράδειγμα '/library/login.php'.
 */
function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/**
 * Στέλνει header ανακατεύθυνσης (redirect) και σταματά το script.
 *
 * @param string $path Διαδρομή σε σχέση με τη ρίζα της εφαρμογής.
 * @return void Δεν επιστρέφει ποτέ: το exit σταματά το script.
 */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Αποθηκεύει στο session ένα μήνυμα μίας χρήσης, που εμφανίζεται στην επόμενη σελίδα.
 *
 * @param string $type    'success', 'error' ή 'info' (χρησιμοποιείται ως κλάση CSS).
 * @param string $message Το κείμενο που θα εμφανιστεί.
 * @return void
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Διαβάζει και διαγράφει το μήνυμα μίας χρήσης, αν υπάρχει.
 *
 * @return array|null ['type' => string, 'message' => string] ή null.
 */
function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Διαβάζει ένα πεδίο του POST ως string χωρίς κενά στα άκρα.
 *
 * @param string $key Το όνομα του πεδίου.
 * @return string Η τιμή, ή '' αν δεν στάλθηκε.
 */
function post_value(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

/**
 * Επιστρέφει το CSRF token αυτού του session και το δημιουργεί την πρώτη φορά.
 *
 * @return string Token 64 δεκαεξαδικών χαρακτήρων.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Τυπώνει το κρυφό πεδίο input με το CSRF token μέσα σε μια φόρμα.
 *
 * @return void
 */
function csrf_field(): void
{
    echo '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Ελέγχει το CSRF token που στάλθηκε με μια φόρμα POST.
 *
 * @return bool True αν το token ταιριάζει με αυτό του session.
 */
function csrf_is_valid(): bool
{
    $sent = post_value('csrf_token');

    return $sent !== '' && hash_equals(csrf_token(), $sent);
}

/**
 * Τυπώνει το μήνυμα σφάλματος κάτω από ένα πεδίο της φόρμας, αν υπάρχει.
 *
 * @param array  $errors Τα σφάλματα με κλειδί το όνομα του πεδίου.
 * @param string $field  Το όνομα του πεδίου.
 * @return void
 */
function field_error(array $errors, string $field): void
{
    $message = $errors[$field] ?? '';
    echo '<p class="field-error" id="' . e($field) . '-error" aria-live="polite">' . e($message) . '</p>';
}
