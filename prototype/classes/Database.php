<?php
/**
 * Διαχειρίζεται τη σύνδεση με τη βάση δεδομένων μέσω PDO.
 * Μία μόνο σύνδεση ανά αίτημα, την οποία επαναχρησιμοποιεί.
 */
class Database
{
    /** @var PDO|null Η μοναδική σύνδεση (null μέχρι να ζητηθεί) */
    private static ?PDO $connection = null;

    /**
     * Επιστρέφει τη σύνδεση PDO. Τη δημιουργεί την πρώτη φορά που καλείται.
     *
     * @return PDO
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

            try {
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Η λεπτομέρεια πάει στο log, όχι στην οθόνη του χρήστη
                error_log($e->getMessage());
                exit('Σφάλμα σύνδεσης με τη βάση δεδομένων.');
            }
        }

        return self::$connection;
    }
}
