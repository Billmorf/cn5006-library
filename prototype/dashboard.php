<?php
/**
 * Κοινό dashboard (προσωρινή εκδοχή: το μενού ανά ρόλο έρχεται στο επόμενο βήμα).
 */
require __DIR__ . '/includes/init.php';
Auth::requireLogin();

$pageTitle = 'Dashboard | Βιβλιοθήκη Ελευσίνας';
require __DIR__ . '/includes/header.php';
?>

    <main class="container section">
        <h1>Καλώς ήρθες, <?= e($_SESSION['username']) ?></h1>
        <p>Ρόλος: <?= $_SESSION['role_id'] === ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος' ?></p>
        <a href="logout.php" class="btn">Αποσύνδεση</a>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>