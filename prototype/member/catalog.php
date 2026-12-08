<?php
/**
 * Μέλος: κατάλογος βιβλίων.
 */
require __DIR__ . '/../includes/init.php';

$base = '../';
Auth::requireRole(ROLE_MEMBER, $base);

$pageTitle = 'Κατάλογος | Βιβλιοθήκη Ελευσίνας';
require __DIR__ . '/../includes/dashboard_top.php';
?>

    <h1>Κατάλογος βιβλίων</h1>
    <p class="placeholder">Η λειτουργία θα υλοποιηθεί στο Β΄ Μέρος.</p>

<?php require __DIR__ . '/../includes/dashboard_bottom.php'; ?>