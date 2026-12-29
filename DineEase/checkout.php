<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


require_once __DIR__ . '/config/db.php';

// ========================================
// MENU DATA (loaded dynamically from MySQL menu_items)
// ========================================

$menuItems = [];
try {
    $stmt = $pdo->query(
        'SELECT item_id, name, category, description, price, image_path
         FROM menu_items
         WHERE is_available = 1
         ORDER BY item_id ASC'
    );
    foreach ($stmt->fetchAll() as $row) {
        $menuItems[(int) $row['item_id']] = [
            'name' => $row['name'],
            'price' => (float) $row['price'],
            'image' => $row['image_path'] ?: 'images/burger.jpg',
        ];
    }
} catch (PDOException $e) {
    error_log('Menu load error (checkout.php): ' . $e->getMessage());
    $menuItems = [];
}


// ========================================
// CHECKOUT VARIABLES
// ========================================

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cartCount = array_sum($_SESSION['cart']);

$isLoggedIn = isset($_SESSION['user_id']);

$fullName = $_SESSION['full_name'] ?? '';

$total = 0;

$minDate = date('Y-m-d', strtotime('+1 day'));

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';
unset($_SESSION['error_msg'], $_SESSION['success_msg']);

$hostOnly = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'), PHP_URL_HOST) ?: '127.0.0.1';
$reservationHost = in_array($hostOnly, ['localhost', '127.0.0.1'], true) ? $hostOnly : 'localhost';
$reservationUrl = getenv('RESERVATION_CREATE_URL') ?: "http://{$reservationHost}:8000/reservations/create";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | DineEase</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/css/style.css">


    <style>

        /* ========================================
           CHECKOUT PAGE
        ======================================== */

        body {
            background: #FDF8F2;
        }


        /* ========================================
           CHECKOUT HEADING
        ======================================== */

        .checkout-heading {
            text-align: center;
            padding: 55px 20px 35px;
        }

        .checkout-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
            color: #2C3527;
        }


        /* ========================================
           CHECKOUT SECTION
        ======================================== */

        .checkout-section {
            padding-bottom: 75px;
        }

        .checkout-box {
            background: white;
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            color: #2C3527;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 22px;
        }


        /* ========================================
           FORM STYLES
        ======================================== */

        .form-label {
            color: #2C3527;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4A6B3E;
            box-shadow: 0 0 0 0.2rem rgba(74, 107, 62, 0.12);
        }


        /* ========================================
           ORDER ITEMS
        ======================================== */

        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #EEEEEE;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 9px;
        }

        .order-item-name {
            font-weight: 600;
            color: #2C3527;
        }

        .order-item-price {
            color: #777777;
            font-size: 14px;
        }


        /* ========================================
           ORDER SUMMARY
        ======================================== */

        .summary-total {
            border-top: 1px solid #EEEEEE;
            padding-top: 17px;
            margin-top: 17px;
            font-size: 19px;
            font-weight: 700;
        }


        /* ========================================
           CONFIRM BUTTON
        ======================================== */

        .confirm-btn {
            width: 100%;
            background: #F38C2C;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            transition: 0.3s;
        }

        .confirm-btn:hover {
            background: #DB7418;
        }


        /* ========================================
           BACK LINK
        ======================================== */

        .back-link {
            color: #4A6B3E;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }


        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */

        @media (max-width: 576px) {

            .checkout-heading h1 {
                font-size: 34px;
            }

            .checkout-box {
                padding: 20px;
            }

            .order-item {
                flex-wrap: wrap;
            }

        }

    </style>

</head>

<body>


    <!-- ========================================
         NAVBAR
    ======================================== -->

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

                <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">

                        <a class="nav-link" href="index.php">
                            Home
                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link" href="menu.php">
                            Menu
                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="<?= htmlspecialchars($reservationUrl) ?>">

                            Reservation

                        </a>

                    </li>


                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">

                            <a class="nav-link" href="pickup_orders.php">
                                My Orders
                            </a>

                        </li>

                    <?php endif; ?>


                    <li class="nav-item">

                        <a class="nav-link" href="cart.php">

                            <i class="bi bi-cart3"></i>

                            Cart (<?= (int) $cartCount ?>)

                        </a>

                    </li>


                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">

                            <span class="nav-link">
                                Hi, <?= htmlspecialchars($fullName) ?>
                            </span>

                        </li>

                        <li class="nav-item">

                            <a
                                class="btn btn-outline-green btn-sm"
                                href="actions/logout.php">

                                Logout

                            </a>

                        </li>

                    <?php else: ?>

                        <li class="nav-item">

                            <a class="nav-link" href="login.php">
                                Login
                            </a>

                        </li>

                        <li class="nav-item">

                            <a
                                class="btn btn-green btn-sm px-3"
                                href="register.php">

                                Sign Up

                            </a>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>


    <!-- ========================================
         CHECKOUT HEADING
    ======================================== -->

    <section class="checkout-heading">

        <div class="container">

            <h1>Checkout</h1>

            <p class="text-muted mt-2">
                Almost there! Confirm your order and collection time.
            </p>

        </div>

    </section>


    <!-- ========================================
         CHECKOUT CONTENT
    ======================================== -->

    <section class="checkout-section">

        <div class="container">

            <?php if ($successMessage): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <?= htmlspecialchars($successMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($errorMessage): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <?= htmlspecialchars($errorMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (empty($_SESSION['cart'])): ?>

                <div class="checkout-box text-center">

                    <i class="bi bi-cart-x fs-1 text-muted"></i>

                    <h4 class="mt-3">
                        Your cart is empty
                    </h4>

                    <p class="text-muted">
                        Please add some items before proceeding to checkout.
                    </p>

                    <a href="menu.php" class="btn btn-success px-4">
                        Browse Menu
                    </a>

                </div>

            <?php else: ?>

                <form method="POST" action="actions/order_create.php">

                    <div class="row g-4">


                        <!-- COLLECTION INFORMATION -->

                        <div class="col-lg-7">

                            <div class="checkout-box">

                                <h5 class="section-title">
                                    Collection Information
                                </h5>


                                <!-- COLLECTION DATE -->

                                <div class="mb-4">

                                    <label class="form-label">
                                        Collection Date
                                    </label>

                                    <input
                                        type="date"
                                        name="pickup_date"
                                        class="form-control"
                                        min="<?= htmlspecialchars($minDate) ?>"
                                        required>

                                </div>


                                <!-- COLLECTION TIME -->

                                <div class="mb-4">

                                    <label class="form-label">
                                        Collection Time
                                    </label>

                                    <select
                                        name="pickup_time"
                                        class="form-select"
                                        required>

                                        <option value="">
                                            Select a collection time
                                        </option>

                                        <option value="10:00">10:00 AM</option>
                                        <option value="10:30">10:30 AM</option>
                                        <option value="11:00">11:00 AM</option>
                                        <option value="11:30">11:30 AM</option>
                                        <option value="12:00">12:00 PM</option>
                                        <option value="12:30">12:30 PM</option>
                                        <option value="13:00">1:00 PM</option>
                                        <option value="13:30">1:30 PM</option>
                                        <option value="14:00">2:00 PM</option>
                                        <option value="14:30">2:30 PM</option>
                                        <option value="15:00">3:00 PM</option>
                                        <option value="15:30">3:30 PM</option>
                                        <option value="16:00">4:00 PM</option>
                                        <option value="16:30">4:30 PM</option>
                                        <option value="17:00">5:00 PM</option>
                                        <option value="17:30">5:30 PM</option>
                                        <option value="18:00">6:00 PM</option>

                                    </select>

                                </div>


                                <!-- ORDER NOTES -->

                                <div class="mb-4">

                                    <label class="form-label">

                                        Order Notes

                                        <span class="text-muted fw-normal">
                                            (Optional)
                                        </span>

                                    </label>

                                    <textarea
                                        name="notes"
                                        class="form-control"
                                        rows="4"
                                        maxlength="500"
                                        placeholder="Any special requests for your order?"></textarea>

                                </div>


                                <!-- PICKUP REMINDER -->

                                <div class="alert alert-light border small mb-0">

                                    <strong>Pickup Reminder:</strong>

                                    Please arrive at your selected collection time.

                                </div>

                            </div>

                        </div>


                        <!-- ORDER SUMMARY -->

                        <div class="col-lg-5">

                            <div class="checkout-box">

                                <h5 class="section-title">
                                    Your Order
                                </h5>


                                <!-- CART ITEMS -->

                                <?php foreach ($_SESSION['cart'] as $itemId => $quantity): ?>

                                    <?php

                                    if (!isset($menuItems[$itemId])) {
                                        continue;
                                    }

                                    $item = $menuItems[$itemId];

                                    $quantity = (int) $quantity;

                                    $subtotal = $item['price'] * $quantity;

                                    $total += $subtotal;

                                    ?>


                                    <div class="order-item">

                                        <img
                                            src="<?= htmlspecialchars($item['image']) ?>"
                                            alt="<?= htmlspecialchars($item['name']) ?>">

                                        <div class="flex-grow-1">

                                            <div class="order-item-name">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </div>

                                            <div class="order-item-price">

                                                RM <?= number_format($item['price'], 2) ?>

                                                × <?= $quantity ?>

                                            </div>

                                        </div>

                                        <strong>
                                            RM <?= number_format($subtotal, 2) ?>
                                        </strong>


                                        <!-- HIDDEN ITEM ID -->

                                        <input
                                            type="hidden"
                                            name="item_id[]"
                                            value="<?= (int) $itemId ?>">


                                        <!-- HIDDEN QUANTITY -->

                                        <input
                                            type="hidden"
                                            name="quantity[]"
                                            value="<?= $quantity ?>">

                                    </div>

                                <?php endforeach; ?>


                                <!-- COLLECTION FEE -->

                                <div class="d-flex justify-content-between mt-4">

                                    <span class="text-muted">
                                        Collection Fee
                                    </span>

                                    <span>
                                        RM 0.00
                                    </span>

                                </div>


                                <!-- TOTAL -->

                                <div class="d-flex justify-content-between summary-total">

                                    <span>
                                        Total
                                    </span>

                                    <span style="color: #4A6B3E;">
                                        RM <?= number_format($total, 2) ?>
                                    </span>

                                </div>


                                <!-- CONFIRM ORDER BUTTON -->

                                <button
                                    type="submit"
                                    class="confirm-btn mt-4">

                                    Confirm Order →

                                </button>


                                <!-- BACK TO CART -->

                                <a
                                    href="cart.php"
                                    class="back-link d-block text-center mt-3">

                                    ← Back to Cart

                                </a>

                            </div>

                        </div>

                    </div>

                </form>

            <?php endif; ?>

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


                <!-- ACCOUNT LINKS -->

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

            <div class="footer-bottom">

                © <?= date('Y') ?> DineEase. All Rights Reserved.

            </div>

        </div>

    </footer>


    <!-- BOOTSTRAP JAVASCRIPT -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>