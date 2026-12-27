
<?php

session_start();

// Require login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Connect to database
require_once "config/db.php";

// Initialize shopping cart
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Initialize variables
$menuItems = [];
$cartItems = [];
$total = 0;
$cartWarning = '';
$databaseError = '';

$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? '';

try {

    // Retrieve available menu items from database
    $sql = "SELECT
                mi.menu_item_id,
                mi.item_name,
                mi.description,
                mi.price,
                mi.image,
                c.category_name
            FROM menu_items mi
            INNER JOIN categories c
                ON mi.category_id = c.category_id
            WHERE mi.availability = 1
            ORDER BY mi.item_name";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {

        $itemId = (int) $row['menu_item_id'];

        $menuItems[$itemId] = [
            'name' => $row['item_name'],
            'description' => $row['description'] ?? '',
            'price' => (float) $row['price'],
            'category' => $row['category_name'],
            'image' => $row['image'] ?? ''
        ];
    }

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    $databaseError = "Unable to load your cart. Please try again later.";
}

// Remove items that no longer exist or are unavailable
if (empty($databaseError)) {

    $removedCount = 0;

    foreach ($_SESSION['cart'] as $itemId => $quantity) {

        $itemId = (int) $itemId;
        $quantity = (int) $quantity;

        if (!isset($menuItems[$itemId]) || $quantity < 1) {

            unset($_SESSION['cart'][$itemId]);
            $removedCount++;

        } else {

            $_SESSION['cart'][$itemId] = min(20, $quantity);
        }
    }

    if ($removedCount > 0) {
        $cartWarning = "Some items were removed because they are no longer available.";
    }
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($databaseError)) {

    $action = $_POST['action'] ?? '';
    $itemId = (int) ($_POST['item_id'] ?? 0);

    // Increase quantity
    if ($action === 'increase' && isset($menuItems[$itemId])) {

        $currentQuantity = (int) ($_SESSION['cart'][$itemId] ?? 0);

        if ($currentQuantity < 20) {
            $_SESSION['cart'][$itemId] = $currentQuantity + 1;
        }
    }

    // Decrease quantity
    elseif ($action === 'decrease' && isset($menuItems[$itemId])) {

        $currentQuantity = (int) ($_SESSION['cart'][$itemId] ?? 0);

        if ($currentQuantity > 1) {
            $_SESSION['cart'][$itemId] = $currentQuantity - 1;
        } else {
            unset($_SESSION['cart'][$itemId]);
        }
    }

    // Remove item
    elseif ($action === 'remove') {

        unset($_SESSION['cart'][$itemId]);
    }

    // Clear entire cart
    elseif ($action === 'clear') {

        $_SESSION['cart'] = [];
    }

    header('Location: cart.php');
    exit;
}

// Calculate cart items and total amount
foreach ($_SESSION['cart'] as $itemId => $quantity) {

    $itemId = (int) $itemId;
    $quantity = (int) $quantity;

    if (isset($menuItems[$itemId]) && $quantity > 0) {

        $item = $menuItems[$itemId];

        $item['item_id'] = $itemId;
        $item['quantity'] = $quantity;
        $item['subtotal'] = $item['price'] * $quantity;

        $total += $item['subtotal'];

        $cartItems[] = $item;
    }
}

