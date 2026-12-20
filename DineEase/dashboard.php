<?php
session_start();

// Require login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_msg'] = 'Please login to access the dashboard.';
    header('Location: login.php');
    exit;
}

// Check admin role
$userRole = strtolower($_SESSION['role'] ?? '');

if ($userRole !== 'admin') {
    header('Location: index.php');
    exit;
}

$fullName = $_SESSION['full_name'] ?? 'Admin';

$errorMessage = $_SESSION['error_msg'] ?? '';
$successMessage = $_SESSION['success_msg'] ?? '';

unset($_SESSION['error_msg'], $_SESSION['success_msg']);

// Database statistics will be connected later.
$totalOrders = '—';
$pendingOrders = '—';
$totalCustomers = '—';
$totalMenuItems = '—';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | DineEase</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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

        /* DASHBOARD PAGE */

        body {
            background: #FDF8F2;
            min-height: 100vh;
        }

        .dashboard-heading {
            padding: 45px 0 30px;
        }

        .dashboard-heading h1 {
            color: #2C3527;
            font-weight: 800;
            font-size: 32px;
        }

        .dashboard-heading p {
            color: #777;
            margin-bottom: 0;
        }

        .dashboard-section {
            padding-bottom: 65px;
        }

        .welcome-card {
            background: #4A6B3E;
            color: white;
            padding: 28px 32px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome-card h3 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-card p {
            margin-bottom: 0;
            opacity: 0.9;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            height: 100%;
        }

        .dashboard-card .card-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #edf3e9;
            color: #4A6B3E;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .dashboard-card h3 {
            color: #2C3527;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .dashboard-card p {
            color: #777;
            margin-bottom: 0;
            font-size: 14px;
        }

        .section-title {
            color: #2C3527;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .quick-link-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: white;
            padding: 22px;
            border-radius: 12px;
            text-decoration: none;
            color: #2C3527;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            transition: 0.3s;
            height: 100%;
        }

        .quick-link-card:hover {
            transform: translateY(-4px);
            color: #4A6B3E;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .quick-link-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fff2e6;
            color: #F38C2C;
            font-size: 19px;
            flex-shrink: 0;
        }

        .quick-link-card h6 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .quick-link-card small {
            color: #888;
        }

        .integration-notice {
            background: white;
            border: 1px solid #eee;
            border-left: 4px solid #F38C2C;
            padding: 18px 20px;
            border-radius: 8px;
            color: #666;
            font-size: 14px;
            margin-top: 30px;
        }

        /* RESPONSIVE */

        @media (max-width: 576px) {
            .dashboard-heading h1 {
                font-size: 27px;
            }

            .welcome-card {
                padding: 23px;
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

    <!-- ADMIN NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

        <div class="container">

            <!-- DINEEASE LOGO -->
            <a class="de-brand" href="dashboard.php">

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

            <button class="navbar-toggler border-0"
                    type="button"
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
                        <a class="nav-link active fw-bold"
                           href="dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link">
                            Hi, <?= htmlspecialchars($fullName) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="actions/logout.php">
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- DASHBOARD HEADING -->
    <section class="dashboard-heading">

        <div class="container">

            <h1>Admin Dashboard</h1>

            <p>
                Welcome back! Here is your DineEase overview.
            </p>

        </div>

    </section>

    <!-- DASHBOARD CONTENT -->
    <section class="dashboard-section">

        <div class="container">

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

            <!-- Welcome Card -->
            <div class="welcome-card">

                <h3>
                    Welcome, <?= htmlspecialchars($fullName) ?>!
                </h3>

                <p>
                    Manage your DineEase food ordering system from here.
                </p>

            </div>

            <!-- Summary Cards -->
            <div class="row g-4 mb-5">

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <h3><?= htmlspecialchars($totalOrders) ?></h3>

                        <p>Total Orders</p>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <h3><?= htmlspecialchars($pendingOrders) ?></h3>

                        <p>Pending Orders</p>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <h3><?= htmlspecialchars($totalCustomers) ?></h3>

                        <p>Total Customers</p>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="dashboard-card">

                        <div class="card-icon">
                            <i class="fa-solid fa-utensils"></i>
                        </div>

                        <h3><?= htmlspecialchars($totalMenuItems) ?></h3>

                        <p>Total Menu Items</p>

                    </div>

                </div>

            </div>

            <!-- Quick Links -->
            <h5 class="section-title">Quick Access</h5>

            <div class="row g-4">

                <div class="col-12 col-md-6">

                    <a href="pickup_orders.php" class="quick-link-card">

                        <div class="quick-link-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <div>
                            <h6>View Orders</h6>
                            <small>View pickup order history</small>
                        </div>

                    </a>

                </div>

                <div class="col-12 col-md-6">

                    <a href="menu.php" class="quick-link-card">

                        <div class="quick-link-icon">
                            <i class="fa-solid fa-utensils"></i>
                        </div>

                        <div>
                            <h6>View Menu</h6>
                            <small>Browse available food items</small>
                        </div>

                    </a>

                </div>

            </div>

            <!-- Integration Notice -->
            <div class="integration-notice">

                <i class="fa-solid fa-circle-info me-2"
                   style="color:#F38C2C;"></i>

                Dashboard statistics will be displayed after database integration.

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center py-4 bg-white border-top">

        <p class="mb-1 fw-bold" style="color:#4A6B3E;">
            DineEase
        </p>

        <small class="text-muted">
            © <?= date('Y') ?> DineEase. All rights reserved.
        </small>

    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>