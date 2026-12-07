<?php
/**
 * Αποσυνδεση: καταστρεφει το session και επιστρεφει στην δημοσια σελιδα
 */
require __DIR__ . '/includes/init.php';

Auth::logout();

header('Location: index.php');
exit;