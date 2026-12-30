@php
    $homeUrl = config('dineease.home_url', 'http://localhost/DineEase-BTPR2113/index.php');
    $baseUrl = rtrim(preg_replace('#/index\.php$#i', '', $homeUrl), '/');

    $isAdminSession = (bool) ($isAdminSession ?? false);
    $isCustomerLoggedIn = (bool) ($isCustomerLoggedIn ?? false);
    $currentUserName = (string) ($currentUserName ?? '');
    $customerCartCount = (int) ($customerCartCount ?? 0);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Table Reservations') — DineEase</title>

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ $baseUrl }}/assets/css/style.css">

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
            font-family: 'DM Sans', sans-serif;
            background-color: var(--de-cream);
            color: var(--de-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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

        .footer {
            width: 100%;
            margin: 0 !important;
            padding: 55px 0 20px !important;
            background: #263322 !important;
            color: #FFFFFF;
            border: none !important;
        }

        .footer h6 {
            color: #FFFFFF;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .footer a:not(.footer-brand):hover {
            color: var(--de-orange);
        }

        .footer-brand {
            display: inline-block;
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 15px;
            text-decoration: none;
        }

        .footer p {
            color: #C5CEBF;
            max-width: 350px;
            line-height: 1.7;
        }

        .footer a:not(.footer-brand) {
            display: block;
            color: #C5CEBF;
            margin-bottom: 12px;
            text-decoration: none;
        }

        .footer a:hover {
            color: var(--de-orange);
        }

        .footer hr {
            border-color: #64705F;
            margin-top: 35px;
        }

        .footer-bottom {
            text-align: center;
            color: #C5CEBF;
            font-size: 13px;
        }

        .navbar.navbar-expand-lg {
            padding-top: 17px !important;
            padding-bottom: 17px !important;
        }

        .navbar .de-brand {
            gap: 10px;
        }

        .navbar .de-brand-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 12px;
            font-size: 1.2rem;
        }

        .navbar .de-brand-title {
            font-size: 1.25rem;
            line-height: 1.1;
        }

        .navbar .de-brand-sub {
            font-size: 0.72rem;
            line-height: 1.4;
        }

        .navbar .btn-green {
            background-color: var(--de-olive);
            border-color: var(--de-olive);
            color: #FFFFFF;
        }

        .navbar .btn-outline-green {
            border-color: var(--de-olive);
            color: var(--de-olive);
        }

        @media (min-width: 992px) {
            .navbar .navbar-nav {
                gap: 1rem !important;
            }

            .navbar .nav-link {
                font-size: 0.95rem;
                font-weight: 600;
                margin: 0 10px !important;
                padding: 0.5rem 0.25rem !important;
                white-space: nowrap;
            }

            .navbar .btn-sm {
                padding: 6px 14px !important;
                font-size: 0.875rem !important;
                line-height: 1.4 !important;
                border-radius: 8px !important;
            }
        }

        @media (max-width: 991.98px) {
            .navbar.navbar-expand-lg {
                padding-top: 12px !important;
                padding-bottom: 12px !important;
            }

            .navbar .navbar-collapse {
                padding: 12px 4px 14px;
            }

            .navbar .nav-link {
                margin: 0 !important;
                padding: 8px 4px !important;
            }
        }

        @media (max-width: 576px) {
            .navbar .de-brand-icon {
                width: 36px;
                height: 36px;
                min-width: 36px;
                font-size: 1.1rem;
            }

            .navbar .de-brand-title {
                font-size: 1.15rem;
            }

            .navbar .de-brand-sub {
                font-size: 0.65rem;
            }
        }
        
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="de-brand" href="{{ $homeUrl }}">
                <span class="de-brand-icon" aria-hidden="true">
                    <i class="bi bi-cup-hot-fill"></i>
                </span>
                <div class="de-brand-text">
                    <div class="de-brand-title">DineEase</div>
                    <div class="de-brand-sub">Restaurant Ordering &amp; Reservation</div>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#deNavbarContent" aria-controls="deNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="deNavbarContent">
                @if ($isAdminSession)
                    <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $homeUrl }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/menu.php">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/pickup_orders.php">All Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active fw-bold" href="{{ route('reservations.index') }}">Reservations</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">Hi, {{ $currentUserName ?: 'Admin' }}</span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-green btn-sm" href="{{ $baseUrl }}/actions/logout.php">Logout</a>
                        </li>
                    </ul>
                @elseif ($isCustomerLoggedIn)
                    <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $homeUrl }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/menu.php">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active fw-bold" href="{{ route('reservations.create') }}">Reservation</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/pickup_orders.php">My Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/cart.php">
                                <i class="bi bi-cart3"></i> Cart ({{ $customerCartCount }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">Hi, {{ $currentUserName ?: 'Customer' }}</span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-green btn-sm" href="{{ $baseUrl }}/actions/logout.php">Logout</a>
                        </li>
                    </ul>
                @else
                    <ul class="navbar-nav mx-lg-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $homeUrl }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/menu.php">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active fw-bold" href="{{ route('reservations.create') }}">Reservation</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $baseUrl }}/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-green btn-sm px-3" href="{{ $baseUrl }}/register.php">Sign Up</a>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </nav>

    <main class="py-4 py-md-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer mt-auto">

        <div class="container">

            <div class="row g-2">

                <!-- BRAND -->
                <div class="col-md-6">

                    <a href="{{ $homeUrl }}" class="footer-brand">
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

                    <a href="{{ $homeUrl }}">Home</a>
                    <a href="{{ $baseUrl }}/menu.php">Menu</a>
                    @if ($isAdminSession)
                        <a href="{{ route('reservations.index') }}">Reservations</a>
                        <a href="{{ $baseUrl }}/pickup_orders.php">All Orders</a>
                    @elseif ($isCustomerLoggedIn)
                        <a href="{{ route('reservations.create') }}">Reservation</a>
                        <a href="{{ $baseUrl }}/pickup_orders.php">My Orders</a>
                    @else
                        <a href="{{ route('reservations.create') }}">Reservation</a>
                    @endif

                </div>


                <!-- ACCOUNT -->
                <div class="col-md-3">

                    <h6>Account</h6>

                    @if ($isAdminSession)
                        <a href="{{ $baseUrl }}/actions/logout.php">Logout</a>
                        <a href="{{ $baseUrl }}/dashboard.php">Dashboard</a>
                    @elseif ($isCustomerLoggedIn)
                        <a href="{{ $baseUrl }}/actions/logout.php">Logout</a>
                        <a href="{{ $baseUrl }}/cart.php">Shopping Cart</a>
                    @else
                        <a href="{{ $baseUrl }}/login.php">Login</a>
                        <a href="{{ $baseUrl }}/register.php">Register</a>
                    @endif

                </div>

            </div>

            <hr>

            <div class="footer-bottom">
                © {{ date('Y') }} DineEase. All Rights Reserved.
            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
