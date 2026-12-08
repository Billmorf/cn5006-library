<?php
/**
 * Βοηθητικες συναρτησεις που χρησιμοποιουνται σε ολη την εφαρμογη
 */

/**
 * @param string|null $value
 * @return string
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Επιστρέφει το όνομα του ρόλου για εμφάνιση στον χρήστη.
 *
 * @param int $roleId
 * @return string
 */
function getRoleLabel(int $roleId): string
{
    return $roleId === ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος';
}

/**
 * Επιστρέφει τις επιλογές του μενού του dashboard για κάθε ρόλο.
 *
 * @param int $roleId
 * @return array
 */
function getMenuItems(int $roleId): array
{
    $items = [
        ['label' => 'Αρχική', 'url' => 'dashboard.php', 'icon' => '🏠'],
    ];

    if ($roleId === ROLE_LIBRARIAN) {
        $items[] = ['label' => 'Βιβλία',    'url' => 'librarian/books.php',        'icon' => '📚'];
        $items[] = ['label' => 'Κρατήσεις', 'url' => 'librarian/reservations.php', 'icon' => '📋'];
        $items[] = ['label' => 'Δανεισμοί', 'url' => 'librarian/loans.php',        'icon' => '🔄'];
    } else {
        $items[] = ['label' => 'Κατάλογος', 'url' => 'member/catalog.php',      'icon' => '📚'];
        $items[] = ['label' => 'Κρατήσεις', 'url' => 'member/reservations.php', 'icon' => '🔖'];
        $items[] = ['label' => 'Δανεισμοί', 'url' => 'member/loans.php',        'icon' => '📖'];
    }

    return $items;
}