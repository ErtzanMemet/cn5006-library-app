<?php
/**
 * Κοινό dashboard και για τους δύο ρόλους. Μόνο συνδεδεμένοι χρήστες μπορούν να το ανοίξουν.
 * Το μενού αλλάζει ανάλογα με τον ρόλο του χρήστη.
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/includes/config.php';
require_login();

$pageTitle = 'Πίνακας ελέγχου';
$menu      = dashboard_menu(current_role());
require __DIR__ . '/includes/header.php';
?>
<div class="container dash-layout">
    <?php require __DIR__ . '/includes/dashboard_nav.php'; ?>

    <section class="dash-content">
        <h1>Γεια σας, <?= e($_SESSION['username']) ?></h1>
        <p class="muted">Έχετε συνδεθεί ως <strong><?= e(role_name(current_role())) ?></strong>.</p>

        <div class="grid grid-2 dash-tiles">
            <?php foreach (array_slice($menu, 1) as $item): ?>
                <a class="card tile" href="<?= e(url($item['path'])) ?>">
                    <span class="tile-icon" aria-hidden="true"><?= $item['icon'] ?></span>
                    <span class="tile-label"><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
