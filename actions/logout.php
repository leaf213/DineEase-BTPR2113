<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_unset();

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

// Start a fresh session solely to carry the logout flash message back to index.php.
session_start();
session_regenerate_id(true);
$_SESSION['success_msg'] = 'You have been logged out successfully.';

header('Location: ../index.php');
exit;
