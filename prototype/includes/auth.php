<?php
/**
 * Βοηθητικές συναρτήσεις για αυθεντικοποίηση και έλεγχο πρόσβασης με βάση
 * τον ρόλο (RBAC) (w08: sessions).
 *
 * Μετά το login το session κρατά ακριβώς τρεις τιμές:
 *   $_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']
 * Κάθε προστατευμένη σελίδα καλεί πρώτα τη require_login() ή τη require_role().
 *
 * @package MunicipalLibrary
 */

/**
 * Υπάρχει συνδεδεμένος χρήστης σε αυτό το session;
 *
 * @return bool True αν το user_id υπάρχει στο session.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Ο ρόλος (role id) του συνδεδεμένου χρήστη.
 *
 * @return int|null ROLE_MEMBER, ROLE_LIBRARIAN, ή null αν δεν έχει συνδεθεί.
 */
function current_role(): ?int
{
    return is_logged_in() ? (int) $_SESSION['role_id'] : null;
}

/**
 * Το όνομα προς εμφάνιση ενός ρόλου.
 *
 * @param int|null $roleId Ο κωδικός του ρόλου.
 * @return string 'Μέλος', 'Βιβλιοθηκονόμος' ή 'Επισκέπτης'.
 */
function role_name(?int $roleId): string
{
    switch ($roleId) {
        case ROLE_MEMBER:
            return 'Μέλος';
        case ROLE_LIBRARIAN:
            return 'Βιβλιοθηκονόμος';
        default:
            return 'Επισκέπτης';
    }
}

/**
 * Ξεκινά το session για έναν χρήστη του οποίου ο κωδικός μόλις επαληθεύτηκε.
 *
 * Η session_regenerate_id(true) δίνει στον χρήστη νέο session id και
 * διαγράφει το παλιό, κάτι που αποτρέπει επιθέσεις "session fixation".
 *
 * @param array $user Εγγραφή από τον πίνακα users (user_id, username, role_id).
 * @return void
 */
function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']  = (int) $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id']  = (int) $user['role_id'];
}

/**
 * Τερματίζει πλήρως το session: το αδειάζει, διαγράφει το cookie και το
 * καταστρέφει στον server.
 *
 * @return void
 */
function logout_user(): void
{
    session_unset();

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }

    session_destroy();
}

/**
 * Προστασία για σελίδες που χρειάζονται οποιονδήποτε συνδεδεμένο χρήστη.
 * Χωρίς login -> ανακατεύθυνση στη σελίδα σύνδεσης.
 *
 * @return void
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('info', 'Συνδεθείτε για να συνεχίσετε.');
        redirect('login.php');
    }
}

/**
 * Προστασία για σελίδες που ανήκουν σε έναν μόνο ρόλο.
 * Χωρίς login -> σελίδα σύνδεσης. Λάθος ρόλος -> HTTP 403 "Forbidden Action".
 *
 * @param int $roleId ROLE_MEMBER ή ROLE_LIBRARIAN.
 * @return void
 */
function require_role(int $roleId): void
{
    require_login();

    if (current_role() !== $roleId) {
        http_response_code(403);
        $pageTitle = 'Forbidden Action';
        require __DIR__ . '/forbidden.php';
        exit;
    }
}

/**
 * Το μενού του dashboard για έναν ρόλο. Κάθε ρόλος βλέπει μόνο τις δικές του
 * σελίδες, που προστατεύονται με require_role().
 *
 * @param int|null $roleId Ο ρόλος του συνδεδεμένου χρήστη.
 * @return array Λίστα από ['label' => string, 'path' => string, 'icon' => string].
 */
function dashboard_menu(?int $roleId): array
{
    $menu = [
        ['label' => 'Πίνακας ελέγχου', 'path' => 'dashboard.php', 'icon' => '🏠'],
    ];

    if ($roleId === ROLE_MEMBER) {
        $menu[] = ['label' => 'Κατάλογος βιβλίων',  'path' => 'member/catalogue.php',    'icon' => '📚'];
        $menu[] = ['label' => 'Οι κρατήσεις μου',   'path' => 'member/reservations.php', 'icon' => '🔖'];
        $menu[] = ['label' => 'Οι δανεισμοί μου',   'path' => 'member/loans.php',        'icon' => '📖'];
        $menu[] = ['label' => 'Ιστορικό δανεισμών', 'path' => 'member/history.php',      'icon' => '🕘'];
    } elseif ($roleId === ROLE_LIBRARIAN) {
        $menu[] = ['label' => 'Διαχείριση βιβλίων',   'path' => 'librarian/books.php',        'icon' => '📚'];
        $menu[] = ['label' => 'Κρατήσεις μελών',      'path' => 'librarian/reservations.php', 'icon' => '🔖'];
        $menu[] = ['label' => 'Καταχώριση δανεισμού', 'path' => 'librarian/loans.php',        'icon' => '📖'];
        $menu[] = ['label' => 'Καταχώριση επιστροφής', 'path' => 'librarian/returns.php',      'icon' => '↩️'];
    }

    return $menu;
}
