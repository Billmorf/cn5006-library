<?php
/**
 * Σελίδα σύνδεσης χρήστη.
 */
require __DIR__ . '/includes/init.php';

if (Auth::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors   = [];
$oldEmail = '';

$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $oldEmail = $email;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Μη έγκυρο email.';
    }
    if ($password === '') {
        $errors['password'] = 'Συμπληρώστε το password.';
    }

    if (empty($errors)) {
        $userModel = new User(Database::getConnection());
        $user = $userModel->findByEmail($email);

        if ($user !== null && password_verify($password, $user['password_hash'])) {
            Auth::login($user);
            header('Location: dashboard.php');
            exit;
        }

        $errors['general'] = 'Λάθος email ή password.';
    }
}

$pageTitle = 'Σύνδεση | Βιβλιοθήκη Ελευσίνας';
$scripts   = ['assets/js/validation.js'];
require __DIR__ . '/includes/header.php';
?>

    <main class="container section">
        <div class="form-card">
            <h1>Σύνδεση</h1>

            <?php if ($success !== ''): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-error"><?= e($errors['general']) ?></div>
            <?php endif; ?>

            <form id="login-form" method="post" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($oldEmail) ?>">
                    <small class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <small class="field-error" id="password-error"><?= e($errors['password'] ?? '') ?></small>
                </div>

                <button type="submit" class="btn btn-block">Σύνδεση</button>
            </form>

            <p class="form-footer">Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
        </div>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>