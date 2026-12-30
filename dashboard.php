<?php

session_start();


// ========================================
// REQUIRE LOGIN
// ========================================


// ========================================
// CHECK ADMIN ROLE
// ========================================

$userRole = strtolower($_SESSION['role'] ?? '');

if ($userRole !== 'admin') {

    header('Location: index.php');

    exit;
}


// ========================================
// DASHBOARD VARIABLES
// ========================================

$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? 'Admin';

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['error_msg'], $_SESSION['success_msg']);


require_once __DIR__ . '/config/db.php';

$hostOnly = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'), PHP_URL_HOST) ?: '127.0.0.1';
$reservationHost = in_array($hostOnly, ['localhost', '127.0.0.1'], true) ? $hostOnly : 'localhost';
$reservationUrl = getenv('RESERVATION_CREATE_URL') ?: "http://{$reservationHost}:8000/reservations/create";
$reservationAdminUrl = "http://{$reservationHost}:8000/reservations";

$allowedStatuses = ['Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled'];
$totalOrders = '0';
$pendingOrders = '0';
$totalCustomers = '0';
$totalMenuItems = '0';
$orders = [];

try {
    $totalOrders = (string) (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    $pendingOrders = (string) (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
    $totalCustomers = (string) (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
    $totalMenuItems = (string) (int) $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();

    $orderStmt = $pdo->query(
        'SELECT o.order_id, o.user_id, u.full_name, u.email, o.pickup_date, o.pickup_time,
                o.total_amount, o.status, o.special_notes, o.created_at
         FROM orders o
         INNER JOIN users u ON u.user_id = o.user_id
         ORDER BY o.order_id DESC'
    );
    $orderRows = $orderStmt->fetchAll();

    if (!empty($orderRows)) {
        $orderIds = array_column($orderRows, 'order_id');
        $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
        $itemStmt = $pdo->prepare(
            "SELECT oi.order_id, oi.quantity, m.name
             FROM order_items oi
             INNER JOIN menu_items m ON m.item_id = oi.item_id
             WHERE oi.order_id IN ({$placeholders})
             ORDER BY oi.order_item_id ASC"
        );
        $itemStmt->execute($orderIds);

        $itemsByOrder = [];
        foreach ($itemStmt->fetchAll() as $itemRow) {
            $itemsByOrder[(int) $itemRow['order_id']][] = $itemRow['name'] . ' ×' . (int) $itemRow['quantity'];
        }

        foreach ($orderRows as $row) {
            $row['item_summary'] = implode(', ', $itemsByOrder[(int) $row['order_id']] ?? []);
            $orders[] = $row;
        }
    }
} catch (PDOException $e) {
    error_log('Dashboard load error: ' . $e->getMessage());
    if ($errorMessage === '') {
        $errorMessage = 'Unable to load dashboard data from the database.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | DineEase</title>


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- Google Fonts -->

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- Global CSS -->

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
            flex-shrink: 0;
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
            white-space: nowrap;
        }

        @media (min-width: 992px) {
            .navbar .navbar-nav {
                gap: 0.5rem !important;
            }

            .navbar .nav-link {
                margin: 0 6px !important;
                padding: 0.5rem 0.25rem !important;
                white-space: nowrap;
            }

            .navbar .btn-outline-green {
                white-space: nowrap;
                flex-shrink: 0;
            }
        }

        .de-brand:hover .de-brand-title {
            color: #39552F;
        }


        /* ========================================
           DASHBOARD PAGE
        ======================================== */

        body {
            background: #FDF8F2;
            min-height: 100vh;
        }

        .dashboard-heading {
            padding: 45px 0 30px;
        }

        .dashboard-heading h1 {
            color: #2C3527;
            font-weight: 800;
            font-size: 32px;
        }

        .dashboard-heading p {
            color: #777;
            margin-bottom: 0;
        }

        .dashboard-section {
            padding-bottom: 65px;
        }


        /* ========================================
           WELCOME CARD
        ======================================== */

        .welcome-card {
            background: #4A6B3E;
            color: white;
            padding: 28px 32px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome-card h3 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-card p {
            margin-bottom: 0;
            opacity: 0.9;
        }


        /* ========================================
           DASHBOARD SUMMARY CARDS
        ======================================== */

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            height: 100%;
        }

        .dashboard-card .card-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #edf3e9;
            color: #4A6B3E;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .dashboard-card h3 {
            color: #2C3527;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .dashboard-card p {
            color: #777;
            margin-bottom: 0;
            font-size: 14px;
        }


        /* ========================================
           SECTION TITLE
        ======================================== */

        .section-title {
            color: #2C3527;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 20px;
        }


        /* ========================================
           QUICK ACCESS CARDS
        ======================================== */

        .quick-link-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: white;
            padding: 22px;
            border-radius: 12px;
            text-decoration: none;
            color: #2C3527;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            transition: 0.3s;
            height: 100%;
        }

        .quick-link-card:hover {
            transform: translateY(-4px);
            color: #4A6B3E;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .quick-link-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fff2e6;
            color: #F38C2C;
            font-size: 19px;
            flex-shrink: 0;
        }

        .quick-link-card h6 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .quick-link-card small {
            color: #888;
        }


        /* ========================================
           INTEGRATION NOTICE
        ======================================== */

        .integration-notice {
            background: white;
            border: 1px solid #eee;
            border-left: 4px solid #F38C2C;
            padding: 18px 20px;
            border-radius: 8px;
            color: #666;
            font-size: 14px;
            margin-top: 30px;
        }


        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */

        @media (max-width: 576px) {

            .dashboard-heading h1 {
                font-size: 27px;
            }

            .welcome-card {
                padding: 23px;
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

        .orders-table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            margin-top: 35px;
        }

        .orders-table-card thead th {
            background-color: #4A6B3E;
            color: #FFFFFF;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            white-space: nowrap;
            border-bottom: none;
            padding: 13px 14px;
        }

        .orders-table-card tbody td {
            padding: 13px 14px;
            vertical-align: middle;
        }

        @media (max-width: 767.98px) {
            .orders-table-wrap,
            .table-responsive {
                overflow-x: visible !important;
                padding: 16px;
                background: #FAF8F5;
            }

            .vertical-orders-table,
            .vertical-orders-table thead,
            .vertical-orders-table tbody,
            .vertical-orders-table tr,
            .vertical-orders-table td {
                display: block;
                width: 100%;
            }

            .vertical-orders-table thead {
                display: none;
            }

            .vertical-orders-table tr {
                margin-bottom: 14px;
                padding: 14px 16px;
                border: 1px solid #E5E7E0;
                border-radius: 12px;
                background: #FFFFFF;
                box-shadow: 0 2px 8px rgba(44, 53, 39, 0.04);
            }

            .vertical-orders-table tr:last-child {
                margin-bottom: 0;
            }

            .vertical-orders-table td {
                min-width: 0 !important;
                max-width: 100% !important;
                padding: 7px 0 !important;
                border: none !important;
                border-bottom: 1px dashed #ECEEE9 !important;
                background: transparent !important;
                box-shadow: none !important;
                text-align: left !important;
                white-space: normal !important;
                overflow-wrap: anywhere;
            }

            .vertical-orders-table td:last-child {
                border-bottom: none !important;
                padding-bottom: 0 !important;
            }

            .vertical-orders-table td::before {
                content: attr(data-label);
                display: block;
                font-size: 11px;
                font-weight: 700;
                color: #4A6B3E;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                margin-bottom: 3px;
            }

            .vertical-orders-table .form-select {
                min-width: 0;
            }
        }

    </style>

</head>

<body>


    <!-- ========================================
         ADMIN NAVBAR
    ======================================== -->

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

        <div class="container">


            <!-- DINEEASE LOGO -->

            <a class="de-brand" href="dashboard.php">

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


            <!-- MOBILE NAVBAR TOGGLER -->

            <button
                class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- NAVIGATION LINKS -->

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-2">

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

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a class="nav-link active fw-bold" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <!-- ALL ORDERS -->
                    <li class="nav-item">
                        <a class="nav-link" href="pickup_orders.php">
                            All Orders
                        </a>
                    </li>

                    <!-- RESERVATIONS -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="<?= htmlspecialchars($reservationAdminUrl) ?>"
                        >
                            Reservations
                        </a>
                    </li>

                    <!-- ACCOUNT -->
                    <li class="nav-item">
                        <span class="nav-link">
                            Hi, <?= htmlspecialchars($fullName) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a
                            class="btn btn-outline-green btn-sm"
                            href="actions/logout.php"
                        >
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- ========================================
         DASHBOARD HEADING
    ======================================== -->

    <section class="dashboard-heading">

        <div class="container">

            <h1>
                Admin Dashboard
            </h1>

            <p>
                Welcome back! Here is your DineEase overview.
            </p>

        </div>

    </section>


    <!-- ========================================
         DASHBOARD CONTENT
    ======================================== -->

    <section class="dashboard-section">

        <div class="container">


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


            <!-- WELCOME CARD -->

            <div class="welcome-card">

                <h3>
                    Welcome, <?= htmlspecialchars($fullName) ?>!
                </h3>

                <p>
                    Manage your DineEase food ordering system from here.
                </p>

            </div>


            <!-- SUMMARY CARDS -->

            <div class="row g-4 mb-5">


                <!-- TOTAL ORDERS -->

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <h3>
                            <?= htmlspecialchars($totalOrders) ?>
                        </h3>

                        <p>
                            Total Orders
                        </p>

                    </div>

                </div>


                <!-- PENDING ORDERS -->

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <h3>
                            <?= htmlspecialchars($pendingOrders) ?>
                        </h3>

                        <p>
                            Pending Orders
                        </p>

                    </div>

                </div>


                <!-- TOTAL CUSTOMERS -->

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <h3>
                            <?= htmlspecialchars($totalCustomers) ?>
                        </h3>

                        <p>
                            Total Customers
                        </p>

                    </div>

                </div>


                <!-- TOTAL MENU ITEMS -->

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-utensils"></i>
                        </div>

                        <h3>
                            <?= htmlspecialchars($totalMenuItems) ?>
                        </h3>

                        <p>
                            Total Menu Items
                        </p>

                    </div>

                </div>

            </div>


            <!-- QUICK LINKS -->

            <h5 class="section-title">
                Quick Access
            </h5>

            <div class="row g-4">


                <!-- VIEW ORDERS -->

                <div class="col-12 col-md-6">

                    <a
                        href="pickup_orders.php"
                        class="quick-link-card">

                        <div class="quick-link-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <div>

                            <h6>
                                View Orders
                            </h6>

                            <small>
                                View pickup order history
                            </small>

                        </div>

                    </a>

                </div>


                <!-- VIEW MENU -->

                <div class="col-12 col-md-6">

                    <a
                        href="menu.php"
                        class="quick-link-card">

                        <div class="quick-link-icon">
                            <i class="fa-solid fa-utensils"></i>
                        </div>

                        <div>

                            <h6>
                                View Menu
                            </h6>

                            <small>
                                Browse available food items
                            </small>

                        </div>

                    </a>

                </div>

            </div>


            <!-- MANAGE PICKUP ORDERS -->
            <div class="orders-table-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-4 border-bottom">
                    <div>
                        <h5 class="section-title mb-1">Manage Pickup Orders</h5>
                        <small class="text-muted">Update order statuses or delete orders with confirmation.</small>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background:#edf3e9;color:#4A6B3E;">
                        <?= count($orders) ?> Order(s)
                    </span>
                </div>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-receipt fa-2x mb-2" style="color:#A8B59D;"></i>
                        <p class="mb-0">No pickup orders found yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive orders-table-wrap">
                        <table class="table table-hover align-middle mb-0 vertical-orders-table">
                            <thead>
                                <tr>
                                    <th>#ID</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Pickup Slot</th>
                                    <th>Total</th>
                                    <th>Notes</th>
                                    <th>Status Update</th>
                                    <th class="text-end">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <?php
                                    $orderId = (int) $order['order_id'];
                                    $pickupTimeDisplay = date('g:i A', strtotime($order['pickup_time']));
                                    ?>
                                    <tr>
                                        <td data-label="#ID" class="fw-bold" style="color:#4A6B3E;">#<?= $orderId ?></td>
                                        <td data-label="Customer">
                                            <div class="fw-semibold"><?= htmlspecialchars($order['full_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($order['email']) ?></small>
                                        </td>
                                        <td data-label="Items" style="min-width:180px;">
                                            <small><?= htmlspecialchars($order['item_summary'] ?: '—') ?></small>
                                        </td>
                                        <td data-label="Pickup Slot" class="text-nowrap">
                                            <div><?= htmlspecialchars($order['pickup_date']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($pickupTimeDisplay) ?></small>
                                        </td>
                                        <td data-label="Total" class="fw-semibold text-nowrap">
                                            RM <?= number_format((float) $order['total_amount'], 2) ?>
                                        </td>
                                        <td data-label="Notes" style="max-width:170px;">
                                            <small class="text-muted"><?= htmlspecialchars($order['special_notes'] ?: '—') ?></small>
                                        </td>
                                        <td data-label="Status Update" style="min-width:210px;">
                                            <form method="POST" action="actions/order_update.php" class="d-flex gap-2 align-items-center">
                                                <input type="hidden" name="order_id" value="<?= $orderId ?>">
                                                <select name="status" class="form-select form-select-sm" aria-label="Order #<?= $orderId ?> status">
                                                    <?php foreach ($allowedStatuses as $st): ?>
                                                        <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>>
                                                            <?= $st ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-sm flex-shrink-0" style="background:#4A6B3E;color:#fff;font-weight:600;">
                                                    Save
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#adminDeleteOrderModal"
                                                data-order-id="<?= $orderId ?>"
                                                data-order-summary="Order #<?= $orderId ?> — <?= htmlspecialchars($order['full_name']) ?> (RM <?= number_format((float) $order['total_amount'], 2) ?>)"
                                            >
                                                <i class="fa-solid fa-trash me-1"></i>Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </section>


    <!-- ========================================
         FOOTER
    ======================================== -->

    <footer class="footer">

        <div class="container">

            <div class="row g-4">


                <!-- BRAND INFORMATION -->

                <div class="col-md-6">

                    <a href="index.php" class="footer-brand">
                        DineEase
                    </a>

                    <p>
                        Fresh food, easy ordering and convenient pickup — all in one place.
                    </p>

                </div>


                <!-- QUICK LINKS -->

                <div class="col-md-3">

                    <h6>
                        Quick Links
                    </h6>

                    <a href="index.php">Home</a>
                    <a href="menu.php">Menu</a>
                    <a href="<?= htmlspecialchars($reservationUrl) ?>">Reservation</a>

                    <?php if ($isLoggedIn): ?>
                        <a href="pickup_orders.php">My Orders</a>
                    <?php endif; ?>
                </div>


                <!-- ACCOUNT -->

                <div class="col-md-3">

                    <h6>
                        Account
                    </h6>

                    <a href="actions/logout.php">
                        Logout
                    </a>

                    <a href="dashboard.php">
                        Dashboard
                    </a>

                </div>

            </div>


            <hr>

            <div class="footer-bottom">

                © <?= date('Y') ?> DineEase. All Rights Reserved.

            </div>

        </div>

    </footer>


    <!-- BOOTSTRAP JAVASCRIPT -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ADMIN DELETE ORDER CONFIRMATION MODAL -->
    <div class="modal fade" id="adminDeleteOrderModal" tabindex="-1" aria-labelledby="adminDeleteOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="adminDeleteOrderModalLabel">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>Confirm Order Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Permanently delete this pickup order and its items?</p>
                    <div class="p-3 rounded-3 small fw-semibold" style="background:#FDF8F2;border:1px solid #EAECE5;" id="adminDeleteOrderSummary"></div>
                    <p class="small text-danger mt-2 mb-0">This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="actions/order_delete.php">
                        <input type="hidden" name="order_id" id="adminDeleteOrderId" value="">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-trash me-1"></i>Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const adminDeleteOrderModal = document.getElementById('adminDeleteOrderModal');
        if (adminDeleteOrderModal) {
            adminDeleteOrderModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                document.getElementById('adminDeleteOrderId').value = button.getAttribute('data-order-id');
                document.getElementById('adminDeleteOrderSummary').textContent = button.getAttribute('data-order-summary');
            });
        }
    </script>

</body>

</html>