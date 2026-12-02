<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Get or generate a per-session cryptographically secure CSRF token.
 *
 * @return string
 */
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden HTML input carrying the session's CSRF token.
 *
 * @return string
 */
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Verify the submitted POST CSRF token using timing-safe comparison.
 * Terminates with HTTP 403 if missing or invalid.
 */
function csrf_verify()
{
    $token = $_POST['csrf_token'] ?? '';

    if ($token === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Request denied: CSRF token invalid or expired.');
    }
}
