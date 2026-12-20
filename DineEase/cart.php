<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$menuItems = [
    1 => [
        'name' => 'Classic Beef Burger',
        'price' => 18.90,
        'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=700'
    ],
    2 => [
        'name' => 'Crispy Chicken Burger',
        'price' => 16.90,
        'image' => 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=700'
    ],
    3 => [
        'name' => 'Italian Pepperoni Pizza',
        'price' => 25.90,
        'image' => 'https://images.unsplash.com/photo-1579751626657-72bc17010498?w=700'
    ],
    4 => [
        'name' => 'Margherita Pizza',
        'price' => 22.90,
        'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=700'
    ],
    5 => [
        'name' => 'Fresh Garden Salad',
        'price' => 15.90,
        'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700'
    ],
    6 => [
        'name' => 'Grilled Chicken Salad',
        'price' => 19.90,
        'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700'
    ],
    7 => [
        'name' => 'Creamy Carbonara',
        'price' => 21.90,
        'image' => 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=700'
    ],
    8 => [
        'name' => 'Tomato Seafood Pasta',
        'price' => 24.90,
        'image' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=700'
    ]
];

// Process quantity changes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $itemId = (int) ($_POST['item_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'increase' && isset($_SESSION['cart'][$itemId])) {

        if ($_SESSION['cart'][$itemId] < 20) {
            $_SESSION['cart'][$itemId]++;
        }

    } elseif ($action === 'decrease' && isset($_SESSION['cart'][$itemId])) {

        $_SESSION['cart'][$itemId]--;

        if ($_SESSION['cart'][$itemId] <= 0) {
            unset($_SESSION['cart'][$itemId]);
        }

    } elseif ($action === 'remove') {

        unset($_SESSION['cart'][$itemId]);

    } elseif ($action === 'clear') {

        $_SESSION['cart'] = [];

    }

    header('Location: cart.php');
    exit;
}

$cartCount = array_sum($_SESSION['cart']);

$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? '';

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Cart | DineEase</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

/* CART PAGE */

body {
    background: #FDF8F2;
}

.cart-heading {
    padding: 55px 20px 35px;
    text-align: center;
}

.cart-heading h1 {
    color: #2C3527;
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    font-weight: 700;
}

.cart-container {
    padding-bottom: 75px;
}

.cart-box,
.summary-box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 0;
    border-bottom: 1px solid #eee;
}

.cart-item img {
    width: 110px;
    height: 95px;
    object-fit: cover;
    border-radius: 10px;
}

.item-name {
    font-weight: 700;
    color: #2C3527;
    margin-bottom: 6px;
}

.item-price {
    color: #4A6B3E;
    font-weight: 600;
}

