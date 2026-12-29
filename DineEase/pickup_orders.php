<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/config/db.php';

$cartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

$isLoggedIn = true;
$userId = (int) $_SESSION['user_id'];
$isAdmin = strtolower($_SESSION['role'] ?? '') === 'admin';
$fullName = $_SESSION['full_name'] ?? '';

$hostOnly = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'), PHP_URL_HOST) ?: '127.0.0.1';
$reservationHost = in_array($hostOnly, ['localhost', '127.0.0.1'], true) ? $hostOnly : 'localhost';
$reservationUrl = getenv('RESERVATION_CREATE_URL') ?: "http://{$reservationHost}:8000/reservations/create";

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['error_msg'], $_SESSION['success_msg']);

$orders = [];

try {
    if ($isAdmin) {
        $orderStmt = $pdo->query(
            'SELECT o.order_id, o.user_id, u.full_name, u.email, o.pickup_date, o.pickup_time,
                    o.total_amount, o.status, o.special_notes, o.created_at
             FROM orders o
             INNER JOIN users u ON u.user_id = o.user_id
             ORDER BY o.order_id DESC'
        );
    } else {
        $orderStmt = $pdo->prepare(
            'SELECT o.order_id, o.user_id, o.pickup_date, o.pickup_time,
                    o.total_amount, o.status, o.special_notes, o.created_at
             FROM orders o
             WHERE o.user_id = ?
             ORDER BY o.order_id DESC'
        );
        $orderStmt->execute([$userId]);
    }

    $orderRows = $orderStmt->fetchAll();

    if (!empty($orderRows)) {
        $orderIds = array_column($orderRows, 'order_id');
        $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
        $itemStmt = $pdo->prepare(
            "SELECT oi.order_id, oi.quantity, oi.unit_price, oi.subtotal, m.name
             FROM order_items oi
             INNER JOIN menu_items m ON m.item_id = oi.item_id
             WHERE oi.order_id IN ({$placeholders})
             ORDER BY oi.order_item_id ASC"
        );
        $itemStmt->execute($orderIds);

        $itemsByOrder = [];
        foreach ($itemStmt->fetchAll() as $itemRow) {
            $itemsByOrder[(int) $itemRow['order_id']][] = $itemRow;
        }

        foreach ($orderRows as $row) {
            $oid = (int) $row['order_id'];
            $row['items'] = $itemsByOrder[$oid] ?? [];
            $orders[] = $row;
        }
    }
} catch (PDOException $e) {
    error_log('Pickup orders fetch error: ' . $e->getMessage());
    if ($errorMessage === '') {
        $errorMessage = 'Unable to load orders right now. Please try again.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | DineEase</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">


    <style>

        /* ========================================
           DINEEASE BRAND LOGO
        ======================================== */

        .de-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .de-brand-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 12px;
            background-color: #4A6B3E;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .de-brand-text {
            display: flex;
            flex-direction: column;
        }

        .de-brand-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            line-height: 1.1;
            color: #4A6B3E;
            letter-spacing: -0.02em;
        }

        .de-brand-sub {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.72rem;
            color: #64715E;
            font-weight: 500;
            line-height: 1.4;
        }

        .de-brand:hover .de-brand-title {
            color: #39552F;
        }


        /* ========================================
           GENERAL
        ======================================== */

        body {
            background: #FDF8F2;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
        }


        /* ========================================
           ORDERS HEADING
        ======================================== */

        .orders-heading {
            padding: 55px 15px 35px;
            text-align: center;
        }

        .orders-heading h1 {
            color: #2C3527;
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
        }

        .orders-heading p {
            color: #777;
        }


        /* ========================================
           ORDERS SECTION
        ======================================== */

        .orders-section {
            padding-bottom: 75px;
            min-height: 450px;
        }

        .orders-container {
            background: #FFFFFF;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            color: #2C3527;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 25px;
        }


        /* ========================================
           EMPTY ORDERS
        ======================================== */

        .empty-orders {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-orders i {
            font-size: 65px;
            color: #C8D2C1;
            margin-bottom: 22px;
        }

        .empty-orders h4 {
            color: #2C3527;
            font-weight: 700;
        }

        .empty-orders p {
            color: #777;
            margin-bottom: 25px;
        }

        .browse-btn {
            display: inline-block;
            background: #F38C2C;
            color: #FFFFFF;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .browse-btn:hover {
            background: #DB7418;
            color: #FFFFFF;
        }


        /* ========================================
           ORDER CARD
        ======================================== */

        .order-card {
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            background: #FFFFFF;
        }

        .order-number {
            color: #4A6B3E;
            font-weight: 700;
            font-size: 17px;
        }

        .order-info {
            color: #777;
            font-size: 14px;
        }

        .order-total {
            color: #2C3527;
            font-size: 19px;
            font-weight: 700;
        }


        /* ========================================
           ORDER STATUS
        ======================================== */

        .status-badge {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .status-confirmed {
            background: #D1ECF1;
            color: #0C5460;
        }

        .status-preparing {
            background: #E2D9F3;
            color: #563D7C;
        }

        .status-ready {
            background: #D4EDDA;
            color: #155724;
        }

        .status-collected {
            background: #E2E3E5;
            color: #383D41;
        }

        .status-cancelled {
            background: #F8D7DA;
            color: #721C24;
        }


        /* ========================================
           ORDER ITEMS
        ======================================== */

        .order-items {
            border-top: 1px solid #EEEEEE;
            margin-top: 18px;
            padding-top: 15px;
        }

        .order-item-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 6px 0;
            color: #555;
        }


        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */

        @media (max-width: 576px) {

            .orders-heading h1 {
                font-size: 34px;
            }

            .orders-container {
                padding: 20px;
            }

            .order-card {
                padding: 17px;
            }

            .de-brand-icon {
                width: 36px;
                height: 36px;
                min-width: 36px;
                font-size: 1.1rem;
            }

            .de-brand-title {
                font-size: 1.15rem;
            }

            .de-brand-sub {
                font-size: 0.65rem;
            }

        }

    </style>

</head>

<body>


<!-- ========================================
     NAVBAR
========================================= -->

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

    <div class="container">

        <!-- DINEEASE LOGO -->
        <a class="de-brand" href="index.php">

            <span class="de-brand-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </span>

            <div class="de-brand-text">

                <div class="de-brand-title">
                    DineEase
                </div>

                <div class="de-brand-sub">
                    Restaurant Ordering &amp; Reservation
                </div>

            </div>

        </a>


        <!-- MOBILE TOGGLE -->
        <button
            class="navbar-toggler border-0"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- NAVIGATION LINKS -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-3">

                <!-- HOME -->
                <li class="nav-item">

                    <a class="nav-link" href="index.php">
                        Home
                    </a>

                </li>


                <!-- MENU -->
                <li class="nav-item">

                    <a class="nav-link" href="menu.php">
                        Menu
                    </a>

                </li>


                <!-- RESERVATION -->
                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="<?= htmlspecialchars($reservationUrl) ?>"
                    >
                        Reservation
                    </a>

                </li>


                <!-- MY ORDERS -->
                <?php if ($isLoggedIn): ?>

                    <li class="nav-item">

                        <a
                            class="nav-link active fw-bold"
                            href="pickup_orders.php"
                        >
                            My Orders
                        </a>

                    </li>

                <?php endif; ?>


                <!-- CART -->
                <li class="nav-item">

                    <a class="nav-link" href="cart.php">

                        <i class="bi bi-cart3"></i>

                        Cart (<?= (int) $cartCount ?>)

                    </a>

                </li>


                <!-- ACCOUNT -->
                <?php if ($isLoggedIn): ?>

                    <li class="nav-item">

                        <span class="nav-link">
                            Hi, <?= htmlspecialchars($fullName) ?>
                        </span>

                    </li>


                    <!-- LOGOUT -->
                    <li class="nav-item">

                        <a
                            class="btn btn-outline-green btn-sm"
                            href="actions/logout.php"
                        >
                            Logout
                        </a>

                    </li>

                <?php else: ?>

                    <!-- LOGIN -->
                    <li class="nav-item">

                        <a class="nav-link" href="login.php">
                            Login
                        </a>

                    </li>


                    <!-- SIGN UP -->
                    <li class="nav-item">

                        <a
                            class="btn btn-green btn-sm px-3"
                            href="register.php"
                        >
                            Sign Up
                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>


<!-- ========================================
     PAGE HEADING
========================================= -->

<section class="orders-heading">

    <div class="container">

        <h1>
            My Orders
        </h1>

        <p class="mt-2">
            Track your food orders and collection status.
        </p>

    </div>

</section>


<!-- ========================================
     ORDERS CONTENT
========================================= -->

<section class="orders-section">

    <div class="container">

        <div class="orders-container">


            <!-- SECTION TITLE -->
            <h5 class="section-title">

                <i
                    class="bi bi-receipt me-2"
                    style="color: #4A6B3E;"
                ></i>

                Order History

            </h5>


            <!-- SUCCESS MESSAGE -->
            <?php if ($successMessage): ?>

                <div class="alert alert-success">

                    <?= htmlspecialchars($successMessage) ?>

                </div>

            <?php endif; ?>


            <!-- ERROR MESSAGE -->
            <?php if ($errorMessage): ?>

                <div class="alert alert-danger">

                    <?= htmlspecialchars($errorMessage) ?>

                </div>

            <?php endif; ?>


            <?php if (empty($orders)): ?>

                <!-- EMPTY ORDERS -->
                <div class="empty-orders">

                    <i class="bi bi-bag"></i>

                    <h4>
                        No Orders Yet
                    </h4>

                    <p>
                        You haven't placed any food orders yet.
                        Explore our menu and place your first order!
                    </p>

                    <a href="menu.php" class="browse-btn">

                        Browse Menu

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </div>

            <?php else: ?>


                <!-- ORDER CARDS -->
                <?php foreach ($orders as $order): ?>
                    <?php
                    $orderId = (int) $order['order_id'];
                    $statusRaw = $order['status'];
                    $statusKey = strtolower($statusRaw);

                    $statusClass = match ($statusKey) {
                        'pending' => 'status-pending',
                        'preparing' => 'status-preparing',
                        'ready' => 'status-ready',
                        'completed' => 'status-collected',
                        'cancelled' => 'status-cancelled',
                        default => 'status-collected',
                    };

                    $pickupTimeValue = substr((string) $order['pickup_time'], 0, 5);
                    $pickupTimeDisplay = date('g:i A', strtotime($order['pickup_time']));
                    $canUpdateTime = $isAdmin || in_array($statusRaw, ['Pending', 'Preparing'], true);
                    $canDeleteOrder = $isAdmin || $statusRaw !== 'Completed';
                    ?>

                    <div class="order-card">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                            <!-- ORDER INFORMATION -->
                            <div>
                                <div class="order-number">
                                    Order #<?= $orderId ?>
                                </div>

                                <?php if ($isAdmin && !empty($order['full_name'])): ?>
                                    <div class="order-info mt-1">
                                        Customer: <strong><?= htmlspecialchars($order['full_name']) ?></strong>
                                        (<?= htmlspecialchars($order['email'] ?? '') ?>)
                                    </div>
                                <?php endif; ?>

                                <div class="order-info mt-2">
                                    Pickup Date: <?= htmlspecialchars($order['pickup_date']) ?>
                                </div>

                                <div class="order-info">
                                    Collection Time: <?= htmlspecialchars($pickupTimeDisplay) ?>
                                </div>

                                <?php if (!empty($order['special_notes'])): ?>
                                    <div class="order-info mt-1">
                                        Notes: <?= htmlspecialchars($order['special_notes']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- ORDER STATUS -->
                            <span class="status-badge <?= $statusClass ?>">
                                <?= htmlspecialchars($statusRaw) ?>
                            </span>

                        </div>

                        <!-- ORDER ITEMS -->
                        <div class="order-items">
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="order-item-row">
                                    <span>
                                        <?= htmlspecialchars($item['name']) ?>
                                        × <?= (int) $item['quantity'] ?>
                                    </span>
                                    <span>
                                        RM <?= number_format((float) $item['subtotal'], 2) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- ORDER TOTAL -->
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                            <span class="fw-semibold">
                                Total Amount
                            </span>
                            <span class="order-total">
                                RM <?= number_format((float) $order['total_amount'], 2) ?>
                            </span>
                        </div>

                        <!-- ORDER ACTIONS: UPDATE PICKUP TIME & DELETE MODAL -->
                        <?php if ($canUpdateTime || $canDeleteOrder): ?>
                            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mt-3 pt-3 border-top">

                                <?php if ($canUpdateTime): ?>
                                    <form method="POST" action="actions/order_update.php" class="d-flex flex-wrap align-items-end gap-2">
                                        <input type="hidden" name="order_id" value="<?= $orderId ?>">
                                        <div>
                                            <label class="form-label small mb-1 fw-semibold" for="pickup_time_<?= $orderId ?>">
                                                Update Pickup Time
                                            </label>
                                            <input
                                                type="time"
                                                id="pickup_time_<?= $orderId ?>"
                                                name="pickup_time"
                                                class="form-control form-control-sm"
                                                value="<?= htmlspecialchars($pickupTimeValue) ?>"
                                                required
                                            >
                                        </div>
                                        <button type="submit" class="btn btn-sm" style="background:#4A6B3E;color:#fff;font-weight:600;">
                                            <i class="bi bi-clock-history me-1"></i>Update Time
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="small text-muted">
                                        Pickup time cannot be changed for <?= htmlspecialchars($statusRaw) ?> orders.
                                    </span>
                                <?php endif; ?>

                                <?php if ($canDeleteOrder): ?>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteOrderModal"
                                        data-order-id="<?= $orderId ?>"
                                        data-order-summary="Order #<?= $orderId ?> (<?= htmlspecialchars($order['pickup_date']) ?> at <?= htmlspecialchars($pickupTimeDisplay) ?> — RM <?= number_format((float) $order['total_amount'], 2) ?>)"
                                    >
                                        <i class="bi bi-trash3 me-1"></i>Cancel / Delete Order
                                    </button>
                                <?php endif; ?>

                            </div>
                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

</section>


<!-- ========================================
     FOOTER
========================================= -->

<footer class="footer">

    <div class="container">

        <div class="row g-4">

            <!-- BRAND -->
            <div class="col-md-6">

                <a href="index.php" class="footer-brand">
                    DineEase
                </a>

                <p>
                    Fresh food, easy ordering and convenient
                    pickup — all in one place.
                </p>

            </div>


            <!-- QUICK LINKS -->
            <div class="col-md-3">

                <h6>
                    Quick Links
                </h6>

                <a href="index.php">
                    Home
                </a>

                <a href="menu.php">
                    Menu
                </a>

                <a href="<?= htmlspecialchars($reservationUrl) ?>">
                    Reservation
                </a>

                <?php if ($isLoggedIn): ?>

                    <a href="pickup_orders.php">
                        My Orders
                    </a>

                <?php endif; ?>

            </div>


            <!-- ACCOUNT -->
            <div class="col-md-3">

                <h6>
                    Account
                </h6>

                <?php if ($isLoggedIn): ?>

                    <a href="actions/logout.php">
                        Logout
                    </a>

                <?php else: ?>

                    <a href="login.php">
                        Login
                    </a>

                    <a href="register.php">
                        Register
                    </a>

                <?php endif; ?>

                <a href="cart.php">
                    Shopping Cart
                </a>

            </div>

        </div>


        <hr>


        <!-- COPYRIGHT -->
        <div class="footer-bottom">

            © <?= date('Y') ?> DineEase. All Rights Reserved.

        </div>

    </div>

</footer>


<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DELETE ORDER CONFIRMATION MODAL -->
<div class="modal fade" id="deleteOrderModal" tabindex="-1" aria-labelledby="deleteOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="deleteOrderModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Order Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to delete this pickup order?</p>
                <div class="p-3 rounded-3 small fw-semibold" style="background:#FDF8F2;border:1px solid #EAECE5;" id="deleteOrderSummary"></div>
                <p class="small text-danger mt-2 mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="actions/order_delete.php">
                    <input type="hidden" name="order_id" id="deleteOrderId" value="">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash3 me-1"></i>Yes, Delete Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const deleteOrderModal = document.getElementById('deleteOrderModal');
if (deleteOrderModal) {
    deleteOrderModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteOrderId').value = button.getAttribute('data-order-id');
        document.getElementById('deleteOrderSummary').textContent = button.getAttribute('data-order-summary');
    });
}
</script>

</body>

</html>