// Calculate total quantity for navigation bar
$cartCount = array_sum($_SESSION['cart']);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Cart | DineEase</title>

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
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        /* GENERAL */

        body {
            background-color: #FDFBF7;
            font-family: 'DM Sans', sans-serif;
            color: #30372C;
        }


        /* CART HEADER */

        .cart-page {
            padding: 60px 0 80px;
            min-height: 65vh;
        }

        .cart-heading {
            margin-bottom: 35px;
        }

        .cart-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #30372C;
        }

        .cart-heading p {
            color: #777F70;
            margin-top: 10px;
        }


        /* CART CARD */

        .cart-item {
            background: #FFFFFF;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 18px;
            border: 1px solid #EAECE5;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .cart-item-image {
            width: 110px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
        }

        .cart-item h5 {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 6px;
            color: #30372C;
        }

        .cart-item-category {
            font-size: 0.75rem;
            color: #718267;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cart-item-description {
            color: #858B7F;
            font-size: 0.88rem;
            margin-bottom: 8px;
        }

        .cart-item-price {
            color: #4A6B3E;
            font-weight: 700;
        }


        /* QUANTITY */

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quantity-control button {
            width: 32px;
            height: 32px;
            border: 1px solid #DDE3D6;
            background: #F7F9F4;
            color: #4A6B3E;
            border-radius: 8px;
            font-weight: 700;
            transition: 0.2s;
        }

        .quantity-control button:hover {
            background: #4A6B3E;
            color: #FFFFFF;
        }

        .quantity-number {
            min-width: 20px;
            text-align: center;
            font-weight: 700;
        }


        /* REMOVE BUTTON */

        .remove-btn {
            border: none;
            background: none;
            color: #B66B5E;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 5px 0;
        }

        .remove-btn:hover {
            color: #8F3F34;
        }


        /* ORDER SUMMARY */

        .summary-card {
            background: #FFFFFF;
            border-radius: 15px;
            padding: 25px;
            border: 1px solid #EAECE5;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 100px;
        }

        .summary-card h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #737B6D;
        }

        .summary-total {
            border-top: 1px solid #E5E9DF;
            padding-top: 18px;
            margin-top: 18px;
            color: #30372C;
            font-size: 1.15rem;
            font-weight: 700;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            padding: 13px;
            background: #4A6B3E;
            color: #FFFFFF;
            border: none;
            border-radius: 9px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: 0.2s;
            margin-top: 20px;
        }

        .checkout-btn:hover {
            background: #39552F;
            color: #FFFFFF;
        }

        .continue-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #4A6B3E;
            font-weight: 600;
            text-decoration: none;
        }

        .continue-btn:hover {
            color: #E58A43;
        }


        /* EMPTY CART */

        .empty-cart {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 65px 20px;
            text-align: center;
            border: 1px solid #EAECE5;
        }

        .empty-cart i {
            font-size: 3.5rem;
            color: #A8B59D;
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .empty-cart p {
            color: #858B7F;
            margin-bottom: 25px;
        }

        .empty-cart .btn {
            padding: 11px 25px;
        }


        /* CLEAR CART */

        .clear-cart-btn {
            border: none;
            background: none;
            color: #B66B5E;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .clear-cart-btn:hover {
            color: #8F3F34;
        }


        /* RESPONSIVE */

        @media (max-width: 767px) {

            .cart-page {
                padding: 40px 0 60px;
            }

            .cart-heading h1 {
                font-size: 2rem;
            }

            .cart-item {
                padding: 15px;
            }

            .cart-item-image {
                width: 85px;
                height: 85px;
            }

            .summary-card {
                position: static;
                margin-top: 25px;
            }

        }

    </style>

</head>

<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

    <div class="container">

        <!-- LOGO -->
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


        <!-- MOBILE BUTTON -->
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


        <!-- NAVIGATION -->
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
                        href="http://localhost:8000/reservations/create"
                    >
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

                <!-- CART -->
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="cart.php">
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

                    <li class="nav-item">
                        <a
                            class="btn btn-outline-green btn-sm"
                            href="actions/logout.php"
                        >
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


<!-- CART PAGE -->

<main class="cart-page">

    <div class="container">

        <!-- PAGE HEADING -->
        <div class="cart-heading">

            <h1>My Cart</h1>

            <p>
                Review your selected items before proceeding to checkout.
            </p>

        </div>

        
        <?php if ($databaseError): ?>

            <div class="alert alert-danger">
             <?= htmlspecialchars($databaseError) ?>
            </div>

        <?php endif; ?>

        <?php if ($cartWarning): ?>

            <div class="alert alert-warning">
              <?= htmlspecialchars($cartWarning) ?>
            </div>

        <?php endif; ?>


        <?php if (empty($cartItems)): ?>

            <!-- EMPTY CART -->
            <div class="empty-cart">

                <i class="bi bi-cart3"></i>

                <h3>Your Cart is Empty</h3>

                <p>
                    You haven't added any items to your cart yet.
                    Explore our menu and find something delicious!
                </p>

                <a href="menu.php" class="btn btn-success">
                    Browse Menu
                </a>

            </div>

        <?php else: ?>

            <div class="row g-4">

                <!-- CART ITEMS -->
                <div class="col-lg-8">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5 class="fw-bold mb-0">
                            Cart Items (<?= count($cartItems) ?>)
                        </h5>

                        <form method="POST" action="cart.php">

                            <input
                                type="hidden"
                                name="action"
                                value="clear"
                            >

                            <button
                                type="submit"
                                class="clear-cart-btn"
                                onclick="return confirm('Are you sure you want to clear your cart?');"
                            >
                                <i class="bi bi-trash3"></i>
                                Clear Cart
                            </button>

                        </form>

                    </div>


                    <?php foreach ($cartItems as $item): ?>

                        <div class="cart-item">

                            <div class="row align-items-center g-3">

                                <!-- IMAGE -->
                                <div class="col-4 col-md-2">

                                    <img
                                        src="<?= htmlspecialchars($item['image']) ?>"
                                        alt="<?= htmlspecialchars($item['name']) ?>"
                                        class="cart-item-image"
                                    >

                                </div>


                                <!-- ITEM INFORMATION -->
                                <div class="col-8 col-md-4">

                                    <span class="cart-item-category">
                                        <?= htmlspecialchars($item['category']) ?>
                                    </span>

                                    <h5>
                                        <?= htmlspecialchars($item['name']) ?>
                                    </h5>

                                    <p class="cart-item-description">
                                        <?= htmlspecialchars($item['description']) ?>
                                    </p>

                                    <div class="cart-item-price">
                                        RM <?= number_format($item['price'], 2) ?>
                                    </div>

                                </div>


                                <!-- QUANTITY -->
                                <div class="col-7 col-md-3">

                                    <div class="quantity-control">

                                        <form method="POST" action="cart.php">

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="decrease"
                                            >

                                            <input
                                                type="hidden"
                                                name="item_id"
                                                value="<?= (int) $item['item_id'] ?>"
                                            >

                                            <button type="submit">
                                                −
                                            </button>

                                        </form>


                                        <span class="quantity-number">
                                            <?= (int) $item['quantity'] ?>
                                        </span>


                                        <form method="POST" action="cart.php">

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="increase"
                                            >

                                            <input
                                                type="hidden"
                                                name="item_id"
                                                value="<?= (int) $item['item_id'] ?>"
                                            >

                                            <button type="submit">
                                                +
                                            </button>

                                        </form>

                                    </div>

                                </div>


                                <!-- SUBTOTAL AND REMOVE -->
                                <div class="col-5 col-md-3 text-end">

                                    <div class="fw-bold mb-2">

                                        RM <?= number_format($item['subtotal'], 2) ?>

                                    </div>

                                    <form method="POST" action="cart.php">

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="remove"
                                        >

                                        <input
                                            type="hidden"
                                            name="item_id"
                                            value="<?= (int) $item['item_id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="remove-btn"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            Remove
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>


                    <!-- CONTINUE SHOPPING -->
                    <a href="menu.php" class="continue-btn">
                        <i class="bi bi-arrow-left"></i>
                        Continue Shopping
                    </a>

                </div>


                <!-- ORDER SUMMARY -->
                <div class="col-lg-4">

                    <div class="summary-card">

                        <h4>Order Summary</h4>


                        <div class="summary-row">

                            <span>
                                Total Items
                            </span>

                            <span>
                                <?= (int) $cartCount ?>
                            </span>

                        </div>


                        <div class="summary-row">

                            <span>
                                Subtotal
                            </span>

                            <span>
                                RM <?= number_format($total, 2) ?>
                            </span>

                        </div>


                        <div class="summary-row">

                            <span>
                                Pickup
                            </span>

                            <span>
                                Free
                            </span>

                        </div>


                        <div class="summary-row summary-total">

                            <span>
                                Total
                            </span>

                            <span>
                                RM <?= number_format($total, 2) ?>
                            </span>

                        </div>


                        <a href="checkout.php" class="checkout-btn">
                            Proceed to Checkout
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>


                        <a href="menu.php" class="continue-btn">
                            Continue Shopping
                        </a>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>

</main>


<!-- FOOTER -->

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

                <h6>Quick Links</h6>

                <a href="index.php">
                    Home
                </a>

                <a href="menu.php">
                    Menu
                </a>

                <a href="http://localhost:8000/reservations/create">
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

                <h6>Account</h6>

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


<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>