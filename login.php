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

$rememberedEmail = $_COOKIE['dineease_remember_email'] ?? '';
if ($email === '' && $rememberedEmail !== '') {
    $email = $rememberedEmail;
}
$rememberChecked = ($rememberedEmail !== '');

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

    <title>Login | DineEase</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        /* ========================================
           PAGE BACKGROUND
        ======================================== */

        body {
            background: #FDF8F2;
            min-height: 100vh;
        }


        /* ========================================
           LOGIN SECTION
        ======================================== */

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
            background: #FFFFFF;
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


        /* ========================================
           LOGIN CARD LOGO
        ======================================== */

        .login-logo {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }


        /* ========================================
           LOGIN HEADING
        ======================================== */

        .login-card h2 {
            color: #2C3527;
            font-weight: 700;
            font-size: 25px;
            text-align: center;
            margin-bottom: 8px;
        }


        /* ========================================
           FORM STYLES
        ======================================== */

        .form-label {
            color: #2C3527;
            font-weight: 600;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #4A6B3E;
            box-shadow: 0 0 0 0.2rem rgba(74, 107, 62, 0.12);
        }


        /* ========================================
           PASSWORD TOGGLE
        ======================================== */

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
            color: #777777;
            cursor: pointer;
            font-size: 17px;
            padding: 5px;
        }

        .toggle-password:hover {
            color: #4A6B3E;
        }


        /* ========================================
           LOGIN BUTTON
        ======================================== */

        .login-btn {
            width: 100%;
            background: #F38C2C;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            padding: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #DB7418;
            color: #FFFFFF;
        }


        /* ========================================
           REGISTER LINK
        ======================================== */

        .register-link {
            color: #4A6B3E;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: #F38C2C;
        }


        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */

        @media (max-width: 576px) {

            .login-card {
                padding: 28px 22px;
            }

        }

    </style>

</head>

<body>

    <!-- ========================================
         NAVBAR - LOGO ONLY
    ======================================== -->

    <nav class="navbar navbar-light bg-white sticky-top shadow-sm">

        <div class="container">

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

        </div>

    </nav>


    <!-- ========================================
         LOGIN FORM
    ======================================== -->

    <section class="login-section">

        <div class="login-card">
            <a class="auth-back" href="index.php">
                <i class="bi bi-arrow-left"></i>
                Back to Home
            </a>

            <div class="auth-card-brand">DineEase</div>
            <h2>Welcome Back</h2>

            <p class="text-muted text-center mb-4">
                Please login to your account.
            </p>


            <!-- SUCCESS MESSAGE -->

            <?php if ($successMessage): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($successMessage) ?>
                </div>

            <?php endif; ?>


            <!-- ERROR MESSAGE -->

            <?php if ($errorMessage): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($errorMessage) ?>
                </div>

            <?php endif; ?>


            <!-- LOGIN FORM -->

            <form action="actions/login_process.php" method="POST">

                <!-- EMAIL -->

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


                <!-- PASSWORD -->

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

                            <i
                                class="fa-solid fa-eye-slash"
                                id="eyeIcon">
                            </i>

                        </button>

                    </div>

                </div>


                <!-- REMEMBER ME -->

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember_me"
                            id="remember_me"
                            value="1"
                            <?= $rememberChecked ? 'checked' : '' ?>>

                        <label
                            class="form-check-label small"
                            for="remember_me">

                            Remember Me

                        </label>

                    </div>

                </div>


                <!-- LOGIN BUTTON -->

                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>


            <!-- REGISTER LINK -->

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


    <!-- ========================================
         FOOTER
    ======================================== -->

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


    <!-- JAVASCRIPT -->

    <script src="assets/js/login.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
