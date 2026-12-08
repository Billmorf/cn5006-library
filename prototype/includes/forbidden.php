<?php
/**
 * Σελίδα σφάλματος για απόπειρα πρόσβασης σε σελίδα άλλου ρόλου.
 *
 * @var string $base
 * @var string $pageTitle
 */
require __DIR__ . '/header.php';
?>

    <main class="container section">
        <div class="form-card text-center">
            <h1>Forbidden Action</h1>
            <p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>
            <a href="<?= $base ?>dashboard.php" class="btn">Επιστροφή στο dashboard</a>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>