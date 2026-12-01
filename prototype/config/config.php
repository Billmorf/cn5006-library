<?php
/**
 * Ρυθμίσεις της εφαρμογής.
 */

// Σύνδεση με τη βάση (προεπιλογές XAMPP).
// 127.0.0.1 αντί για localhost: με "localhost" η PHP ψάχνει socket αρχείο,
// που στο XAMPP του Mac συχνά δεν βρίσκεται εκεί που το περιμένει.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'library_db';
const DB_USER = 'root';
const DB_PASS = '';

// Ρόλοι: ίδια id με τον πίνακα roles
const ROLE_MEMBER    = 1;
const ROLE_LIBRARIAN = 2;

// Κωδικός εγγραφής για κάθε ρόλο
const REGISTRATION_CODES = [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
];
