<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$menuItems = [
    1 => [
        'name' => 'Classic Beef Burger',
        'description' => 'Juicy beef patty with fresh lettuce, tomato and special sauce.',
        'price' => 18.90,
        'category' => 'Burgers',
        'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=700'
    ],
    2 => [
        'name' => 'Crispy Chicken Burger',
        'description' => 'Crispy chicken fillet with fresh vegetables and creamy sauce.',
        'price' => 16.90,
        'category' => 'Burgers',
        'image' => 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=700'
    ],
    3 => [
        'name' => 'Italian Pepperoni Pizza',
        'description' => 'Classic pizza topped with mozzarella cheese and pepperoni.',
        'price' => 25.90,
        'category' => 'Pizza',
        'image' => 'https://images.unsplash.com/photo-1579751626657-72bc17010498?w=700'
    ],
    4 => [
        'name' => 'Margherita Pizza',
        'description' => 'Fresh tomatoes, mozzarella cheese and aromatic basil.',
        'price' => 22.90,
        'category' => 'Pizza',
        'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=700'
    ],
    5 => [
        'name' => 'Fresh Garden Salad',
        'description' => 'A refreshing mix of seasonal vegetables and house dressing.',
        'price' => 15.90,
        'category' => 'Salads',
        'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700'
    ],
    6 => [
        'name' => 'Grilled Chicken Salad',
        'description' => 'Grilled chicken breast served with fresh greens.',
        'price' => 19.90,
        'category' => 'Salads',
        'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700'
    ],
    7 => [
        'name' => 'Creamy Carbonara',
        'description' => 'Creamy pasta with parmesan cheese and a rich sauce.',
        'price' => 21.90,
        'category' => 'Pasta',
        'image' => 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=700'
    ],
    8 => [
        'name' => 'Tomato Seafood Pasta',
        'description' => 'Pasta with seafood and a delicious tomato sauce.',
        'price' => 24.90,
        'category' => 'Pasta',
        'image' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=700'
    ]
];

$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $itemId = (int) ($_POST['item_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if (isset($menuItems[$itemId]) && $quantity >= 1 && $quantity <= 20) {

        $currentQuantity = $_SESSION['cart'][$itemId] ?? 0;

        $_SESSION['cart'][$itemId] = min(20, $currentQuantity + $quantity);

        $_SESSION['success_msg'] = 'Item successfully added to your cart!';

    }

    header('Location: menu.php');
    exit;
}

$cartCount = array_sum($_SESSION['cart']);
$isLoggedIn = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? '';

$categories = ['All', 'Burgers', 'Pizza', 'Salads', 'Pasta'];

$successMessage = $_SESSION['success_msg'] ?? '';
unset($_SESSION['success_msg']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Our Menu | DineEase</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

<style>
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

.menu-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.menu-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.10);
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
}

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

.menu-section {
    padding-bottom: 75px;
}

@media (max-width: 576px) {
    .menu-heading h1 {
        font-size: 34px;
    }
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
<div class="container">

<a class="navbar-brand fw-bold" href="index.php" style="color:#4A6B3E;">
DineEase
</a>

<button class="navbar-toggler" type="button"
data-bs-toggle="collapse" data-bs-target="#mainNavbar">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="mainNavbar">

<ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link active fw-bold" href="menu.php">Menu</a>
</li>

<li class="nav-item">
<a class="nav-link" href="pickup_orders.php">My Orders</a>
</li>

<li class="nav-item">
<a class="nav-link" href="http://localhost:8000/reservations/create">
Reservation
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="cart.php">
Cart (<?= $cartCount ?>)
</a>
</li>

<?php if ($isLoggedIn): ?>

<li class="nav-item">
<span class="nav-link">Hi, <?= htmlspecialchars($fullName) ?></span>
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

<section class="menu-heading">
<div class="container">
<h1>Explore Our Menu</h1>
<p>Fresh ingredients, delicious flavours, and something for everyone.</p>
</div>
</section>

<section class="menu-section">
<div class="container">

<?php if ($successMessage): ?>
<div class="alert alert-success alert-dismissible fade show">
<?= htmlspecialchars($successMessage) ?>
<a href="cart.php" class="alert-link">View Cart</a>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="category-list">

<?php foreach ($categories as $category): ?>

<button type="button"
class="category-btn <?= $category === 'All' ? 'active' : '' ?>"
onclick="filterMenu('<?= htmlspecialchars($category) ?>', this)">

<?= htmlspecialchars($category) ?>

</button>

<?php endforeach; ?>

</div>

<div class="row g-4" id="menuContainer">

<?php foreach ($menuItems as $id => $item): ?>

<div class="col-12 col-sm-6 col-lg-3 menu-item"
data-category="<?= htmlspecialchars($item['category']) ?>">

<div class="menu-card">

<img src="<?= htmlspecialchars($item['image']) ?>"
alt="<?= htmlspecialchars($item['name']) ?>"
loading="lazy">

<div class="menu-card-body">

<span class="menu-category">
<?= htmlspecialchars($item['category']) ?>
</span>

<h5><?= htmlspecialchars($item['name']) ?></h5>

<p class="menu-description">
<?= htmlspecialchars($item['description']) ?>
</p>

<div class="d-flex justify-content-between align-items-center mb-3">

<span class="menu-price">
RM <?= number_format($item['price'], 2) ?>
</span>

</div>

<form method="POST" action="menu.php">

<input type="hidden" name="item_id" value="<?= $id ?>">

<div class="d-flex gap-2 align-items-center">

<div class="quantity-control">

<button type="button" onclick="changeQuantity(this, -1)">−</button>

<input type="number"
name="quantity"
value="1"
min="1"
max="20"
readonly>

<button type="button" onclick="changeQuantity(this, 1)">+</button>

</div>

<button type="submit"
name="add_to_cart"
class="add-cart-btn flex-grow-1">

+ Add to Cart

</button>

</div>

</form>

</div>
</div>
</div>

<?php endforeach; ?>

</div>
</div>
</section>

<footer class="text-center py-4 bg-white border-top">

<p class="mb-1 fw-bold" style="color:#4A6B3E;">DineEase</p>

<small class="text-muted">
© <?= date('Y') ?> DineEase. All rights reserved.
</small>

</footer>

<script>
function changeQuantity(button, amount) {

    const input = button.parentElement.querySelector('input');

    let quantity = parseInt(input.value);

    quantity += amount;

    if (quantity < 1) quantity = 1;
    if (quantity > 20) quantity = 20;

    input.value = quantity;
}

function filterMenu(category, button) {

    const items = document.querySelectorAll('.menu-item');
    const buttons = document.querySelectorAll('.category-btn');

    buttons.forEach(btn => btn.classList.remove('active'));

    button.classList.add('active');

    items.forEach(item => {

        if (category === 'All' || item.dataset.category === category) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }

    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>