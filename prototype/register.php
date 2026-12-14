<?php
/**
 * Σελίδα εγγραφής.
 *
 * Ροή: φόρμα -> επικύρωση με JavaScript στον browser (assets/js/validation.js)
 *      -> επικύρωση με PHP εδώ (User::validateRegistration)
 *      -> ο κωδικός εγγραφής πρέπει να ταιριάζει με τον ρόλο που επιλέχθηκε
 *      -> password_hash() -> INSERT με prepared statement -> σελίδα σύνδεσης.
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/includes/config.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$userModel = new User(Database::getConnection());
$roles     = $userModel->getRoles();
$errors    = [];
$values    = ['username' => '', 'email' => '', 'role_id' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username'         => post_value('username'),
        'email'            => post_value('email'),
        'password'         => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'role_id'          => post_value('role_id'),
        'reg_code'         => strtoupper(post_value('reg_code')),
    ];
    $data['password']         = is_string($data['password']) ? $data['password'] : '';
    $data['confirm_password'] = is_string($data['confirm_password']) ? $data['confirm_password'] : '';

    $values = array_intersect_key($data, $values);

    if (!csrf_is_valid()) {
        $errors['form'] = 'Η συνεδρία σας έληξε. Υποβάλετε ξανά τη φόρμα.';
    } else {
        $errors = $userModel->validateRegistration($data);
    }

    if (empty($errors)) {
        try {
            $userModel->create($data['username'], $data['email'], $data['password'], (int) $data['role_id']);
            set_flash('success', 'Η εγγραφή ολοκληρώθηκε. Μπορείτε τώρα να συνδεθείτε ως '
                . role_name((int) $data['role_id']) . '.');
            redirect('login.php');
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }
            $errors['form'] = 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη. Δοκιμάστε άλλο.';
        }
    }
}

$pageTitle   = 'Εγγραφή';
$pageScripts = [url('assets/js/validation.js')];
require __DIR__ . '/includes/header.php';
?>
<section class="container auth-page">
    <div class="card auth-card">
        <h1>Δημιουργία λογαριασμού</h1>
        <p class="muted">Χρειάζεστε τον κωδικό εγγραφής που σας έδωσε η βιβλιοθήκη.</p>

        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
        <?php elseif (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">Διορθώστε τα πεδία που επισημαίνονται.</div>
        <?php endif; ?>

        <form id="register-form" method="post" action="<?= e(url('register.php')) ?>" novalidate data-validate="register">
            <?php csrf_field(); ?>

            <div class="field<?= isset($errors['username']) ? ' has-error' : '' ?>">
                <label for="username">Όνομα χρήστη</label>
                <input type="text" id="username" name="username" value="<?= e($values['username']) ?>"
                       autocomplete="username" required
                       minlength="<?= USERNAME_MIN ?>" maxlength="<?= USERNAME_MAX ?>"
                       aria-describedby="username-error">
                <?php field_error($errors, 'username'); ?>
            </div>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($values['email']) ?>"
                       autocomplete="email" required maxlength="100" aria-describedby="email-error">
                <?php field_error($errors, 'email'); ?>
            </div>

            <div class="field<?= isset($errors['password']) ? ' has-error' : '' ?>">
                <label for="password">Κωδικός πρόσβασης</label>
                <input type="password" id="password" name="password" autocomplete="new-password"
                       required minlength="<?= PASSWORD_MIN ?>" maxlength="72"
                       aria-describedby="password-hint password-error">
                <p class="hint" id="password-hint">Τουλάχιστον <?= PASSWORD_MIN ?> χαρακτήρες, με ένα γράμμα και έναν αριθμό.</p>
                <?php field_error($errors, 'password'); ?>
            </div>

            <div class="field<?= isset($errors['confirm_password']) ? ' has-error' : '' ?>">
                <label for="confirm_password">Επιβεβαίωση κωδικού πρόσβασης</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       autocomplete="new-password" required aria-describedby="confirm_password-error">
                <?php field_error($errors, 'confirm_password'); ?>
            </div>

            <div class="field<?= isset($errors['role_id']) ? ' has-error' : '' ?>">
                <label for="role_id">Ρόλος</label>
                <select id="role_id" name="role_id" required aria-describedby="role_id-error">
                    <option value="">Επιλέξτε ρόλο&hellip;</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= e($role['role_id']) ?>"
                            <?= (string) $values['role_id'] === (string) $role['role_id'] ? 'selected' : '' ?>>
                            <?= e(role_name((int) $role['role_id'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php field_error($errors, 'role_id'); ?>
            </div>

            <div class="field<?= isset($errors['reg_code']) ? ' has-error' : '' ?>">
                <label for="reg_code">Κωδικός εγγραφής</label>
                <input type="text" id="reg_code" name="reg_code" required maxlength="20"
                       autocomplete="off" aria-describedby="reg_code-error">
                <?php field_error($errors, 'reg_code'); ?>
            </div>

            <button class="btn btn-block" type="submit">Εγγραφή</button>
        </form>

        <p class="auth-switch">Έχετε ήδη λογαριασμό; <a href="<?= e(url('login.php')) ?>">Σύνδεση</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
