<?php
session_start();

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


require_once __DIR__ . '/config/db.php';

/*
|--------------------------------------------------------------------------
| MENU ITEMS (loaded dynamically from MySQL menu_items)
|--------------------------------------------------------------------------
*/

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
            'description' => $row['description'] ?? '',
            'price' => (float) $row['price'],
            'category' => $row['category'],
            'image' => $row['image_path'] ?: 'images/burger.jpg',
        ];
    }
} catch (PDOException $e) {
    error_log('Menu load error (menu.php): ' . $e->getMessage());
    $menuItems = [];
}


/*
|--------------------------------------------------------------------------
| ADD TO CART
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    $itemId = (int) ($_POST['item_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if (isset($menuItems[$itemId]) && $quantity >= 1 && $quantity <= 20) {

        $currentQuantity = (int) ($_SESSION['cart'][$itemId] ?? 0);

        $_SESSION['cart'][$itemId] = min(20, $currentQuantity + $quantity);

        $_SESSION['success_msg'] = 'Item successfully added to your cart!';
    }

    header('Location: menu.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| SESSION DATA
|--------------------------------------------------------------------------
*/

$cartCount = array_sum($_SESSION['cart']);

$isLoggedIn = isset($_SESSION['user_id']);

$fullName = $_SESSION['full_name'] ?? '';

$isAdmin = $isLoggedIn && strtolower($_SESSION['role'] ?? '') === 'admin';

$categories = empty($menuItems)
    ? ['All']
    : array_merge(['All'], array_values(array_unique(array_column($menuItems, 'category'))));

$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['success_msg']);

