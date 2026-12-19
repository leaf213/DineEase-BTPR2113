<?php
session_start();

// Require customer login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_msg'] = 'Please login to view your orders.';
    header('Location: login.php');
    exit;
}

$cartCount = isset($_SESSION['cart'])
    ? array_sum($_SESSION['cart'])
    : 0;

$fullName = $_SESSION['full_name'] ?? 'Customer';

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['error_msg'], $_SESSION['success_msg']);

// Database integration will be added later.
// Orders must be retrieved from the database.
$orders = [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | DineEase</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #FDF8F2;
            min-height: 100vh;
        }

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

        .orders-section {
            padding-bottom: 75px;
            min-height: 450px;
        }

        .orders-container {
            background: white;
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

        .empty-orders {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-orders i {
            font-size: 65px;
            color: #c8d2c1;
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
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .browse-btn:hover {
            background: #db7418;
            color: white;
        }

        .order-card {
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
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

        .status-badge {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-preparing {
            background: #e2d9f3;
            color: #563d7c;
        }

        .status-ready {
            background: #d4edda;
            color: #155724;
        }

        .status-collected {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .order-items {
            border-top: 1px solid #eee;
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
        }
    </style>
</head>

<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="index.php"
           style="color:#4A6B3E;">
            DineEase
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="menu.php">Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active fw-bold"
                       href="pickup_orders.php">
                        My Orders
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="http://localhost:8000/reservations/create">
                        Reservation
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        Cart (<?= (int)$cartCount ?>)
                    </a>
                </li>

                <li class="nav-item">
                    <span class="nav-link">
                        Hi, <?= htmlspecialchars($fullName) ?>
                    </span>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- Heading -->
<section class="orders-heading">

    <div class="container">

        <h1>My Orders</h1>

        <p class="mt-2">
            Track your food orders and collection status.
        </p>

    </div>

</section>

<!-- Orders Content -->
<section class="orders-section">

    <div class="container">

        <div class="orders-container">

            <h5 class="section-title">
                <i class="fa-solid fa-receipt me-2"
                   style="color:#4A6B3E;"></i>
                Order History
            </h5>

            <!-- Success Message -->
            <?php if ($successMessage): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($successMessage) ?>
                </div>

            <?php endif; ?>

            <!-- Error Message -->
            <?php if ($errorMessage): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>

            <?php endif; ?>

            <?php if (empty($orders)): ?>

                <!-- Empty Orders -->
                <div class="empty-orders">

                    <i class="fa-solid fa-bag-shopping"></i>

                    <h4>No Orders Yet</h4>

                    <p>
                        You haven't placed any food orders yet.
                        Explore our menu and place your first order!
                    </p>

                    <a href="menu.php" class="browse-btn">
                        Browse Menu
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>

                </div>

            <?php else: ?>

                <!-- Order Cards -->
                <?php foreach ($orders as $order): ?>

                    <div class="order-card">

                        <div class="d-flex justify-content-between
                                    align-items-start flex-wrap gap-3">

                            <div>

                                <div class="order-number">
                                    Order #<?= (int)$order['order_id'] ?>
                                </div>

                                <div class="order-info mt-2">
                                    Order Date:
                                    <?= htmlspecialchars($order['order_date']) ?>
                                </div>

                                <div class="order-info">
                                    Collection Time:
                                    <?= htmlspecialchars($order['collection_time']) ?>
                                </div>

                            </div>

                            <span class="status-badge">
                                <?= htmlspecialchars($order['order_status']) ?>
                            </span>

                        </div>

                        <div class="order-items">

                            <?php foreach ($order['items'] as $item): ?>

                                <div class="order-item-row">

                                    <span>
                                        <?= htmlspecialchars($item['item_name']) ?>
                                        × <?= (int)$item['quantity'] ?>
                                    </span>

                                    <span>
                                        RM <?= number_format($item['subtotal'], 2) ?>
                                    </span>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="d-flex justify-content-between
                                    align-items-center mt-3">

                            <span class="fw-semibold">
                                Total Amount
                            </span>

                            <span class="order-total">
                                RM <?= number_format($order['total_amount'], 2) ?>
                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

</section>

<!-- Footer -->
<footer class="text-center py-4 bg-white border-top">

    <p class="mb-1 fw-bold" style="color:#4A6B3E;">
        DineEase
    </p>

    <small class="text-muted">
        © <?= date('Y') ?> DineEase. All rights reserved.
    </small>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>