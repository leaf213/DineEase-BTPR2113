<?php
session_start();

require_once __DIR__ . '/config/db.php';

$cartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? '';
$isAdmin = $isLoggedIn && strtolower($_SESSION['role'] ?? '') === 'admin';

$successMessage = $_SESSION['success_msg'] ?? '';
$errorMessage = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);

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

$popularItems = [];
try {
    $stmt = $pdo->query(
        'SELECT item_id, name, category, description, price, image_path
         FROM menu_items
         WHERE is_available = 1
         ORDER BY item_id ASC'
    );
    $allItems = $stmt->fetchAll();
    $seenCategories = [];
    $overflow = [];

    foreach ($allItems as $row) {
        $cat = $row['category'];
        if (!isset($seenCategories[$cat]) && count($popularItems) < 4) {
            $seenCategories[$cat] = true;
            $popularItems[] = $row;
        } else {
            $overflow[] = $row;
        }
    }

    foreach ($overflow as $row) {
        if (count($popularItems) >= 4) {
            break;
        }
        $popularItems[] = $row;
    }
} catch (PDOException $e) {
    error_log('Popular menu load error (index.php): ' . $e->getMessage());
    $popularItems = [];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase | Fresh Food, Easy Ordering</title>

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

    <!-- DINEEASE BRAND LOGO -->
    <style>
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

        @media (max-width: 576px) {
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

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

        <div class="container">

            <!-- DINEEASE LOGO -->
            <a class="de-brand" href="index.php">

                <span class="de-brand-icon">
                    <i class="bi bi-cup-hot-fill"></i>
                </span>

                <div class="de-brand-text">
                    <div class="de-brand-title">DineEase</div>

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
                                <a class="nav-link active fw-bold" href="index.php">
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


    <?php if ($successMessage || $errorMessage): ?>
        <div class="container mt-3">
            <?php if ($successMessage): ?>
                <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                    <?= htmlspecialchars($successMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                    <?= htmlspecialchars($errorMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>


    <!-- HERO SECTION -->
    <section class="hero-section">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6 hero-content">

                    <span class="hero-label">
                        FRESH FOOD · EASY ORDERING
                    </span>

                    <h1>
                        Good Food.<br>
                        Great Moments.<br>
                        <span>Made Easy.</span>
                    </h1>

                    <p>
                        Discover delicious meals, order your favourites
                        online and enjoy a hassle-free pickup experience
                        with DineEase.
                    </p>

                    <div class="hero-buttons d-flex flex-column flex-sm-row gap-2">
                        
                        <a href="menu.php" class="btn btn-orange">
                            Explore Our Menu →
                        </a>

                        <a href="<?= htmlspecialchars($reservationUrl) ?>" class="btn btn-green">
                            Reserve a Table →
                        </a>
                        
                    </div>

                    <div class="hero-features">

                        <div>
                            <strong>Fresh</strong>
                            <small>Quality Ingredients</small>
                        </div>

                        <div>
                            <strong>Easy</strong>
                            <small>Online Ordering</small>
                        </div>

                        <div>
                            <strong>Quick</strong>
                            <small>Convenient Pickup</small>
                        </div>

                    </div>

                </div>


                <div class="col-lg-6 hero-image-wrapper">

                    <div class="hero-image">

                        <img
                            src="images/hero-food.jpg"
                            alt="Fresh healthy food"
                        >

                    </div>

                    <div class="floating-card">

                        <span>⭐</span>

                        <div>
                            <strong>Made With Care</strong>
                            <small>Freshness in every bite</small>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- WHY CHOOSE US -->
    <section class="features-section">

        <div class="container">

            <div class="section-heading text-center">

                <span class="section-label">
                    WHY DINEEASE
                </span>

                <h2>Enjoy a Better Food Experience</h2>

                <p>
                    Everything you need for a simple and enjoyable
                    food ordering experience.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-4">

                    <div class="feature-card">

                        <div class="feature-icon">🍽️</div>

                        <h4>Delicious Food</h4>

                        <p>
                            Explore a variety of freshly prepared
                            meals made for every craving.
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="feature-card">

                        <div class="feature-icon">
                            <i class="bi bi-cart3"></i>
                        </div>

                        <h4>Easy Pre-Order</h4>

                        <p>
                            Browse our menu and place your food
                            orders conveniently online.
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="feature-card">

                        <div class="feature-icon">⏰</div>

                        <h4>Convenient Pickup</h4>

                        <p>
                            Select your preferred pickup time
                            and collect your order with ease.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- RESERVATION SECTION -->
    <section class="py-5">

        <div class="container">

            <div
                class="p-4 p-md-5 rounded-4 text-center"
                style="background-color: #FDF8F2;"
            >

                <span class="section-label">
                    DINE WITH US
                </span>

                <h2 class="mt-2">
                    Planning to Dine In?
                </h2>

                <p class="mb-4">
                    Reserve your table in advance and enjoy a comfortable
                    dining experience with DineEase.
                </p>

                <a
                    href="<?= htmlspecialchars($reservationUrl) ?>"
                    class="btn btn-green"
                >
                    Reserve a Table →
                </a>

            </div>

        </div>

    </section>


    <!-- POPULAR DISHES -->
    <section class="popular-section">

        <div class="container">

            <div class="section-heading text-center">

                <span class="section-label">
                    OUR FAVOURITES
                </span>

                <h2>Popular Dishes</h2>

                <p>
                    Discover some of the favourites from our menu.
                </p>

            </div>


            <div class="row g-4">

                <?php foreach ($popularItems as $dish): ?>
                    <div class="col-12 col-sm-6 col-lg-3">

                        <div class="food-card">

                            <img
                                src="<?= htmlspecialchars($dish['image_path'] ?: 'images/burger.jpg') ?>"
                                alt="<?= htmlspecialchars($dish['name']) ?>"
                            >

                            <div class="food-card-body">

                                <span class="food-category">
                                    <?= htmlspecialchars(strtoupper($dish['category'])) ?>
                                </span>

                                <h5><?= htmlspecialchars($dish['name']) ?></h5>

                                <p>
                                    <?= htmlspecialchars($dish['description'] ?? '') ?>
                                </p>

                                <div class="food-card-footer">
                                    <span>RM <?= number_format((float) $dish['price'], 2) ?></span>
                                    <a href="menu.php">View Menu →</a>
                                </div>

                            </div>

                        </div>

                    </div>
                <?php endforeach; ?>

            </div>


            <div class="text-center mt-5">

                <a href="menu.php" class="btn btn-green">
                    View Full Menu →
                </a>

            </div>

        </div>

    </section>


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

                    <a href="index.php">Home</a>
                    <a href="menu.php">Menu</a>

                    <a href="<?= htmlspecialchars($reservationUrl) ?>">
                        Reservation
                    </a>

                    <?php if ($isLoggedIn): ?>
                        <a href="pickup_orders.php">My Orders</a>
                    <?php endif; ?>

                </div>


                <!-- ACCOUNT -->
                <div class="col-md-3">

                    <h6>Account</h6>

                    <?php if ($isLoggedIn): ?>

                        <?php if (!$isAdmin): ?>
                            <a href="cart.php">Shopping Cart</a>
                        <?php endif; ?>
                        <a href="actions/logout.php">Logout</a>

                    <?php else: ?>

                        <a href="login.php">Login</a>
                        <a href="register.php">Register</a>

                    <?php endif; ?>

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