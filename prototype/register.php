<?php
/**
 * Σελιδα εγγραφης νεου χρηστη
 * GET: Εμφανιζει την φορμα. POST: ελεγχει και αποθηκευει τον χρηστη
 */
require __DIR__ . '/includes/init.php';

$errors = [];
$old = ['username' => '', 'email' => '', 'role_id' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Διαβασμα και καθαρισμα των δεδομενων
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';
    $role_id = (int) ($_POST['role_id'] ?? 0);
    $code = trim($_POST['registration_code'] ?? '');

    $old = ['username' => $username, 'email' => $email, 'role_id' => $role_id];

    //Ελεγχος καθε πεδιου
    if (!preg_match("/^[a-zA-Z0-9_]{3,50}$/", $username)) {
        $errors['username'] = 'Το username πρέπει να έχει 3–50 χαρακτήρες (λατινικά, αριθμοί ή _).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors['email'] = 'Μη έγκυρο email.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Το password πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    }
    if ($password !== $confirm) {
        $errors['password_confirm'] = 'Τα password δεν ταιριάζουν.';
    }
    if (!array_key_exists($role_id, REGISTRATION_CODES)) {
        $errors['role_id'] = 'Επιλέξτε ρόλο.';
    } elseif ($code !== REGISTRATION_CODES[$role_id]) {
        $errors['registration_code'] = 'Λάθος κωδικός εγγραφής για τον ρόλο που επιλέξατε.';
    }

    //Ελεγχος αν υπαρχουν ηδη
    if (empty($errors)) {
        $userModel = new User(Database::getConnection());

        if($userModel->usernameExists($username)) {
            $errors['username'] = 'Το username χρησιμοποιείται ήδη';
        }
        if ($userModel->emailExists($email)) {
            $errors['email'] = 'Υπάρχει ήδη λογαριασμός με αυτό το email';
        }
    }

    //Αποθηκευση και μεταφορα στην συνδεση
    if (empty($errors)) {
        $userModel->create($username, $email, $password, $role_id);

        $_SESSION['flash_success'] = 'Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.';
        header('Location: login.php');
        exit;
    }
}

$pageTitle = 'Εγγραφή | Βιβλιοθήκη Ελευσίνας';
$scripts = ['assets/js/validation.js'];
require __DIR__ . '/includes/header.php';
?>

<main class="container section">
    <div class="form-card">
        <h1>Εγγραφή</h1>

        <form id="register-form" method="post" action="register.php" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($old['username']) ?>">
                <small class="field-error" id="username-error"><?= e($errors['username'] ?? '') ?></small>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>">
                <small class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <small class="field-error" id="password-error"><?= e($errors['password'] ?? '') ?></small>
            </div>

            <div class="form-group">
                <label for="password_confirm">Επιβεβαίωση password</label>
                <input type="password" id="password_confirm" name="password_confirm">
                <small class="field-error" id="password_confirm-error"><?= e($errors['password_confirm'] ?? '') ?></small>
            </div>

            <div class="form-group">
                <label for="role_id">Ρόλος</label>
                <select id="role_id" name="role_id">
                    <option value="">-- Επιλέξτε --</option>
                    <option value="<?= ROLE_MEMBER ?>" <?= $old['role_id'] === ROLE_MEMBER ? 'selected' : '' ?>>Μέλος</option>
                    <option value="<?= ROLE_LIBRARIAN ?>" <?= $old['role_id'] === ROLE_LIBRARIAN ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                </select>
                <small class="field-error" id="role_id-error"><?= e($errors['role_id'] ?? '') ?></small>
            </div>

            <div class="form-group">
                <label for="registration_code">Κωδικός εγγραφής</label>
                <input type="text" id="registration_code" name="registration_code">
                <small class="field-error" id="registration_code-error"><?= e($errors['registration_code'] ?? '') ?></small>
            </div>

            <button type="submit" class="btn btn-block">Εγγραφή</button>
        </form>

        <p class="form-footer">Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
