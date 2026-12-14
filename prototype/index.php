<?php
/**
 * Δημόσια σελίδα της βιβλιοθήκης: πληροφορίες, εικόνες, ωράριο και χάρτης Leaflet.
 * Μπορεί να την ανοίξει οποιοσδήποτε· η κεφαλίδα δείχνει συνδέσμους Log in / Register.
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Καλώς ήρθατε';

// Το Leaflet φορτώνεται από CDN. Το integrity hash
// κάνει τον browser να απορρίψει το αρχείο αν το αντίγραφο στο CDN αλλάξει ποτέ.
$extraHead = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"'
    . ' integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">';
$pageScripts = [
    ['src' => 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
     'integrity' => 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo='],
    url('assets/js/map.js'),
];

$openingHours = [
    'Δευτέρα - Παρασκευή' => '08:30 - 20:00',
    'Σάββατο'             => '09:00 - 14:00',
    'Κυριακή'             => 'Κλειστά',
];

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Η βιβλιοθήκη της πόλης σας, ανοιχτή σε όλους</h1>
            <p>Δανειστείτε βιβλία, κρατήστε ένα αντίτυπο online και παραλάβετέ το από τον πάγκο εξυπηρέτησης.
               Η εγγραφή είναι δωρεάν για όλους τους κατοίκους.</p>
            <?php if (is_logged_in()): ?>
                <a class="btn btn-large" href="<?= e(url('dashboard.php')) ?>">Μετάβαση στον πίνακα ελέγχου</a>
            <?php else: ?>
                <div class="hero-actions">
                    <a class="btn btn-large" href="<?= e(url('register.php')) ?>">Εγγραφή</a>
                    <a class="btn btn-large btn-outline-light" href="<?= e(url('login.php')) ?>">Σύνδεση</a>
                </div>
            <?php endif; ?>
        </div>
        <img class="hero-img" src="<?= e(url('pictures/library-interior.jpg')) ?>"
             alt="Εσωτερικό σύγχρονης βιβλιοθήκης σε επίπεδα, με ξύλινες κερκίδες για ανάγνωση"
             width="1200" height="1600">
    </div>
</section>

<section class="container section">
    <h2>Σχετικά με τη βιβλιοθήκη</h2>
    <div class="grid grid-3">
        <article class="card">
            <img src="<?= e(url('pictures/bookcase.jpg')) ?>"
                 alt="Αναγνωστήριο και αρχείο"
                 width="1000" height="1500" loading="lazy">
            <h3>Αναγνωστήριο και αρχείο</h3>
            <p>Ήσυχοι χώροι μελέτης με δωρεάν Wi-Fi και συλλογή από παλιές εκδόσεις.</p>
        </article>
        <article class="card">
            <img src="<?= e(url('pictures/bookshelf.jpg')) ?>" alt="Ελληνική και ξένη λογοτεχνία, παιδικά βιβλία, επιστήμες και πληροφορική."
                 width="1000" height="1333" loading="lazy">
            <h3>Πάνω από 20.000 βιβλία</h3>
            <p>Ελληνική και ξένη λογοτεχνία, παιδικά βιβλία, επιστήμες και πληροφορική.</p>
        </article>
        <article class="card">
            <img src="<?= e(url('pictures/online-reservation.jpg')) ?>"
                 alt="Κράτηση online"
                 width="1000" height="667" loading="lazy">
            <h3>Κράτηση online</h3>
            <p>Τα μέλη κρατούν ένα αντίτυπο από το κινητό τους και το παραλαμβάνουν μέσα σε 7 ημέρες.</p>
        </article>
    </div>
</section>

<section class="container section">
    <div class="grid grid-2">
        <div>
            <h2>Ωράριο λειτουργίας</h2>
            <table class="table">
                <caption class="sr-only">Ωράριο λειτουργίας της βιβλιοθήκης</caption>
                <tbody>
                <?php foreach ($openingHours as $days => $hours): ?>
                    <tr>
                        <th scope="row"><?= e($days) ?></th>
                        <td><?= e($hours) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <h2>Επικοινωνία</h2>
            <ul class="contact-list">
                <li><strong>Διεύθυνση:</strong> <?= e(LIBRARY_ADDRESS) ?></li>
                <li><strong>Τηλέφωνο:</strong> <a href="tel:+302100000000">210 000 0000</a></li>
                <li><strong>Email:</strong> <a href="mailto:info@library.test">info@library.test</a></li>
            </ul>
        </div>
        <div>
            <h2>Πού θα μας βρείτε</h2>
            <div id="library-map" class="map"
                 data-lat="<?= e(LIBRARY_LAT) ?>"
                 data-lng="<?= e(LIBRARY_LNG) ?>"
                 data-name="<?= e(SITE_NAME) ?>"
                 data-address="<?= e(LIBRARY_ADDRESS) ?>"
                 role="region" aria-label="Χάρτης με την τοποθεσία της βιβλιοθήκης">
                <p class="map-fallback">Φόρτωση χάρτη&hellip; Αν δεν εμφανιστεί, η βιβλιοθήκη βρίσκεται στη διεύθυνση
                    <?= e(LIBRARY_ADDRESS) ?>.</p>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
