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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            <span style="color: #4A6B3E;">Dine</span><span style="color: #F38C2C;">Ease</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>"
                       href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'menu' ? 'active' : '' ?>"
                       href="menu.php">Menu</a>
                </li>

                <?php if ($isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'orders' ? 'active' : '' ?>"
                           href="pickup_orders.php">My Orders</a>
                    </li>
                <?php endif; ?>


                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="fa-solid fa-cart-shopping"></i>
                        Cart

                        <?php if ($cartCount > 0): ?>
                            <span class="badge rounded-pill bg-warning text-dark">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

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
                        <a class="nav-link" href="login.php">Login</a>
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