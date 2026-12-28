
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

// Get submitted order ID
$orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId <= 0) {
    $_SESSION['error_msg'] = "Invalid order ID.";
    header("Location: ../pickup_orders.php");
    exit;
}

try {

    // Begin database transaction
    $conn->begin_transaction();

    // Retrieve order information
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

    // Customers can only delete their own orders
    if (!$isAdmin && (int) $order['user_id'] !== $userId) {
        throw new Exception("You are not allowed to delete this order.");
    }

    // Customers cannot delete completed orders
    if (!$isAdmin && $order['status'] === 'Completed') {
        throw new Exception(
            "Completed orders cannot be deleted."
        );
    }

    // Delete related order items first
    $itemSql = "DELETE FROM order_items
                WHERE order_id = ?";

    $itemStmt = $conn->prepare($itemSql);
    $itemStmt->bind_param("i", $orderId);
    $itemStmt->execute();
    $itemStmt->close();

    // Delete the order
    $deleteSql = "DELETE FROM orders
                  WHERE order_id = ?";

    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $orderId);
    $deleteStmt->execute();
    $deleteStmt->close();

    // Commit database changes
    $conn->commit();

    $_SESSION['success_msg'] =
        "Order #" . $orderId . " has been deleted successfully.";

} catch (Throwable $e) {

    // Roll back if an error occurs
    $conn->rollback();

    error_log("Order Delete Error: " . $e->getMessage());

    $_SESSION['error_msg'] =
        "Unable to delete this order. Please try again.";

}

// Return to orders page
header("Location: ../pickup_orders.php");
exit;

?>
