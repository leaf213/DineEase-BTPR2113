<?php
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../checkout.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_msg'] = 'Please log in to place a pickup order.';
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$userId = (int) $_SESSION['user_id'];
$rawItemIds = $_POST['item_id'] ?? null;
$rawQuantities = $_POST['quantity'] ?? null;
$pickupDate = trim((string) ($_POST['pickup_date'] ?? ''));
$pickupTime = trim((string) ($_POST['pickup_time'] ?? ''));
// Form POST field is "notes" per specification & checkout.php; Group07.sql column is "special_notes".
$notes = trim((string) ($_POST['notes'] ?? ''));

$errors = [];

// Validate pickup date (must be a real YYYY-MM-DD date and not earlier than today).
$dateObj = DateTimeImmutable::createFromFormat('!Y-m-d', $pickupDate);
$dateErrors = DateTimeImmutable::getLastErrors();
$isValidDate = $dateObj !== false
    && $dateObj->format('Y-m-d') === $pickupDate
    && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0));

if ($pickupDate === '') {
    $errors[] = 'Please select a pickup date.';
} elseif (!$isValidDate) {
    $errors[] = 'Invalid pickup date format. Use YYYY-MM-DD.';
} elseif ($pickupDate < date('Y-m-d')) {
    $errors[] = 'Pickup date cannot be earlier than today.';
}

// Validate pickup time (accepts HH:MM or HH:MM:SS and normalizes to HH:MM:SS).
$normalizedTime = null;
if ($pickupTime === '') {
    $errors[] = 'Please select a pickup time.';
} elseif (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $pickupTime)) {
    $normalizedTime = strlen($pickupTime) === 5 ? $pickupTime . ':00' : $pickupTime;
} else {
    $errors[] = 'Invalid pickup time format. Use HH:MM.';
}

if (mb_strlen($notes) > 500) {
    $errors[] = 'Order notes cannot exceed 500 characters.';
}

// Validate item_id[] and quantity[] strictly (reject empty arrays, mismatched counts, <= 0 or non-integer values).
$requestedItems = [];
if (!is_array($rawItemIds) || !is_array($rawQuantities) || count($rawItemIds) === 0 || count($rawItemIds) !== count($rawQuantities)) {
    $errors[] = 'Please include at least one valid menu item with a quantity.';
} else {
    $count = count($rawItemIds);
    for ($i = 0; $i < $count; $i++) {
        $itemId = filter_var($rawItemIds[$i], FILTER_VALIDATE_INT);
        $quantity = filter_var($rawQuantities[$i], FILTER_VALIDATE_INT);

        if ($itemId === false || $itemId <= 0) {
            $errors[] = 'Invalid menu item selection.';
            break;
        }

        if ($quantity === false || $quantity <= 0) {
            $errors[] = 'Item quantity must be a whole number greater than 0.';
            break;
        }

        if ($quantity > 100) {
            $errors[] = 'Maximum quantity per item is 100.';
            break;
        }

        $requestedItems[$itemId] = ($requestedItems[$itemId] ?? 0) + $quantity;

        if ($requestedItems[$itemId] > 100) {
            $errors[] = 'Maximum combined quantity per item is 100.';
            break;
        }
    }
}

if (!empty($errors)) {
    $_SESSION['error_msg'] = implode(' ', $errors);
    header('Location: ../checkout.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $itemIds = array_keys($requestedItems);
    $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
    $menuStmt = $pdo->prepare(
        "SELECT item_id, name, price, is_available
         FROM menu_items
         WHERE item_id IN ({$placeholders})"
    );
    $menuStmt->execute($itemIds);
    $menuRows = $menuStmt->fetchAll();

    $menuMap = [];
    foreach ($menuRows as $row) {
        $menuMap[(int) $row['item_id']] = $row;
    }

    $orderItems = [];
    $totalCents = 0;

    foreach ($requestedItems as $itemId => $quantity) {
        if (!isset($menuMap[$itemId])) {
            $pdo->rollBack();
            $_SESSION['error_msg'] = 'One or more selected menu items no longer exist.';
            header('Location: ../checkout.php');
            exit;
        }

        $menuItem = $menuMap[$itemId];
        if ((int) $menuItem['is_available'] !== 1) {
            $pdo->rollBack();
            $_SESSION['error_msg'] = "Sorry, {$menuItem['name']} is currently unavailable.";
            header('Location: ../checkout.php');
            exit;
        }

        // Compute prices server-side in integer cents to avoid floating-point drift.
        $unitCents = (int) round(((float) $menuItem['price']) * 100);
        $subtotalCents = $unitCents * $quantity;
        $totalCents += $subtotalCents;

        $orderItems[] = [
            'item_id' => $itemId,
            'quantity' => $quantity,
            'unit_price' => number_format($unitCents / 100, 2, '.', ''),
            'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
        ];
    }

    $totalAmount = number_format($totalCents / 100, 2, '.', '');
    $notesValue = $notes !== '' ? $notes : null;

    $orderStmt = $pdo->prepare(
        "INSERT INTO orders (user_id, pickup_date, pickup_time, total_amount, status, special_notes)
         VALUES (?, ?, ?, ?, 'Pending', ?)"
    );
    $orderStmt->execute([
        $userId,
        $pickupDate,
        $normalizedTime,
        $totalAmount,
        $notesValue,
    ]);

    $orderId = (int) $pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        'INSERT INTO order_items (order_id, item_id, quantity, unit_price, subtotal)
         VALUES (?, ?, ?, ?, ?)'
    );
    foreach ($orderItems as $item) {
        $itemStmt->execute([
            $orderId,
            $item['item_id'],
            $item['quantity'],
            $item['unit_price'],
            $item['subtotal'],
        ]);
    }

    $pdo->commit();

    $pickupNumber = sprintf('PK-%04d', $orderId);
    $_SESSION['cart'] = [];
    $_SESSION['new_pickup_number'] = $pickupNumber;
    $_SESSION['success_msg'] = "Order #{$orderId} ({$pickupNumber}) placed successfully! Total: RM {$totalAmount}.";
    header('Location: ../pickup_orders.php');
    exit;
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Order create error: ' . $e->getMessage());
    $_SESSION['error_msg'] = 'Failed to place your order due to a server error. Please try again.';
    header('Location: ../checkout.php');
    exit;
}
