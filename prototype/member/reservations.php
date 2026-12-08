<?php
/**
 * Μέλος: οι κρατησεις μου.
 */
require __DIR__ . '/../includes/init.php';

$base = '../';
Auth::requireRole(ROLE_MEMBER, $base);

$pageTitle = 'Οι κρατήσεις μου | Βιβλιοθήκη Ελευσίνας';
require __DIR__ . '/../includes/dashboard_top.php';
?>

    <h1>Οι κρατήσεις μου</h1>
    <p class="placeholder">Η λειτουργία θα υλοποιηθεί στο Β΄ Μέρος.</p>

<?php require __DIR__ . '/../includes/dashboard_bottom.php'; ?>