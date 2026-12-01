<?php
/**
 * Αρχικοποιηση εφαρμογης. Γινεται require στην αρχη καθε σελιδας
 */

session_start();

require_once __DIR__ . "/../config/config.php";

spl_autoload_register(function (string $class_name) {
    require_once __DIR__ . "/../classes/" . $class_name . ".php";
});