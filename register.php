<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['error_msg'], $_SESSION['success_msg']);

$fullName = $_SESSION['old_full_name'] ?? '';
$email = $_SESSION['old_email'] ?? '';
$phone = $_SESSION['old_phone'] ?? '';

unset(
    $_SESSION['old_full_name'],
    $_SESSION['old_email'],
    $_SESSION['old_phone']
);

$cartCount = isset($_SESSION['cart'])
    ? array_sum($_SESSION['cart'])
    : 0;

    $hostOnly = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'), PHP_URL_HOST) ?: '127.0.0.1';
    $reservationHost = in_array($hostOnly, ['localhost', '127.0.0.1'], true) ? $hostOnly : 'localhost';
    $reservationUrl = getenv('RESERVATION_CREATE_URL') ?: "http://{$reservationHost}:8000/reservations/create";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | DineEase</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #FDF8F2;
            min-height: 100vh;
        }

        .register-section {
            min-height: calc(100vh - 150px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
        }

        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64715E;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 22px;
        }

        .auth-back:hover {
            color: #4A6B3E;
        }

        .auth-card-brand {
            color: #4A6B3E;
            font-size: 28px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 6px;
        }

        .register-logo {
            color: #4A6B3E;
            font-size: 32px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 8px;
        }

        .register-subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 30px;
        }

        .register-card h2 {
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

        .register-btn {
            width: 100%;
            background: #F38C2C;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .register-btn:hover {
            background: #db7418;
            color: white;
        }

        .login-link {
            color: #4A6B3E;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
            color: #F38C2C;
        }

        /* Navbar Logo */
        .de-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
        }

        .de-brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #4A6B3E;
            color: #FFFFFF;
            border-radius: 12px;
            font-size: 21px;
        }

        .de-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .de-brand-title {
            color: #4A6B3E;
            font-size: 22px;
            font-weight: 800;
        }

        .de-brand-sub {
            color: #888888;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.2px;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation: Logo Only -->
    <nav class="navbar navbar-light bg-white sticky-top shadow-sm">
        <div class="container">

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

        </div>
    </nav>

    <!-- Register Form -->
    <section class="register-section">

        <div class="register-card">
            <a class="auth-back" href="index.php">
                <i class="bi bi-arrow-left"></i>
                Back to Home
            </a>

            <div class="auth-card-brand">DineEase</div>
            <h2>Create Account</h2>

            <p class="text-muted text-center mb-4">
                Please fill in your details to register.
            </p>

            <?php if ($successMessage): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($successMessage) ?>
                </div>
            <?php endif; ?>

            <?php if ($errorMessage): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>
            <?php endif; ?>

            <form action="actions/register_process.php" method="POST">

                <div class="mb-3">

                    <label for="full_name" class="form-label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="full_name"
                        name="full_name"
                        placeholder="Enter your full name"
                        value="<?= htmlspecialchars($fullName) ?>"
                        maxlength="100"
                        required
                        autocomplete="name">

                </div>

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
                        maxlength="100"
                        required
                        autocomplete="email">

                </div>

                <div class="mb-3">

                    <label for="phone" class="form-label">
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        class="form-control"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        value="<?= htmlspecialchars($phone) ?>"
                        maxlength="20"
                        required
                        autocomplete="tel">

                </div>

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
                            placeholder="Create a password (min. 6 characters)"
                            minlength="6"
                            required
                            autocomplete="new-password">

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', 'eyeIcon1')"
                            aria-label="Show password">

                            <i class="fa-solid fa-eye-slash" id="eyeIcon1"></i>

                        </button>

                    </div>

                </div>

                <div class="mb-4">

                    <label for="confirm_password" class="form-label">
                        Confirm Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            class="form-control"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Confirm your password"
                            minlength="6"
                            required
                            autocomplete="new-password">

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('confirm_password', 'eyeIcon2')"
                            aria-label="Show confirm password">

                            <i class="fa-solid fa-eye-slash" id="eyeIcon2"></i>

                        </button>

                    </div>

                </div>

                <button type="submit" class="register-btn">
                    Create Account
                </button>

            </form>

            <div class="text-center mt-4">

                <p class="text-muted mb-0">
                    Already have an account?

                    <a href="login.php" class="login-link">
                        Login Now
                    </a>
                </p>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <!-- Footer -->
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

                </div>


                <!-- ACCOUNT -->
                <div class="col-md-3">

                    <h6>Account</h6>

                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>

                </div>

            </div>

            <hr>

            <div class="footer-bottom">
                © <?= date('Y') ?> DineEase. All Rights Reserved.
            </div>

        </div>

    </footer>

    <script src="assets/js/register.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>