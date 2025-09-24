<?php

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

function generate_csrf_token()
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_input()
{
    $t = generate_csrf_token();
    return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf_token($token)
{
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    if (empty($_SESSION['_csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['_csrf_token'], $token);
}

function require_csrf()
{
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf_token($token)) {
            http_response_code(400);
            die('Invalid or missing CSRF token');
        }
    }
}

?>
