
<?php

session_start();

require_once "../config/db.php";

date_default_timezone_set('Asia/Kuala_Lumpur');

// Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pickup_orders.php");
    exit;
}

// Identify user role
$userId = (int) $_SESSION['user_id'];
$isAdmin = strtolower(trim($_SESSION['role'] ?? '')) === 'admin';

// Get submitted data
$orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId <= 0) {
    $_SESSION['error_msg'] = "Invalid order ID.";
    header("Location: ../pickup_orders.php");
    exit;
}

try {

    // Retrieve the selected order
    $checkSql = "SELECT order_id, user_id, status
                 FROM orders
                 WHERE order_id = ?";

    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $orderId);
    $checkStmt->execute();

    $result = $checkStmt->get_result();
    $order = $result->fetch_assoc();

    $checkStmt->close();

    // Check whether order exists
    if (!$order) {
        throw new Exception("Order not found.");
    }

    // Customers can only update their own orders
    if (!$isAdmin && (int) $order['user_id'] !== $userId) {
        throw new Exception("You are not allowed to update this order.");
    }

    // =====================================
    // ADMIN: UPDATE ORDER STATUS
    // =====================================

    if ($isAdmin) {

        $newStatus = trim($_POST['status'] ?? '');

        $allowedStatuses = [
            'Pending',
            'Preparing',
            'Ready',
            'Completed',
            'Cancelled'
        ];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            throw new Exception("Invalid order status.");
        }

        $updateSql = "UPDATE orders
                      SET status = ?
                      WHERE order_id = ?";

        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("si", $newStatus, $orderId);
        $updateStmt->execute();

        $updateStmt->close();

        $_SESSION['success_msg'] =
            "Order status updated successfully.";

    }

    // =====================================
    // CUSTOMER: UPDATE PICKUP TIME
    // =====================================

    else {

        $newPickupTime = trim($_POST['pickup_time'] ?? '');

        $allowedTimes = [
            '10:00', '10:30',
            '11:00', '11:30',
            '12:00', '12:30',
            '13:00', '13:30',
            '14:00', '14:30',
            '15:00', '15:30',
            '16:00', '16:30',
            '17:00', '17:30',
            '18:00'
        ];

        if (!in_array($newPickupTime, $allowedTimes, true)) {
            throw new Exception("Please select a valid pickup time.");
        }

        // Customers can only change time
        // while the order is Pending or Preparing
        if (!in_array($order['status'], ['Pending', 'Preparing'], true)) {
            throw new Exception(
                "Pickup time cannot be changed for this order."
            );
        }

        $updateSql = "UPDATE orders
                      SET pickup_time = ?
                      WHERE order_id = ?
                      AND user_id = ?";

        $updateStmt = $conn->prepare($updateSql);

        $updateStmt->bind_param(
            "sii",
            $newPickupTime,
            $orderId,
            $userId
        );

        $updateStmt->execute();
        $updateStmt->close();

        $_SESSION['success_msg'] =
            "Pickup time updated successfully.";
    }

} catch (Throwable $e) {

    error_log("Order Update Error: " . $e->getMessage());

    $_SESSION['error_msg'] = $e->getMessage();
}

// Return to orders page
header("Location: ../pickup_orders.php");
exit;

?>
