<?php
/**
 * Κοινή κεφαλίδα σελίδας: <head>, μπάρα ιστότοπου, κύριο μενού και μήνυμα flash.
 *
 * @package MunicipalLibrary
 */
$pageTitle = $pageTitle ?? SITE_NAME;
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <?= $extraHead ?? '' ?>
</head>
<body>
<a class="skip-link" href="#main">Μετάβαση στο περιεχόμενο</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <span><?= e(SITE_NAME) ?></span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
            <span class="sr-only">Άνοιγμα μενού</span>
            <span class="nav-toggle-bar"></span>
        </button>

        <nav id="main-nav" class="main-nav" aria-label="Κύριο μενού">
            <ul>
                <li><a href="<?= e(url('index.php')) ?>">Αρχική</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?= e(url('dashboard.php')) ?>">Πίνακας ελέγχου</a></li>
                    <li class="nav-user">
                        <?= e($_SESSION['username']) ?>
                        <span class="badge"><?= e(role_name(current_role())) ?></span>
                    </li>
                    <li><a class="btn btn-small btn-outline" href="<?= e(url('logout.php')) ?>">Αποσύνδεση</a></li>
                <?php else: ?>
                    <li><a class="btn btn-small btn-outline" href="<?= e(url('login.php')) ?>">Σύνδεση</a></li>
                    <li><a class="btn btn-small" href="<?= e(url('register.php')) ?>">Εγγραφή</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main id="main">
<?php if ($flash !== null): ?>
    <div class="container">
        <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    </div>
<?php endif; ?>
