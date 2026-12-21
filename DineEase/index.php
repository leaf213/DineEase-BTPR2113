<?php
session_start();

$cartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? '';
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
                            href="http://localhost:8000/reservations/create"
                        >
                            Reservation
                        </a>
                    </li>

                    <!-- MY ORDERS -->
                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">
                            <a class="nav-link" href="pickup_orders.php">
                                My Orders
                            </a>
                        </li>

                    <?php endif; ?>

                    <!-- CART -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $isLoggedIn ? 'cart.php' : 'login.php' ?>">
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

                    <div class="hero-buttons">

                        <a href="menu.php" class="btn btn-orange">
                            Explore Our Menu →
                        </a>

                        <a
                            href="http://localhost:8000/reservations/create"
                            class="btn btn-green ms-2"
                        >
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
                    href="http://localhost:8000/reservations/create"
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

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="food-card">

                        <img
                            src="images/burger.jpg"
                            alt="Classic burger"
                        >

                        <div class="food-card-body">

                            <span class="food-category">
                                BURGER
                            </span>

                            <h5>Classic Burger</h5>

                            <p>
                                A delicious classic burger.
                            </p>

                            <div class="food-card-footer">
                                <span>RM 18.90</span>
                                <a href="menu.php">View Menu →</a>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="food-card">

                        <img
                            src="images/pizza.jpg"
                            alt="Italian pizza"
                        >

                        <div class="food-card-body">

                            <span class="food-category">
                                PIZZA
                            </span>

                            <h5>Italian Pizza</h5>

                            <p>
                                Enjoy a delicious cheesy pizza.
                            </p>

                            <div class="food-card-footer">
                                <span>RM 25.90</span>
                                <a href="menu.php">View Menu →</a>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="food-card">

                        <img
                            src="images/salad.jpg"
                            alt="Fresh salad"
                        >

                        <div class="food-card-body">

                            <span class="food-category">
                                SALAD
                            </span>

                            <h5>Fresh Garden Salad</h5>

                            <p>
                                A refreshing and healthy choice.
                            </p>

                            <div class="food-card-footer">
                                <span>RM 15.90</span>
                                <a href="menu.php">View Menu →</a>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="food-card">

                        <img
                            src="images/pasta.jpg"
                            alt="Delicious pasta"
                        >

                        <div class="food-card-body">

                            <span class="food-category">
                                PASTA
                            </span>

                            <h5>Creamy Pasta</h5>

                            <p>
                                Rich and creamy pasta goodness.
                            </p>

                            <div class="food-card-footer">
                                <span>RM 21.90</span>
                                <a href="menu.php">View Menu →</a>
                            </div>

                        </div>

                    </div>

                </div>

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

                    <a href="http://localhost:8000/reservations/create">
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

                        <a href="actions/logout.php">Logout</a>

                    <?php else: ?>

                        <a href="login.php">Login</a>
                        <a href="register.php">Register</a>

                    <?php endif; ?>

                    <a href="<?= $isLoggedIn ? 'cart.php' : 'login.php' ?>">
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