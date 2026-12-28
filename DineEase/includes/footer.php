<footer class="mt-5 pt-5 pb-3"
        style="background-color: #2C3527; color: white;">

    <div class="container">

        <div class="row">

            <!-- ABOUT DINEEASE -->
            <div class="col-md-4 mb-4">

                <h3 class="fw-bold">
                    Dine<span style="color: #F38C2C;">Ease</span>
                </h3>

                <p class="mt-3" style="color: #D5DCCF;">
                    Good Food. Great Moments. Made Easy.
                </p>

                <p style="color: #D5DCCF;">
                    Enjoy delicious food with convenient online pre-order
                    and collection services.
                </p>

            </div>

            <!-- QUICK LINKS -->
            <div class="col-md-4 mb-4">

                <h5 class="fw-bold mb-3">
                    Quick Links
                </h5>

                <ul class="list-unstyled">

                    <li class="mb-2">
                        <a href="index.php"
                           class="text-decoration-none text-light">
                            Home
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="menu.php"
                           class="text-decoration-none text-light">
                            Menu
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="http://localhost:8000/reservations/create"
                           class="text-decoration-none text-light">
                            Reservation
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="<?= isset($_SESSION['user_id']) ? 'cart.php' : 'login.php' ?>"
                           class="text-decoration-none text-light">
                            Shopping Cart
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="pickup_orders.php"
                           class="text-decoration-none text-light">
                            My Orders
                        </a>
                    </li>

                </ul>

            </div>

            <!-- CONTACT US -->
            <div class="col-md-4 mb-4">

                <h5 class="fw-bold mb-3">
                    Contact Us
                </h5>

                <p style="color: #D5DCCF;">
                    <i class="fa-solid fa-envelope me-2"></i>
                    support@dineease.com
                </p>

                <p style="color: #D5DCCF;">
                    <i class="fa-solid fa-location-dot me-2"></i>
                    Johor Bahru, Malaysia
                </p>

            </div>

        </div>

        <hr style="border-color: #687361;">

        <!-- COPYRIGHT -->
        <div class="text-center">

            <p class="mb-0" style="color: #D5DCCF;">
                &copy; <?= date('Y') ?> DineEase.
                All Rights Reserved.
            </p>

        </div>

    </div>

</footer>

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>