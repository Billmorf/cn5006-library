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