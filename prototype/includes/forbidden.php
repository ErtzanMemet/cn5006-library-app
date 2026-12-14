<?php
/**
 * Σελίδα "Forbidden Action". Εμφανίζεται από τη require_role() με HTTP status 403
 * όταν ένας χρήστης ανοίγει σελίδα που ανήκει στον άλλο ρόλο.
 *
 * @package MunicipalLibrary
 */
require __DIR__ . '/header.php';
?>
<div class="container dash-layout">
    <?php require __DIR__ . '/dashboard_nav.php'; ?>
    <section class="dash-content">
        <div class="card forbidden">
            <h1>Forbidden Action</h1>
            <p>Αυτή η σελίδα ανήκει σε άλλο ρόλο. Ως
               <strong><?= e(role_name(current_role())) ?></strong> μπορείτε να χρησιμοποιήσετε μόνο τις σελίδες του μενού σας.</p>
            <a class="btn" href="<?= e(url('dashboard.php')) ?>">Επιστροφή στον πίνακα ελέγχου</a>
        </div>
    </section>
</div>
<?php require __DIR__ . '/footer.php'; ?>
