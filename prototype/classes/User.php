<?php
/**
 * Λειτουργίες χρηστών στη βάση δεδομένων (πίνακας users).
 */
class User
{
    /** @var PDO Η σύνδεση με τη βάση */
    private PDO $db;

    /**
     * @param PDO $db Η σύνδεση με τη βάση
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Ελέγχει αν υπάρχει ήδη χρήστης με αυτό το username.
     *
     * @param string $username
     * @return bool
     */
    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);

        return $stmt->fetch() !== false;
    }

    /**
     * Ελέγχει αν υπάρχει ήδη χρήστης με αυτό το email.
     *
     * @param string $email
     * @return bool
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() !== false;
    }

    /**
     * Βρίσκει χρήστη με βαση το email
     *
     * @param string $email
     * @return array|null
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, username, email, password_hash, role_id
            FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /**
     * Δημιουργεί νέο χρήστη. Το password αποθηκεύεται ως hash.
     *
     * @param string $username
     * @param string $email
     * @param string $password Το password σε απλό κείμενο (δεν αποθηκεύεται έτσι)
     * @param int    $roleId   ROLE_MEMBER ή ROLE_LIBRARIAN
     * @return int Το id του νέου χρήστη
     */
    public function create(string $username, string $email, string $password, int $roleId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );

        $stmt->execute([
            'username'      => $username,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role_id'       => $roleId,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
