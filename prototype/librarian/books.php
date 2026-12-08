<?php
/**
 * Bιβλιοθηκονόμος: Διαχείριση βιβλίων.
 */
require __DIR__ . '/../includes/init.php';

$base = '../';
Auth::requireRole(ROLE_LIBRARIAN, $base);

$pageTitle = 'Διαχείριση βιβλίων | Βιβλιοθήκη Ελευσίνας';
require __DIR__ . '/../includes/dashboard_top.php';
?>

    <h1>Διαχείριση βιβλίων</h1>
    <p class="placeholder">Η λειτουργία θα υλοποιηθεί στο Β΄ Μέρος.</p>

<?php require __DIR__ . '/../includes/dashboard_bottom.php'; ?>