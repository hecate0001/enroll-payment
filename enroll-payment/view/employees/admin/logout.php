<?php
declare(strict_types=1);
session_start();

// Unset all session values
$_SESSION = [];

// Delete the session cookie (if any)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'] ?? false,
        $params['httponly'] ?? true
    );
}

// Destroy the session
session_destroy();

// Optional: prevent caching of the protected page in browser history
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Redirect to login
header("Location: ../../index.php"); // adjust relative path to your login
exit;
