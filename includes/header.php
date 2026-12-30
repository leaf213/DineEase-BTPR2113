<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$fullName = $_SESSION['full_name'] ?? '';
$isLoggedIn = isset($_SESSION['user_id']);

$cartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

$pageTitle = $pageTitle ?? 'DineEase - Online Food Pre-Order';
$activePage = $activePage ?? '';

$cartLink = $isLoggedIn ? 'cart.php' : 'login.php';

$hostOnly = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'), PHP_URL_HOST) ?: '127.0.0.1';
$reservationHost = in_array($hostOnly, ['localhost', '127.0.0.1'], true) ? $hostOnly : 'localhost';
$reservationUrl = getenv('RESERVATION_CREATE_URL') ?: "http://{$reservationHost}:8000/reservations/create";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Bootstrap 5 -->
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
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* DINEEASE BRAND LOGO */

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
        }

        .de-brand:hover .de-brand-title {
            color: #39552F;
        }

        /* NAVBAR LAYOUT */

        .main-navbar {
            min-height: 76px;
        }

        .main-navbar .container {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .main-navbar .navbar-collapse {
            flex-grow: 1;
        }

        .main-navbar .navbar-nav {
            align-items: center;
        }

        .main-navbar .main-nav-links {
            margin-left: auto;
            margin-right: auto;
        }

        .main-navbar .nav-link {
            color: #444444;
            font-weight: 600;
            padding: 10px 14px;
            transition: 0.3s;
        }

        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: #4A6B3E;
        }

        /* CART */

        .main-navbar .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .main-navbar .cart-link i {
            font-size: 17px;
        }

        .main-navbar .cart-badge {
            font-size: 11px;
            padding: 4px 7px;
            background: #F38C2C;
            color: #FFFFFF;
            border-radius: 20px;
        }

        /* ACCOUNT BUTTONS */

        .main-navbar .login-btn {
            color: #4A6B3E;
            border: 1px solid #4A6B3E;
            background: transparent;
            border-radius: 7px;
            padding: 8px 17px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .main-navbar .login-btn:hover {
            background: #4A6B3E;
            color: #FFFFFF;
        }

        .main-navbar .signup-btn {
            color: #FFFFFF;
            background: #F38C2C;
            border: 1px solid #F38C2C;
            border-radius: 7px;
            padding: 8px 17px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .main-navbar .signup-btn:hover {
            background: #DB7418;
            border-color: #DB7418;
            color: #FFFFFF;
        }

        .main-navbar .logout-btn {
            color: #DC3545;
            border: 1px solid #DC3545;
            background: transparent;
            border-radius: 7px;
            padding: 8px 17px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .main-navbar .logout-btn:hover {
            background: #DC3545;
            color: #FFFFFF;
        }

        .main-navbar .user-greeting {
            color: #555555;
            font-weight: 600;
            white-space: nowrap;
        }

        /* MOBILE */

        @media (max-width: 991px) {
            .main-navbar .navbar-collapse {
                padding: 15px 0;
            }

            .main-navbar .navbar-nav {
                align-items: stretch;
            }

            .main-navbar .main-nav-links {
                margin: 0;
            }

            .main-navbar .nav-link {
                padding: 10px 0;
            }

            .main-navbar .account-links {
                padding-top: 12px;
                border-top: 1px solid #EEEEEE;
                margin-top: 10px;
                gap: 10px;
            }

            .main-navbar .login-btn,
            .main-navbar .signup-btn,
            .main-navbar .logout-btn {
                display: inline-block;
                text-align: center;
                margin: 5px 0;
            }

            .main-navbar .user-greeting {
                padding: 10px 0;
            }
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

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top main-navbar">

        <div class="container">

            <!-- DINEEASE LOGO -->
            <a class="de-brand" href="index.php">

                <span class="de-brand-icon">
                    <i class="bi bi-cup-hot-fill"></i>
                </span>

                <span class="de-brand-text">
                    <span class="de-brand-title">DineEase</span>

                    <span class="de-brand-sub">
                        Restaurant Ordering &amp; Reservation
                    </span>
                </span>

            </a>

            <!-- MOBILE TOGGLE -->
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

                <!-- CENTER NAVIGATION -->
                <ul class="navbar-nav main-nav-links">

                    <!-- Home -->
                    <li class="nav-item">
                        <a
                            class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>"
                            href="index.php">
                            Home
                        </a>
                    </li>

                    <!-- Menu -->
                    <li class="nav-item">
                        <a
                            class="nav-link <?= $activePage === 'menu' ? 'active' : '' ?>"
                            href="menu.php">
                            Menu
                        </a>
                    </li>

                    <!-- Reservation -->
                    <li class="nav-item">
                        <a
                            class="nav-link <?= $activePage === 'reservation' ? 'active' : '' ?>"
                            href="<?= htmlspecialchars($reservationUrl) ?>">
                            Reservation
                        </a>
                    </li>

                    <!-- My Orders -->
                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">
                            <a
                                class="nav-link <?= $activePage === 'orders' ? 'active' : '' ?>"
                                href="pickup_orders.php">
                                My Orders
                            </a>
                        </li>

                    <?php endif; ?>

                    <?php if ($isLoggedIn): ?>
                        <!-- Cart -->
                        <li class="nav-item">
                            <a class="nav-link cart-link" href="<?= $cartLink ?>">

                                <i class="bi bi-cart3"></i>
                    
                                <span>Cart</span>

                                <?php if ($cartCount > 0): ?>
                                    <span class="cart-badge">
                                        <?= (int) $cartCount ?>
                                    </span>
                                <?php endif; ?>

                            </a>
                        </li>

                    <?php endif; ?>
                
                </ul>

                <!-- RIGHT ACCOUNT LINKS -->
                <ul class="navbar-nav account-links align-items-lg-center">

                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">
                            <span class="nav-link user-greeting">
                                Hi, <?= htmlspecialchars($fullName) ?>
                            </span>
                        </li>

                        <li class="nav-item">
                            <a
                                class="logout-btn ms-lg-2"
                                href="actions/logout.php">
                                Logout
                            </a>
                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <a
                                class="login-btn"
                                href="login.php">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="signup-btn ms-lg-2"
                                href="register.php">
                                Sign Up
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>