<?php
/**
 * Κοινό υποσέλιδο σελίδας και scripts.
 *
 * Κλείνει το <main>, εμφανίζει το footer και φορτώνει το main.js σε κάθε σελίδα.
 * Η σελίδα που το καλεί μπορεί να ορίσει $pageScripts με επιπλέον scripts:
 * είτε απλό URL (string) είτε ['src' => ..., 'integrity' => ...] για CDN με SRI.
 *
 * @package MunicipalLibrary
 */
$pageScripts = $pageScripts ?? [];
?>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> &middot; <?= e(LIBRARY_ADDRESS) ?></p>
        <p class="muted">Πρωτότυπο εργασίας CN5006</p>
    </div>
</footer>

<script src="<?= e(url('assets/js/main.js')) ?>"></script>
<?php foreach ($pageScripts as $script): ?>
<?php if (is_array($script)): ?>
<script src="<?= e($script['src']) ?>" integrity="<?= e($script['integrity']) ?>" crossorigin=""></script>
<?php else: ?>
<script src="<?= e($script) ?>"></script>
<?php endif; ?>
<?php endforeach; ?>
</body>
</html>
