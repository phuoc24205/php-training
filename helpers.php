<?php
/**
 * Simple HTML-escape helper to mitigate XSS when echoing user-controlled data.
 * Usage: echo e($value);
 */
function e($value) {
    if ($value === null) return '';
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
