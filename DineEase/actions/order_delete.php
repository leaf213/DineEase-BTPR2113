<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_msg'] = 'Please log in to delete an order.';
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$userId = (int) $_SESSION['user_id'];
$isAdmin = strtolower($_SESSION['role'] ?? '') === 'admin';

$redirectUrl = $isAdmin ? '../dashboard.php' : '../pickup_orders.php';
if (!empty($_SERVER['HTTP_REFERER'])) {
    $refererPath = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH);
    $refererPage = $refererPath ? basename($refererPath) : '';
    $allowedPages = $isAdmin ? ['dashboard.php', 'pickup_orders.php'] : ['pickup_orders.php'];
    if (in_array($refererPage, $allowedPages, true)) {
        $redirectUrl = '../' . $refererPage;
    }
}

$orderId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);

if ($orderId === false || $orderId <= 0) {
    $_SESSION['error_msg'] = 'Invalid order ID.';
    header("Location: {$redirectUrl}");
    exit;
}

try {
    $orderStmt = $pdo->prepare(
        'SELECT order_id, user_id, status
         FROM orders
         WHERE order_id = ?
         LIMIT 1'
    );
    $orderStmt->execute([$orderId]);
    $order = $orderStmt->fetch();

    if (!$order) {
        $_SESSION['error_msg'] = 'Order not found.';
        header("Location: {$redirectUrl}");
        exit;
    }

    if (!$isAdmin && (int) $order['user_id'] !== $userId) {
        $_SESSION['error_msg'] = 'You do not have permission to delete this order.';
        header("Location: {$redirectUrl}");
        exit;
    }

    if (!$isAdmin && $order['status'] === 'Completed') {
        $_SESSION['error_msg'] = 'Completed orders cannot be deleted.';
        header("Location: {$redirectUrl}");
        exit;
    }

    // Related rows in order_items are removed automatically via ON DELETE CASCADE.
    if ($isAdmin) {
        $deleteStmt = $pdo->prepare('DELETE FROM orders WHERE order_id = ?');
        $deleteStmt->execute([$orderId]);
    } else {
        $deleteStmt = $pdo->prepare('DELETE FROM orders WHERE order_id = ? AND user_id = ?');
        $deleteStmt->execute([$orderId, $userId]);
    }

    $_SESSION['success_msg'] = "Order #{$orderId} has been deleted successfully.";
    header("Location: {$redirectUrl}");
    exit;
} catch (PDOException $e) {
    error_log('Order delete error: ' . $e->getMessage());
    $_SESSION['error_msg'] = 'Failed to delete the order due to a server error. Please try again.';
    header("Location: {$redirectUrl}");
    exit;
}
