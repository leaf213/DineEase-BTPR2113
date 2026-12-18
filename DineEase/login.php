<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['error_msg'], $_SESSION['success_msg']);

$email = $_SESSION['old_email'] ?? '';
unset($_SESSION['old_email']);

$cartCount = isset($_SESSION['cart'])
    ? array_sum($_SESSION['cart'])
    : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | DineEase</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #FDF8F2;
            min-height: 100vh;
        }

        .login-section {
            min-height: calc(100vh - 150px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
        }

        .login-logo {
            color: #4A6B3E;
            font-size: 32px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 30px;
        }

        .login-card h2 {
            color: #2C3527;
            font-weight: 700;
            font-size: 25px;
            text-align: center;
            margin-bottom: 8px;
        }

        .form-label {
            color: #2C3527;
            font-weight: 600;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #4A6B3E;
            box-shadow: 0 0 0 0.2rem rgba(74, 107, 62, 0.12);
        }

        /* Password Eye Icon */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #777;
            cursor: pointer;
            font-size: 17px;
            padding: 5px;
        }

        .toggle-password:hover {
            color: #4A6B3E;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            background: #F38C2C;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #db7418;
            color: white;
        }

        /* Register Link */
        .register-link {
            color: #4A6B3E;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: #F38C2C;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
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
                        <a class="nav-link" href="menu.php">Menu</a>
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

                    <li class="nav-item">
                        <a class="nav-link active fw-bold" href="login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-success btn-sm px-3" href="register.php">
                            Sign Up
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <section class="login-section">

        <div class="login-card">

            <div class="login-logo">
                DineEase
            </div>

            <p class="login-subtitle">
                Good food starts with a great experience.
            </p>

            <h2>Welcome Back!</h2>

            <p class="text-muted text-center mb-4">
                Please login to your account.
            </p>

            <!-- Success Message -->
            <?php if ($successMessage): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($successMessage) ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if ($errorMessage): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>
            <?php endif; ?>

            <form action="actions/login_process.php" method="POST">

                <!-- Email -->
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= htmlspecialchars($email) ?>"
                        required
                        autocomplete="email">

                </div>

                <!-- Password -->
                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password">

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Show password">

                            <!-- Default: Closed Eye -->
                            <i class="fa-solid fa-eye-slash" id="eyeIcon"></i>

                        </button>

                    </div>
                </div>

                <!-- Remember Me -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember_me"
                            id="remember_me"
                            value="1">

                        <label class="form-check-label small" for="remember_me">
                            Remember Me
                        </label>

                    </div>

                </div>

                <!-- Login Button -->
                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>

            <!-- Register Link -->
            <div class="text-center mt-4">

                <p class="text-muted mb-0">
                    Don't have an account?

                    <a href="register.php" class="register-link">
                        Register Now
                    </a>
                </p>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="text-center py-4 bg-white border-top">

        <p class="mb-1 fw-bold" style="color:#4A6B3E;">
            DineEase
        </p>

        <small class="text-muted">
            © <?= date('Y') ?> DineEase. All rights reserved.
        </small>

    </footer>

    <!-- JavaScript -->
    <script src="assets/js/login.js"></script>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
