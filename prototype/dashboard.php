<?php
/**
 * Κοινό dashboard για μέλη και βιβλιοθηκονόμους.
 * Το περιεχόμενο και το μενού προσαρμόζονται στον ρόλο του χρήστη.
 */
require __DIR__ . '/includes/init.php';
Auth::requireLogin();

$base      = '';
$pageTitle = 'Dashboard | Βιβλιοθήκη Ελευσίνας';
$roleId    = $_SESSION['role_id'];

require __DIR__ . '/includes/dashboard_top.php';
?>

    <h1>Καλώς ήρθες, <?= e($_SESSION['username']) ?></h1>
    <p>Συνδεθήκατε ως <strong><?= getRoleLabel($roleId) ?></strong>.</p>

    <div class="info-grid">
        <?php foreach (getMenuItems($roleId) as $item): ?>
            <?php if ($item['url'] === 'dashboard.php') continue; ?>
            <a href="<?= $item['url'] ?>" class="card card-link">
                <span class="nav-icon" aria-hidden="true"><?= $item['icon'] ?></span>
                <h3><?= e($item['label']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>

<?php require __DIR__ . '/includes/dashboard_bottom.php'; ?>