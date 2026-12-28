<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Table Reservations'); ?> — DineEase</title>

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --de-olive: #4A6B3E;
            --de-olive-dark: #39552F;
            --de-olive-soft: #EEF3EB;
            --de-orange: #F38C2C;
            --de-orange-dark: #DC781B;
            --de-orange-soft: #FEF2E6;
            --de-cream: #FDF8F2;
            --de-white: #FFFFFF;
            --de-text: #2C3527;
            --de-muted: #64715E;
            --de-border: #E8E2D9;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--de-cream);
            color: var(--de-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .de-navbar {
            background-color: var(--de-white);
            border-bottom: 1px solid var(--de-border);
            padding: 0.75rem 0;
        }

        .de-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
        }

        .de-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background-color: var(--de-olive);
            color: var(--de-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .de-brand-title {
            font-weight: 800;
            font-size: 1.25rem;
            line-height: 1.1;
            color: var(--de-olive);
            letter-spacing: -0.02em;
        }

        .de-brand-sub {
            font-size: 0.72rem;
            color: var(--de-muted);
            font-weight: 500;
        }

        .de-nav-link {
            color: var(--de-text);
            font-weight: 600;
            font-size: 0.94rem;
            padding: 0.5rem 0.9rem !important;
            position: relative;
            transition: color 0.15s ease;
        }

        .de-nav-link:hover,
        .de-nav-link.active {
            color: var(--de-olive);
        }

        .de-nav-link.active::after {
            content: '';
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0.1rem;
            height: 3px;
            border-radius: 99px;
            background-color: var(--de-olive);
        }

        /* Buttons */
        .btn-de-orange {
            background-color: var(--de-orange);
            border-color: var(--de-orange);
            color: var(--de-white);
            font-weight: 600;
            border-radius: 999px;
            padding: 0.55rem 1.25rem;
        }

        .btn-de-orange:hover,
        .btn-de-orange:focus {
            background-color: var(--de-orange-dark);
            border-color: var(--de-orange-dark);
            color: var(--de-white);
        }

        .btn-de-olive {
            background-color: var(--de-olive);
            border-color: var(--de-olive);
            color: var(--de-white);
            font-weight: 600;
            border-radius: 999px;
            padding: 0.55rem 1.25rem;
        }

        .btn-de-olive:hover,
        .btn-de-olive:focus {
            background-color: var(--de-olive-dark);
            border-color: var(--de-olive-dark);
            color: var(--de-white);
        }

        .btn-de-outline {
            border: 1.5px solid var(--de-olive);
            color: var(--de-olive);
            background-color: transparent;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.5rem 1.15rem;
        }

        .btn-de-outline:hover {
            background-color: var(--de-olive);
            color: var(--de-white);
        }

        /* Cards & Hero */
        .de-card {
            background-color: var(--de-white);
            border: 1px solid var(--de-border);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(44, 53, 39, 0.05);
        }

        .de-hero-banner {
            background: linear-gradient(135deg, #4A6B3E 0%, #39552F 100%);
            color: var(--de-white);
            border-radius: 20px;
            padding: 1.75rem 2rem;
            box-shadow: 0 12px 28px rgba(74, 107, 62, 0.18);
        }

        .de-hero-banner code {
            color: #FFF3D6;
            background-color: rgba(255, 255, 255, 0.16);
            padding: 0.12rem 0.45rem;
            border-radius: 6px;
        }

        .de-stat-card {
            background-color: var(--de-white);
            border: 1px solid var(--de-border);
            border-radius: 16px;
            padding: 1.15rem 1.25rem;
            height: 100%;
            box-shadow: 0 4px 14px rgba(44, 53, 39, 0.04);
        }

        .de-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        /* Table */
        .de-table thead th {
            background-color: var(--de-olive);
            color: var(--de-white);
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: none;
            padding: 0.85rem 0.75rem;
            white-space: nowrap;
        }

        .de-table tbody td {
            padding: 0.85rem 0.75rem;
            vertical-align: middle;
            border-color: var(--de-border);
        }

        .de-table tbody tr:hover {
            background-color: #FAF6F0;
        }

        /* Status Badges */
        .badge-status {
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.4em 0.85em;
            border-radius: 999px;
        }

        .badge-status-confirmed {
            background-color: var(--de-olive-soft);
            color: var(--de-olive-dark);
        }

        .badge-status-pending {
            background-color: var(--de-orange-soft);
            color: #B45C0A;
        }

        .badge-status-cancelled {
            background-color: #FDECEC;
            color: #B42318;
        }

        /* Filter pills */
        .de-filter-pill {
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.86rem;
            padding: 0.38rem 0.95rem;
            border: 1px solid var(--de-border);
            background-color: var(--de-white);
            color: var(--de-muted);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .de-filter-pill:hover {
            border-color: var(--de-olive);
            color: var(--de-olive);
        }

        .de-filter-pill.active {
            background-color: var(--de-olive);
            border-color: var(--de-olive);
            color: var(--de-white);
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--de-text);
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border-color: #DCD4C8;
            padding: 0.62rem 0.9rem;
        }

        .form-select {
            padding-right: 2.25rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--de-olive);
            box-shadow: 0 0 0 0.2rem rgba(74, 107, 62, 0.18);
        }

        .de-footer {
            margin-top: auto;
            background-color: var(--de-white);
            border-top: 1px solid var(--de-border);
            color: var(--de-muted);
            font-size: 0.86rem;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg de-navbar sticky-top">
        <div class="container">
            <a class="de-brand" href="<?php echo e(route('reservations.index')); ?>">
                <span class="de-brand-icon" aria-hidden="true">
                    <i class="bi bi-cup-hot-fill"></i>
                </span>
                <div>
                    <div class="de-brand-title">DineEase</div>
                    <div class="de-brand-sub">Restaurant Ordering &amp; Reservation</div>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#deNavbarContent" aria-controls="deNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="deNavbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link de-nav-link" href="<?php echo e(config('dineease.home_url')); ?>">
                            <i class="bi bi-arrow-left-circle me-1"></i>Back to DineEase Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link de-nav-link <?php echo e(request()->routeIs('reservations.index', 'reservations.edit') ? 'active' : ''); ?>" href="<?php echo e(route('reservations.index')); ?>">
                            Reservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link de-nav-link <?php echo e(request()->routeIs('reservations.create') ? 'active' : ''); ?>" href="<?php echo e(route('reservations.create')); ?>">
                            Book a Table
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-de-orange btn-sm px-3 py-2">
                        <i class="bi bi-calendar-plus me-1"></i>Reserve a Table
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4 py-md-5">
        <div class="container">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="de-footer py-3">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>
                <strong style="color: var(--de-olive);">DineEase</strong> · Table Reservation Module (Laravel 13 MVC)
            </div>
            <div>
                BTPR2113 Web Development · Group 07 · Shared DB: <code>dineease_db.reservations</code>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\DineEase\DineEase-BTPR2113\laravel_reservation\resources\views/layouts/app.blade.php ENDPATH**/ ?>