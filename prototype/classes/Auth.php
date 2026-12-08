<?php
/**
 * Διαχείρηση συνδεσης χρηστων μεσω session
 */
class Auth
{
    /**
     * Συνδεει τον χρηστη και αποθηκευει τα στοιχεια του στο session
     *
     * @param array $user
     * @return void
     */
    public static function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int) $user['role_id'];
    }

    /**
     * Αποσυνδεει τον χρηστη και καταστροφη session
     *
     * @return void
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }

    /**
     * Ελεγχει αν υπαρχει συνδεδεμενος χρηστης
     *
     * @return bool
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Αν ο χρηστης δεν ειναι συνδεδεμενος τον στελνει στην σελιδα συνδεσης
     *
     * @param string $base
     * @return void
     */
    public static function requireLogin(string $base = ''): void
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . $base . 'login.php');
            exit;
        }
    }

    /**
     * Ελέγχει αν ο συνδεδεμένος χρήστης έχει τον συγκεκριμένο ρόλο.
     *
     * @param int $roleId
     * @return bool
     */
    public static function hasRole(int $roleId): bool
    {
        return self::isLoggedIn() && $_SESSION['role_id'] === $roleId;
    }

    /**
     * Επιτρέπει πρόσβαση μόνο σε χρήστες του συγκεκριμένου ρόλου.
     * Μη συνδεδεμένος χρήστης → σελίδα σύνδεσης.
     * Χρήστης άλλου ρόλου → σελίδα "Forbidden Action" (HTTP 403).
     *
     * @param int    $roleId
     * @param string $base
     * @return void
     */
    public static function requireRole(int $roleId, string $base = ''): void
    {
        self::requireLogin($base);

        if (!self::hasRole($roleId)) {
            http_response_code(403);
            $pageTitle = 'Forbidden Action | Βιβλιοθήκη Ελευσίνας';
            require __DIR__ . '/../includes/forbidden.php';
            exit;
        }
    }
}
