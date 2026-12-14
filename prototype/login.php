<?php
/**
 * Σελίδα σύνδεσης.
 *
 * Ελέγχει email και κωδικό στον server, επαληθεύει τον κωδικό με password_verify()
 * και, αν είναι σωστά, ξεκινά το session μέσω login_user() και πηγαίνει στο dashboard.
 * Ο ήδη συνδεδεμένος χρήστης μεταφέρεται κατευθείαν στο dashboard.
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/includes/config.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = post_value('email');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    // Επικύρωση των πεδίων στον server.
    if ($email === '') {
        $errors['email'] = 'Το email είναι υποχρεωτικό.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Συμπληρώστε ένα έγκυρο email.';
    }
    if ($password === '') {
        $errors['password'] = 'Ο κωδικός πρόσβασης είναι υποχρεωτικός.';
    }

    if (!csrf_is_valid()) {
        $errors['form'] = 'Η συνεδρία σας έληξε. Δοκιμάστε ξανά.';
    } elseif (empty($errors)) {
        $userModel = new User(Database::getConnection());
        $user      = $userModel->findByEmail($email);

        // Ίδιο μήνυμα είτε είναι λάθος το email είτε ο κωδικός
        if ($user !== null && password_verify($password, $user['password_hash'])) {
            login_user($user);
            set_flash('success', 'Καλώς ήρθατε ξανά, ' . $user['username'] . '!');
            redirect('dashboard.php');
        }

        $errors['form'] = 'Λάθος email ή κωδικός πρόσβασης.';
    }
}

$pageTitle   = 'Σύνδεση';
$pageScripts = [url('assets/js/validation.js')];
require __DIR__ . '/includes/header.php';
?>
<section class="container auth-page">
    <div class="card auth-card">
        <h1>Σύνδεση</h1>

        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form id="login-form" method="post" action="<?= e(url('login.php')) ?>" novalidate data-validate="login">
            <?php csrf_field(); ?>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>"
                       autocomplete="email" required aria-describedby="email-error">
                <?php field_error($errors, 'email'); ?>
            </div>

            <div class="field<?= isset($errors['password']) ? ' has-error' : '' ?>">
                <label for="password">Κωδικός πρόσβασης</label>
                <input type="password" id="password" name="password"
                       autocomplete="current-password" required aria-describedby="password-error">
                <?php field_error($errors, 'password'); ?>
            </div>

            <button class="btn btn-block" type="submit">Σύνδεση</button>
        </form>

        <p class="auth-switch">Πρώτη φορά εδώ; <a href="<?= e(url('register.php')) ?>">Δημιουργήστε λογαριασμό</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