.quantity-control {
    display: flex;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.quantity-control button {
    width: 36px;
    height: 36px;
    border: none;
    background: #F1F5ED;
    color: #4A6B3E;
    font-size: 19px;
    font-weight: 700;
}

.quantity-control button:hover {
    background: #4A6B3E;
    color: white;
}

.quantity-control span {
    width: 40px;
    text-align: center;
    font-weight: 600;
}

.remove-btn {
    border: none;
    background: transparent;
    color: #dc3545;
    font-size: 14px;
}

.remove-btn:hover {
    text-decoration: underline;
}

.summary-box {
    position: sticky;
    top: 100px;
}

.summary-title {
    font-weight: 700;
    color: #2C3527;
    font-size: 20px;
    margin-bottom: 20px;
}

.total-row {
    border-top: 1px solid #eee;
    padding-top: 15px;
    margin-top: 15px;
    font-size: 19px;
    font-weight: 700;
}

.checkout-btn {
    width: 100%;
    background: #F38C2C;
    color: white;
    border: none;
    padding: 13px;
    border-radius: 8px;
    font-weight: 600;
    margin-top: 20px;
    transition: 0.3s;
}

.checkout-btn:hover {
    background: #db7418;
    color: white;
}

.continue-btn {
    display: inline-block;
    color: #4A6B3E;
    text-decoration: none;
    font-weight: 600;
    margin-top: 20px;
}

.empty-cart {
    text-align: center;
    padding: 65px 20px;
}

@media (max-width: 576px) {

    .cart-item {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .cart-item img {
        width: 85px;
        height: 85px;
    }

    .cart-heading h1 {
        font-size: 34px;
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

</style>

</head>

<body>

<!-- Navigation -->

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

<button class="navbar-toggler border-0" type="button"
data-bs-toggle="collapse"
data-bs-target="#mainNavbar"
aria-controls="mainNavbar"
aria-expanded="false"
aria-label="Toggle navigation">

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
<a class="nav-link" href="http://localhost:8000/reservations/create">
Reservation
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="pickup_orders.php">My Orders</a>
</li>

<li class="nav-item">
<a class="nav-link active fw-bold" href="cart.php">
Cart (<?= $cartCount ?>)
</a>
</li>

<?php if ($isLoggedIn): ?>

<li class="nav-item">
<span class="nav-link">
Hi, <?= htmlspecialchars($fullName) ?>
</span>
</li>

<li class="nav-item">
<a class="btn btn-outline-success btn-sm" href="actions/logout.php">
Logout
</a>
</li>

<?php else: ?>

<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>

<li class="nav-item">
<a class="btn btn-success btn-sm px-3" href="register.php">
Sign Up
</a>
</li>

<?php endif; ?>

</ul>

</div>
</div>
</nav>

<!-- Heading -->

<section class="cart-heading">

<div class="container">

<h1>My Shopping Cart</h1>

<p class="text-muted mt-2">
Review your selected dishes before checkout.
</p>

</div>

</section>

<!-- Cart Content -->

<section class="cart-container">

<div class="container">

<?php if (empty($_SESSION['cart'])): ?>

<div class="cart-box empty-cart">

<h3 class="fw-bold">Your Cart is Empty</h3>

<p class="text-muted">
You haven't added any delicious food yet.
</p>

<a href="menu.php" class="btn btn-success px-4 mt-3">
Explore Our Menu
</a>

</div>

<?php else: ?>

<div class="row g-4">

<!-- Cart Items -->

<div class="col-lg-8">

<div class="cart-box">

<div class="d-flex justify-content-between align-items-center mb-3">

<h5 class="fw-bold mb-0">Cart Items</h5>

<form method="POST"
onsubmit="return confirm('Clear all items from your cart?');">

<input type="hidden" name="action" value="clear">

<button type="submit" class="remove-btn">
Clear Cart
</button>

</form>

</div>

<?php foreach ($_SESSION['cart'] as $itemId => $quantity): ?>

<?php

if (!isset($menuItems[$itemId])) {
    continue;
}

$item = $menuItems[$itemId];

$subtotal = $item['price'] * $quantity;

$total += $subtotal;

?>

<div class="cart-item">

<img src="<?= htmlspecialchars($item['image']) ?>"
alt="<?= htmlspecialchars($item['name']) ?>">

<div class="flex-grow-1">

<h6 class="item-name">
<?= htmlspecialchars($item['name']) ?>
</h6>

<p class="item-price mb-2">
RM <?= number_format($item['price'], 2) ?>
</p>

<div class="d-flex align-items-center gap-3 flex-wrap">

<form method="POST" class="quantity-control">

<input type="hidden" name="item_id"
value="<?= (int)$itemId ?>">

<input type="hidden" name="action"
value="decrease">

<button type="submit" aria-label="Decrease quantity">
−
</button>

</form>

<span class="fw-semibold">
<?= (int)$quantity ?>
</span>

<form method="POST" class="quantity-control">

<input type="hidden" name="item_id"
value="<?= (int)$itemId ?>">

<input type="hidden" name="action"
value="increase">

<button type="submit" aria-label="Increase quantity">
+
</button>

</form>

<form method="POST">

<input type="hidden" name="item_id"
value="<?= (int)$itemId ?>">

<input type="hidden" name="action"
value="remove">

<button type="submit" class="remove-btn">
Remove
</button>

</form>

</div>

</div>

<div class="text-end">

<strong>
RM <?= number_format($subtotal, 2) ?>
</strong>

</div>

</div>

<?php endforeach; ?>

<a href="menu.php" class="continue-btn">
← Continue Shopping
</a>

</div>

</div>

<!-- Order Summary -->

<div class="col-lg-4">

<div class="summary-box">

<h5 class="summary-title">
Order Summary
</h5>

<div class="d-flex justify-content-between mb-3">

<span class="text-muted">Items</span>

<span><?= $cartCount ?></span>

</div>

<div class="d-flex justify-content-between mb-3">

<span class="text-muted">Subtotal</span>

<span>RM <?= number_format($total, 2) ?></span>

</div>

<div class="d-flex justify-content-between mb-3">

<span class="text-muted">Collection Fee</span>

<span>RM 0.00</span>

</div>

<div class="d-flex justify-content-between total-row">

<span>Total</span>

<span style="color:#4A6B3E;">
RM <?= number_format($total, 2) ?>
</span>

</div>

<a href="checkout.php"
class="checkout-btn d-block text-center text-decoration-none">

Proceed to Checkout →

</a>

<p class="text-muted text-center small mt-3 mb-0">
Convenient pickup, freshly prepared.
</p>

</div>

</div>

</div>

<?php endif; ?>

</div>

</section>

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