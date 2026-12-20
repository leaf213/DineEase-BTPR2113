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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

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
            <button class="navbar-toggler border-0"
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

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>"
                           href="index.php">
                            Home
                        </a>
                    </li>

                    <!-- Menu -->
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'menu' ? 'active' : '' ?>"
                           href="menu.php">
                            Menu
                        </a>
                    </li>

                    <!-- Reservation -->
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'reservation' ? 'active' : '' ?>"
                           href="http://localhost:8000/reservations/create">
                            Reservation
                        </a>
                    </li>

                    <!-- My Orders -->
                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'orders' ? 'active' : '' ?>"
                               href="pickup_orders.php">
                                My Orders
                            </a>
                        </li>

                    <?php endif; ?>

                    <!-- Cart -->
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">

                            <i class="fa-solid fa-cart-shopping"></i>
                            Cart

                            <?php if ($cartCount > 0): ?>

                                <span class="badge rounded-pill bg-warning text-dark">
                                    <?= (int) $cartCount ?>
                                </span>

                            <?php endif; ?>

                        </a>
                    </li>

                    <!-- Login / Logout -->
                    <?php if ($isLoggedIn): ?>

                        <li class="nav-item">
                            <span class="nav-link">
                                Hi, <?= htmlspecialchars($fullName) ?>
                            </span>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-outline-danger btn-sm ms-lg-2"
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
                            <a class="btn btn-success btn-sm ms-lg-2"
                               href="register.php">
                                Sign Up
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>