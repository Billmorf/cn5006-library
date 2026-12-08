<?php
require __DIR__ . '/includes/init.php';

$pageTitle = 'Αρχική | Βιβλιοθήκη Ελευσίνας';
$base = '';
$useMap = true;

require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container">
            <h1>Καλώς ήρθατε στη Βιβλιοθήκη Ελευσίνας</h1>
            <p>Η δημοτική βιβλιοθήκη της Ελευσίνας: βιβλία, μελέτη και εκδηλώσεις για όλες τις ηλικίες.</p>
            <a href="register.php" class="btn btn-large">Γίνε μέλος</a>
        </div>
    </section>

    <section class="container section about">
        <div>
        <h2>Σχετικά με εμάς</h2>
        <p>Η Βιβλιοθήκη Ελευσίνας λειτουργεί στην καρδιά της πόλης και προσφέρει ελεύθερη πρόσβαση στη γνώση σε κατοίκους και επισκέπτες κάθε ηλικίας. Η συλλογή μας περιλαμβάνει λογοτεχνία, ιστορία, επιστήμες και παιδικό βιβλίο, με ξεχωριστή ενότητα για την τοπική ιστορία και την αρχαία Ελευσίνα.</p>
        <p>Με την εγγραφή σας ως μέλος μπορείτε να αναζητάτε βιβλία στον κατάλογο, να κάνετε κρατήσεις online και να παρακολουθείτε τους δανεισμούς σας. Στο αναγνωστήριό μας θα βρείτε ήσυχο χώρο μελέτης και δωρεάν Wi-Fi.</p>
        </div>
        <img src="pictures/about.jpg" alt="Το αναγνωστήριο της βιβλιοθήκης">
    </section>

    <section class="container section info-grid">
        <div class="card">
            <h3>Ωράριο</h3>
            <p>Δευτέρα – Παρασκευή: 09:00 – 20:00<br>Σάββατο: 10:00 – 14:00</p>
        </div>
        <div class="card">
            <h3>Επικοινωνία</h3>
            <p>Τηλ.: 210 0000000<br>Email: info@example.com</p>
        </div>
        <div class="card">
            <h3>Υπηρεσίες</h3>
            <p>Δανεισμός βιβλίων, online κρατήσεις, αναγνωστήριο.</p>
        </div>
    </section>

    <section class="container section">
        <h2>Πού θα μας βρείτε</h2>
        <div id="map"></div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
