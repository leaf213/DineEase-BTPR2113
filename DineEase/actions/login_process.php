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
