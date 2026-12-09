# Βιβλιοθήκη Ελευσίνας: Οδηγίες εγκατάστασης (CN5006, Μέρος Α΄)

Διαδικτυακή εφαρμογή δημοτικής βιβλιοθήκης σε PHP / MariaDB. Το Α΄ Μέρος περιλαμβάνει
τη δημόσια σελίδα με χάρτη, την εγγραφή και σύνδεση χρηστών με δύο ρόλους, τη βάση
δεδομένων για όλη την εφαρμογή και τον σκελετό του κοινού dashboard με έλεγχο ρόλων (RBAC).

## Απαιτήσεις

- XAMPP (ή αντίστοιχο) με **PHP 8.x** και **MySQL / MariaDB**
- Σύνδεση στο internet (ο χάρτης Leaflet και τα tiles του OpenStreetMap φορτώνονται online)

Αναπτύχθηκε και δοκιμάστηκε σε: macOS, XAMPP 8.2.4 (PHP 8.2.4, MariaDB 10.4.28), Google Chrome.

## Εγκατάσταση

1. Αντιγράψτε τον φάκελο **`prototype`** μέσα στον φάκελο `htdocs` του XAMPP
   - Windows: `C:\xampp\htdocs\prototype`
   - macOS: `/Applications/XAMPP/xamppfiles/htdocs/prototype`

   Όλα τα paths της εφαρμογής είναι σχετικά, οπότε ο φάκελος μπορεί να μπει και σε υποφάκελο ή να μετονομαστεί.

2. Ξεκινήστε τα **Apache** και **MySQL** από το XAMPP Control Panel.

3. Εισαγωγή της βάσης:
   - Ανοίξτε το **http://localhost/phpmyadmin** → καρτέλα **Import**
   - Επιλέξτε το αρχείο **`prototype/database/library_db.sql`** → **Import**
   - Το αρχείο δημιουργεί μόνο του τη βάση `library_db` με όλους τους πίνακες και τα δεδομένα δοκιμής.
     Δεν χρειάζεται να δημιουργηθεί βάση από πριν.

4. Ανοίξτε την εφαρμογή: **http://localhost/prototype/**

### Ρυθμίσεις σύνδεσης με τη βάση

Βρίσκονται στο `prototype/config/config.php`. Οι προεπιλογές είναι του XAMPP:

| Ρύθμιση | Τιμή |
|---|---|
| Host | `127.0.0.1` |
| Βάση | `library_db` |
| Χρήστης | `root` |
| Κωδικός | *(κενός)* |

Αν ο MySQL server σας έχει κωδικό για τον χρήστη `root`, αλλάξτε την τιμή `DB_PASS`.

## Λογαριασμοί δοκιμής

| Ρόλος | Email | Password |
|---|---|---|
| Μέλος | `member1@example.com` | `Test1234` |
| Βιβλιοθηκονόμος | `librarian1@example.com` | `Test1234` |

## Κωδικοί εγγραφής

Για εγγραφή νέου χρήστη απαιτείται ο ειδικός κωδικός του ρόλου:

| Ρόλος | Κωδικός |
|---|---|
| Μέλος | `MEMB2026` |
| Βιβλιοθηκονόμος | `LIBR2026` |

## Δομή φακέλων

```
prototype/
├── index.php            Δημόσια αρχική σελίδα (πληροφορίες, χάρτης)
├── register.php         Εγγραφή χρήστη
├── login.php            Σύνδεση
├── logout.php           Αποσύνδεση (καταστροφή session)
├── dashboard.php        Κοινό dashboard (μενού ανά ρόλο)
├── member/              Σελίδες μέλους (placeholders για το Β΄ Μέρος)
├── librarian/           Σελίδες βιβλιοθηκονόμου (placeholders για το Β΄ Μέρος)
├── classes/             Κλάσεις PHP: Database (PDO), User, Auth (session & RBAC)
├── includes/            Κοινά τμήματα: init, header, footer, layout dashboard, βοηθητικές functions
├── config/              Ρυθμίσεις εφαρμογής
├── assets/css/          Στυλ (mobile-first, responsive)
├── assets/js/           JavaScript: χάρτης Leaflet, έλεγχος φορμών
├── pictures/            Εικόνες
└── database/
    ├── library_db.sql   Export της βάσης (αυτό εισάγεται)
    └── schema.sql       Αρχικό script σχεδιασμού της βάσης (για αναφορά)
```

## Γρήγορος έλεγχος λειτουργίας

1. Αρχική σελίδα → εμφανίζονται πληροφορίες και χάρτης με marker.
2. Σύνδεση ως `member1@example.com` → dashboard με μενού μέλους (Κατάλογος, Κρατήσεις, Δανεισμοί).
3. Ως μέλος, ανοίξτε απευθείας το `librarian/books.php` → μήνυμα **«Forbidden Action»**.
4. Αποσύνδεση → επιστροφή στην αρχική. Το `dashboard.php` χωρίς σύνδεση ανακατευθύνει στη σελίδα σύνδεσης.

Αναλυτικά οι δοκιμές που εκτελέστηκαν υπάρχουν στο `notes/tests.md`.

## Repository

https://github.com/Billmorf/cn5006-library
