<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_msg'] = 'Please log in to update an order.';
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

$allowedStatuses = ['Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled'];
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
        $_SESSION['error_msg'] = 'You do not have permission to update this order.';
        header("Location: {$redirectUrl}");
        exit;
    }

    if ($isAdmin && array_key_exists('status', $_POST)) {
        $status = trim((string) $_POST['status']);
        if (!in_array($status, $allowedStatuses, true)) {
            $_SESSION['error_msg'] = 'Invalid order status selected.';
            header("Location: {$redirectUrl}");
            exit;
        }

        $updateStmt = $pdo->prepare('UPDATE orders SET status = ? WHERE order_id = ?');
        $updateStmt->execute([$status, $orderId]);

        $_SESSION['success_msg'] = "Order #{$orderId} status updated to {$status}.";
        header("Location: {$redirectUrl}");
        exit;
    }

    if (array_key_exists('pickup_time', $_POST)) {
        if (!$isAdmin && !in_array($order['status'], ['Pending', 'Preparing'], true)) {
            $_SESSION['error_msg'] = 'Pickup time can only be changed for Pending or Preparing orders.';
            header("Location: {$redirectUrl}");
            exit;
        }

        $pickupTime = trim((string) $_POST['pickup_time']);
        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $pickupTime)) {
            $_SESSION['error_msg'] = 'Invalid pickup time format. Use HH:MM.';
            header("Location: {$redirectUrl}");
            exit;
        }

        $normalizedTime = strlen($pickupTime) === 5 ? $pickupTime . ':00' : $pickupTime;

        if ($isAdmin) {
            $updateStmt = $pdo->prepare('UPDATE orders SET pickup_time = ? WHERE order_id = ?');
            $updateStmt->execute([$normalizedTime, $orderId]);
        } else {
            $updateStmt = $pdo->prepare('UPDATE orders SET pickup_time = ? WHERE order_id = ? AND user_id = ?');
            $updateStmt->execute([$normalizedTime, $orderId, $userId]);
        }

        $displayTime = substr($normalizedTime, 0, 5);
        $_SESSION['success_msg'] = "Order #{$orderId} pickup time updated to {$displayTime}.";
        header("Location: {$redirectUrl}");
        exit;
    }

    $_SESSION['error_msg'] = $isAdmin
        ? 'Please provide a status or pickup time to update.'
        : 'Please provide a new pickup time to update.';
    header("Location: {$redirectUrl}");
    exit;
} catch (PDOException $e) {
    error_log('Order update error: ' . $e->getMessage());
    $_SESSION['error_msg'] = 'Failed to update the order due to a server error. Please try again.';
    header("Location: {$redirectUrl}");
    exit;
}
