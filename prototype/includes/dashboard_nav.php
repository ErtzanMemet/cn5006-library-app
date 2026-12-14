<?php
/**
 * Μενού του dashboard ανά ρόλο, κοινό για το dashboard και κάθε σελίδα ρόλου.
 *
 * Οι σύνδεσμοι έρχονται από τη dashboard_menu(), οπότε ένα Member δεν βλέπει
 * ποτέ συνδέσμους του Librarian και αντίστροφα. Η τρέχουσα σελίδα επισημαίνεται.
 *
 * @package MunicipalLibrary
 */
$currentPath = basename(dirname($_SERVER['SCRIPT_NAME'])) . '/' . basename($_SERVER['SCRIPT_NAME']);
?>
<nav class="dash-nav" aria-label="Μενού πίνακα ελέγχου">
    <p class="dash-nav-title">Μενού: <?= e(role_name(current_role())) ?></p>
    <ul>
        <?php foreach (dashboard_menu(current_role()) as $item): ?>
            <?php
            // Το dashboard.php βρίσκεται στη ρίζα· οι σελίδες ρόλων στους φακέλους member/ ή librarian/.
            $isCurrent = substr($currentPath, -strlen($item['path'])) === $item['path'];
            ?>
            <li>
                <a href="<?= e(url($item['path'])) ?>"<?= $isCurrent ? ' class="active" aria-current="page"' : '' ?>>
                    <span class="dash-icon" aria-hidden="true"><?= $item['icon'] ?></span>
                    <?= e($item['label']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
