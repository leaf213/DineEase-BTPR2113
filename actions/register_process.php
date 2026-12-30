<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$phone = trim((string) ($_POST['phone'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

$_SESSION['old_full_name'] = $fullName;
$_SESSION['old_email'] = $email;
$_SESSION['old_phone'] = $phone;

$errors = [];

if ($fullName === '' || $email === '' || $password === '' || $confirmPassword === '') {
    $errors[] = 'Please fill in all required fields.';
}

if ($fullName !== '' && (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100)) {
    $errors[] = 'Full name must be between 2 and 100 characters.';
}

if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100)) {
    $errors[] = 'Please enter a valid email address (max 100 characters).';
}

if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = 'Phone number must be 7-20 characters containing digits, spaces, +, -, or parentheses.';
}

// Per interface specification: password must be at least 6 characters.
if ($password !== '' && strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters long.';
}

if ($password !== '' && $confirmPassword !== '' && $password !== $confirmPassword) {
    $errors[] = 'Password and confirm password do not match.';
}

if (!empty($errors)) {
    $_SESSION['error_msg'] = implode(' ', $errors);
    header('Location: ../register.php');
    exit;
}

try {
    $checkStmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
    $checkStmt->execute([$email]);

    if ($checkStmt->fetch()) {
        $_SESSION['error_msg'] = 'This email address is already registered.';
        header('Location: ../register.php');
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $phoneValue = $phone !== '' ? $phone : null;

    $insertStmt = $pdo->prepare(
        "INSERT INTO users (full_name, email, password_hash, phone, role)
         VALUES (?, ?, ?, ?, 'customer')"
    );
    $insertStmt->execute([$fullName, $email, $passwordHash, $phoneValue]);

    unset(
        $_SESSION['old_full_name'],
        $_SESSION['old_phone']
    );
    $_SESSION['old_email'] = $email;
    $_SESSION['success_msg'] = 'Registration successful! Please log in with your new account.';
    header('Location: ../login.php');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $_SESSION['error_msg'] = 'This email address is already registered.';
    } else {
        error_log('Registration error: ' . $e->getMessage());
        $_SESSION['error_msg'] = 'Registration failed due to a server error. Please try again.';
    }
    header('Location: ../register.php');
    exit;
}
