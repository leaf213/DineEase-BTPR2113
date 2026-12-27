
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
    header("Location: ../checkout.php");
    exit;
}

// Check whether cart is empty
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['error_msg'] = "Your shopping cart is empty.";
    header("Location: ../cart.php");
    exit;
}

// Get submitted form data
$pickupDate = trim($_POST['pickup_date'] ?? '');
$pickupTime = trim($_POST['pickup_time'] ?? '');
$notes = trim($_POST['notes'] ?? '');


// Validate collection date
$dateObject = DateTime::createFromFormat('!Y-m-d', $pickupDate);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $pickupDate ||
    $pickupDate < date('Y-m-d', strtotime('+1 day'))
) {
    $_SESSION['error_msg'] = "Please select a valid collection date.";
    header("Location: ../checkout.php");
    exit;
}

// Validate collection time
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

if (!in_array($pickupTime, $allowedTimes, true)) {
    $_SESSION['error_msg'] = "Please select a valid collection time.";
    header("Location: ../checkout.php");
    exit;
}

// Validate order notes
if (strlen($notes) > 500) {
    $_SESSION['error_msg'] = "Order notes cannot exceed 500 characters.";
    header("Location: ../checkout.php");
    exit;
}

// Combine collection date and time
$collectionDateTime = $pickupDate . ' ' . $pickupTime . ':00';

try {

    // Begin database transaction
    $conn->begin_transaction();

    $totalAmount = 0;
    $orderItems = [];

    // Retrieve current prices and availability
    $menuSql = "SELECT menu_item_id, price
                FROM menu_items
                WHERE menu_item_id = ?
                AND availability = 1";

    $menuStmt = $conn->prepare($menuSql);

    foreach ($_SESSION['cart'] as $itemId => $quantity) {

        $itemId = (int) $itemId;
        $quantity = (int) $quantity;

        if ($itemId <= 0 || $quantity < 1 || $quantity > 20) {
            throw new Exception("Invalid cart item.");
        }

        $menuStmt->bind_param("i", $itemId);
        $menuStmt->execute();

        $menuStmt->bind_result($dbItemId, $dbPrice);

        if (!$menuStmt->fetch()) {
            throw new Exception(
                "One or more items are no longer available."
            );
        }

        $menuStmt->free_result();

        $unitPrice = (float) $dbPrice;
        $subtotal = round($unitPrice * $quantity, 2);

        $totalAmount += $subtotal;

        $orderItems[] = [
            'menu_item_id' => $itemId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $subtotal
        ];
    }

    $menuStmt->close();

    $totalAmount = round($totalAmount, 2);

    if (empty($orderItems)) {
        throw new Exception("Your shopping cart is empty.");
    }

    // Insert order into orders table
    $orderSql = "INSERT INTO orders
                (user_id, total_amount, order_status,
                 collection_time, order_notes)
                VALUES (?, ?, 'Pending', ?, ?)";

    $orderStmt = $conn->prepare($orderSql);

    $userId = (int) $_SESSION['user_id'];

    $orderStmt->bind_param(
        "idss",
        $userId,
        $totalAmount,
        $collectionDateTime,
        $notes
    );

    $orderStmt->execute();

    // Get newly created order ID
    $orderId = $conn->insert_id;

    $orderStmt->close();

    // Insert individual items into order_items table
    $itemSql = "INSERT INTO order_items
                (order_id, menu_item_id, quantity,
                 unit_price, subtotal)
                VALUES (?, ?, ?, ?, ?)";

    $itemStmt = $conn->prepare($itemSql);

    foreach ($orderItems as $item) {

        $itemStmt->bind_param(
            "iiidd",
            $orderId,
            $item['menu_item_id'],
            $item['quantity'],
            $item['unit_price'],
            $item['subtotal']
        );

        $itemStmt->execute();
    }

    $itemStmt->close();

    // Commit transaction
    $conn->commit();

    // Clear shopping cart after successful order
    $_SESSION['cart'] = [];

    $_SESSION['success_msg'] =
        "Your order has been placed successfully! Order ID: #" . $orderId;

    // Redirect to My Orders
    header("Location: ../pickup_orders.php");
    exit;

} catch (Throwable $e) {

    // Roll back database changes
    $conn->rollback();

    error_log($e->getMessage());

    $_SESSION['error_msg'] =
        "Unable to place your order. Please check your cart and try again.";

    header("Location: ../checkout.php");
    exit;
}

?>