$hostOnly = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'), PHP_URL_HOST) ?: '127.0.0.1';
$reservationHost = in_array($hostOnly, ['localhost', '127.0.0.1'], true) ? $hostOnly : 'localhost';
$reservationBaseUrl = getenv('RESERVATION_CREATE_URL') ?: "http://{$reservationHost}:8000/reservations/create";
if ($isLoggedIn && !$isAdmin) {
    $reservationUrl = $reservationBaseUrl . '?' . http_build_query([
        'logged_in' => 1,
        'name' => $fullName,
        'cart' => (int) $cartCount,
    ]);
} else {
    $reservationUrl = $reservationBaseUrl . '?logged_in=0';
}
$reservationAdminUrl = "http://{$reservationHost}:8000/reservations";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Menu | DineEase</title>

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

        /* MENU PAGE */

        body {
            background: #FDF8F2;
        }

        .menu-heading {
            padding: 65px 20px 35px;
            text-align: center;
        }

        .menu-heading h1 {
            color: #2C3527;
            font-family: 'Playfair Display', serif;
            font-size: 45px;
            font-weight: 700;
        }

        .menu-heading p {
            color: #777;
            margin-top: 12px;
        }


        /* SEARCH BAR */

        .menu-search {
            max-width: 550px;
            margin: 0 auto 30px;
            position: relative;
        }

        .menu-search input {
            width: 100%;
            height: 50px;
            padding: 10px 50px 10px 18px;
            border: 1px solid #E1E5DC;
            border-radius: 10px;
            background: #FFFFFF;
            outline: none;
            font-family: 'DM Sans', sans-serif;
        }

        .menu-search input:focus {
            border-color: #4A6B3E;
            box-shadow: 0 0 0 3px rgba(74, 107, 62, 0.1);
        }

        .menu-search i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #4A6B3E;
            font-size: 18px;
        }


        /* CATEGORY FILTER */

        .category-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
        }

        .category-btn {
            border: 1px solid #4A6B3E;
            color: #4A6B3E;
            background: white;
            padding: 9px 23px;
            border-radius: 30px;
            transition: 0.3s;
        }

        .category-btn:hover,
        .category-btn.active {
            background: #4A6B3E;
            color: white;
        }


        /* MENU CARDS */

        .menu-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.10);
        }

        .menu-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .menu-card-body {
            padding: 20px;
        }

        .menu-card h5 {
            color: #2C3527;
            font-weight: 700;
        }

        .menu-description {
            color: #777;
            font-size: 14px;
            min-height: 43px;
        }

        .menu-price {
            color: #4A6B3E;
            font-size: 19px;
            font-weight: 700;
        }

        .menu-category {
            display: inline-block;
            background: #F1F5ED;
            color: #4A6B3E;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 12px;
        }


        /* QUANTITY CONTROL */

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            height: 40px;
        }

        .quantity-control button {
            width: 35px;
            height: 40px;
            border: none;
            background: #F1F5ED;
            color: #4A6B3E;
            font-size: 19px;
            font-weight: 700;
            user-select: none;
            -webkit-user-select: none;
        }

        .quantity-control button:hover {
            background: #4A6B3E;
            color: white;
        }

        .quantity-control input {
            width: 38px;
            height: 40px;
            border: none;
            text-align: center;
            outline: none;
            background: white;
            user-select: none;
            -webkit-user-select: none;
            pointer-events: none;
            cursor: default;
            -moz-appearance: textfield;
        }

        .quantity-control input::-webkit-outer-spin-button,
        .quantity-control input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }


        /* ADD TO CART BUTTON */

        .add-cart-btn {
            background: #F38C2C;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 7px;
            font-weight: 600;
            transition: 0.3s;
        }

        .add-cart-btn:hover {
            background: #db7418;
        }


        /* MENU SECTION */

        .menu-section {
            padding-bottom: 75px;
        }

        .no-results {
            display: none;
            text-align: center;
            padding: 45px 20px;
            color: #777;
        }

        .no-results i {
            font-size: 40px;
            color: #A8B59D;
            margin-bottom: 12px;
        }


        /* RESPONSIVE */

        @media (max-width: 576px) {

            .menu-heading h1 {
                font-size: 34px;
            }

            .menu-search {
                margin-left: 10px;
                margin-right: 10px;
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

                <?php if ($isAdmin): ?>

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active fw-bold' : '' ?>" href="index.php">
                            Home
                        </a>
                    </li>

                    <!-- MENU -->
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'menu.php' ? 'active fw-bold' : '' ?>" href="menu.php">
                            Menu
                        </a>
                    </li>

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active fw-bold' : '' ?>" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <!-- ALL ORDERS -->
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'pickup_orders.php' ? 'active fw-bold' : '' ?>" href="pickup_orders.php">
                            All Orders
                        </a>
                    </li>

                    <!-- RESERVATIONS (直达 Laravel 管理后台) -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="<?= htmlspecialchars($reservationAdminUrl) ?>"
                        >
                            Reservations
                        </a>
                    </li>

                <?php else: ?>

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Home
                        </a>
                    </li>

                    <!-- MENU -->
                    <li class="nav-item">
                        <a class="nav-link active fw-bold" href="menu.php">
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

                    <!-- MY ORDERS & CART -->
                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">
                            <a class="nav-link" href="pickup_orders.php">
                                My Orders
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="bi bi-cart3"></i>
                                Cart (<?= (int) $cartCount ?>)
                            </a>
                        </li>

                    <?php endif; ?>

                <?php endif; ?>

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


<!-- ========================================
     MENU HEADING
========================================= -->

<section class="menu-heading">

    <div class="container">

        <h1>
            Explore Our Menu
        </h1>

        <p>
            Fresh ingredients, delicious flavours, and something for everyone.
        </p>

    </div>

</section>


<!-- ========================================
     MENU SECTION
========================================= -->

<section class="menu-section">

    <div class="container">


        <!-- SUCCESS MESSAGE -->
        <?php if ($successMessage): ?>

            <div class="alert alert-success alert-dismissible fade show">

                <?= htmlspecialchars($successMessage) ?>

                <a href="<?= $isLoggedIn ? 'cart.php' : 'login.php' ?>" class="alert-link">
                    View Cart
                </a>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>

            </div>

        <?php endif; ?>

        <?php if (!$isAdmin): ?>
            <div class="alert border-0 rounded-4 shadow-sm mb-4 p-3 p-md-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                 style="background: #EEF3EB; border-left: 5px solid #4A6B3E !important; color: #2C3527;">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-bag-check-fill fs-3 flex-shrink-0" style="color: #4A6B3E;"></i>
                    <div>
                        <div class="fw-bold mb-1">
                            Self-Pickup Orders Only
                            <?php if (!$isLoggedIn): ?>
                                <span class="badge rounded-pill ms-1" style="background: #F38C2C;">Login Required</span>
                            <?php endif; ?>
                        </div>
                        <div class="small" style="color: #4F5D4A;">
                            All online menu orders are for <strong>Self-Pickup</strong> only (login required to place an order).
                            Planning to <strong>Dine-In</strong>? Please book a table via Reservation instead.
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    <?php if (!$isLoggedIn): ?>
                        <a href="login.php" class="btn btn-sm fw-semibold px-3 rounded-pill" style="background: #4A6B3E; color: #fff;">
                            Login
                        </a>
                    <?php endif; ?>
                    <a href="<?= htmlspecialchars($reservationUrl) ?>" class="btn btn-sm fw-semibold px-3 rounded-pill" style="background: #F38C2C; color: #fff;">
                        <i class="bi bi-calendar-check me-1"></i>Dine-In Reservation
                    </a>
                </div>
            </div>
        <?php endif; ?>


        <!-- SEARCH BAR -->
        <div class="menu-search">

            <input
                type="text"
                id="menuSearch"
                placeholder="Search for your favourite food..."
                oninput="searchMenu()"
            >

            <i class="bi bi-search"></i>

        </div>


        <!-- CATEGORY FILTER -->
        <div class="category-list">

            <?php foreach ($categories as $category): ?>

                <button
                    type="button"
                    class="category-btn <?= $category === 'All' ? 'active' : '' ?>"
                    onclick="filterMenu('<?= htmlspecialchars($category) ?>', this)"
                >
                    <?= htmlspecialchars($category) ?>
                </button>

            <?php endforeach; ?>

        </div>


        <!-- MENU ITEMS -->
        <div class="row g-4" id="menuContainer">

            <?php foreach ($menuItems as $id => $item): ?>

                <div
                    class="col-12 col-sm-6 col-lg-3 menu-item"
                    data-category="<?= htmlspecialchars($item['category']) ?>"
                    data-name="<?= htmlspecialchars(strtolower($item['name'])) ?>"
                >

                    <div class="menu-card">

                        <!-- FOOD IMAGE -->
                        <img
                            src="<?= htmlspecialchars($item['image']) ?>"
                            alt="<?= htmlspecialchars($item['name']) ?>"
                            loading="lazy"
                        >


                        <!-- FOOD DETAILS -->
                        <div class="menu-card-body">

                            <span class="menu-category">
                                <?= htmlspecialchars($item['category']) ?>
                            </span>

                            <h5>
                                <?= htmlspecialchars($item['name']) ?>
                            </h5>

                            <p class="menu-description">
                                <?= htmlspecialchars($item['description']) ?>
                            </p>


                            <!-- PRICE -->
                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <span class="menu-price">
                                    RM <?= number_format($item['price'], 2) ?>
                                </span>

                            </div>

                            <?php if ($isLoggedIn && !$isAdmin): ?>
                                <!-- ADD TO CART FORM  -->
                                <form method="POST" action="menu.php">

                                    <input
                                        type="hidden"
                                        name="item_id"
                                        value="<?= $id ?>"
                                    >

                                    <div class="d-flex gap-2 align-items-center">

                                        <!-- QUANTITY -->
                                        <div class="quantity-control">

                                            <button
                                                type="button"
                                                onclick="changeQuantity(this, -1)"
                                            >
                                                −
                                            </button>

                                            <input
                                                type="number"
                                                name="quantity"
                                                value="1"
                                                min="1"
                                                max="20"
                                                readonly
                                            >

                                            <button
                                                type="button"
                                                onclick="changeQuantity(this, 1)"
                                            >
                                                +
                                            </button>

                                        </div>


                                        <!-- ADD TO CART -->
                                        <button
                                            type="submit"
                                            name="add_to_cart"
                                            class="add-cart-btn flex-grow-1"
                                        >
                                            + Add to Cart
                                        </button>

                                    </div>

                                </form>

                            <?php elseif (!$isLoggedIn): ?>
                                <!-- Login to Order -->
                                <a
                                    href="login.php"
                                    class="add-cart-btn d-block text-center text-decoration-none w-100"
                                >
                                    <i class="bi bi-lock-fill me-1"></i> Login to Order
                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <!-- NO SEARCH RESULTS -->
        <div class="no-results" id="noResults">

            <i class="bi bi-search d-block"></i>

            <h5>No matching food found</h5>

            <p>
                Try searching with another food name.
            </p>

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

                    <?php if (!$isAdmin): ?>
                        <a href="cart.php">
                            Shopping Cart
                        </a>
                    <?php endif; ?>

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

            </div>

        </div>


        <hr>


        <!-- COPYRIGHT -->
        <div class="footer-bottom">

            © <?= date('Y') ?> DineEase. All Rights Reserved.

        </div>

    </div>

</footer>


<!-- ========================================
     JAVASCRIPT
========================================= -->

<script>

/*
|--------------------------------------------------------------------------
| CHANGE QUANTITY
|--------------------------------------------------------------------------
*/

function changeQuantity(button, amount) {

    const input = button.parentElement.querySelector('input');

    let quantity = parseInt(input.value);

    quantity += amount;

    if (quantity < 1) {
        quantity = 1;
    }

    if (quantity > 20) {
        quantity = 20;
    }

    input.value = quantity;
}


/*
|--------------------------------------------------------------------------
| CATEGORY FILTER
|--------------------------------------------------------------------------
*/

let selectedCategory = 'All';

function filterMenu(category, button) {

    selectedCategory = category;

    const buttons = document.querySelectorAll('.category-btn');

    buttons.forEach(btn => {
        btn.classList.remove('active');
    });

    button.classList.add('active');

    updateMenuDisplay();
}


/*
|--------------------------------------------------------------------------
| SEARCH MENU
|--------------------------------------------------------------------------
*/

function searchMenu() {

    updateMenuDisplay();
}


/*
|--------------------------------------------------------------------------
| UPDATE MENU DISPLAY
|--------------------------------------------------------------------------
*/

function updateMenuDisplay() {

    const searchInput = document.getElementById('menuSearch');

    const searchValue = searchInput.value.toLowerCase().trim();

    const items = document.querySelectorAll('.menu-item');

    let visibleCount = 0;

    items.forEach(item => {

        const category = item.dataset.category;

        const name = item.dataset.name;

        const matchesCategory =
            selectedCategory === 'All' ||
            category === selectedCategory;

        const matchesSearch =
            name.includes(searchValue);

        if (matchesCategory && matchesSearch) {

            item.style.display = '';

            visibleCount++;

        } else {

            item.style.display = 'none';

        }

    });

    document.getElementById('noResults').style.display =
        visibleCount === 0 ? 'block' : 'none';
}

</script>


<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>