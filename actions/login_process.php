<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');

$_SESSION['old_email'] = $email;

if ($email === '' || $password === '') {
    $_SESSION['error_msg'] = 'Please enter both your email address and password.';
    header('Location: ../login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_msg'] = 'Please enter a valid email address.';
    header('Location: ../login.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'SELECT user_id, full_name, email, password_hash, role
         FROM users
         WHERE email = ?
         LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $_SESSION['error_msg'] = 'Invalid email or password.';
        header('Location: ../login.php');
        exit;
    }

    session_regenerate_id(true);
    unset($_SESSION['old_email']);

    $role = strtolower($user['role']);
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $role;
    $_SESSION['success_msg'] = 'Welcome back, ' . $user['full_name'] . '!';

    $rememberMe = !empty($_POST['remember_me']);
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');

    if ($rememberMe) {
        $lifetime = 86400 * 30; // 30 天

        setcookie('dineease_remember_email', $email, [
            'expires' => time() + $lifetime,
            'path' => '/',
            'httponly' => true,
            'secure' => $isHttps,
            'samesite' => 'Lax',
        ]);

        $cookieParams = session_get_cookie_params();
        setcookie(
            session_name(),
            session_id(),
            [
                'expires' => time() + $lifetime,
                'path' => $cookieParams['path'] ?: '/',
                'domain' => $cookieParams['domain'] ?: '',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]
        );
    } else {
        setcookie('dineease_remember_email', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'secure' => $isHttps,
            'samesite' => 'Lax',
        ]);
    }

    if ($role === 'admin') {
        header('Location: ../dashboard.php');
    } else {
        header('Location: ../index.php');
    }
    exit;
} catch (PDOException $e) {
    error_log('Login error: ' . $e->getMessage());
    $_SESSION['error_msg'] = 'An unexpected error occurred during login. Please try again.';
    header('Location: ../login.php');
    exit;
}
