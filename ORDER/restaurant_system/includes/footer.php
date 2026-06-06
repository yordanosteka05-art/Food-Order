    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script src="../assets/js/main.js"></script>

    <?php if (isset($extra_js)): ?>
        <script>
            <?php echo $extra_js; ?>
        </script>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="mb-3"><?php echo APP_NAME; ?></h5>
                    <p class="text-muted mb-3">
                        Experience culinary excellence with our modern restaurant management system.
                        Order delicious food with delivery, dine-in, or pickup options.
                    </p>
                    <p class="text-muted mb-1">
                        <i class="fas fa-clock me-2"></i><?php echo BUSINESS_HOURS; ?>
                    </p>
                </div>

                <div class="col-lg-4">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="../customer/menu.php" class="text-muted text-decoration-none">
                                <i class="fas fa-utensils me-2"></i>Menu
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="../customer/cart.php" class="text-muted text-decoration-none">
                                <i class="fas fa-shopping-cart me-2"></i>Cart
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="../customer/track.php" class="text-muted text-decoration-none">
                                <i class="fas fa-search me-2"></i>Track Order
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="../admin/login.php" class="text-muted text-decoration-none">
                                <i class="fas fa-user-shield me-2"></i>Admin Panel
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="../kitchen/login.php" class="text-muted text-decoration-none">
                                <i class="fas fa-utensils me-2"></i>Kitchen Panel
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <h6 class="mb-3">Contact Information</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="tel:<?php echo CONTACT_PHONE; ?>" class="text-muted text-decoration-none" target="_blank">
                                <i class="fas fa-phone me-2"></i><?php echo CONTACT_PHONE; ?>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="mailto:<?php echo CONTACT_EMAIL; ?>" class="text-muted text-decoration-none" target="_blank">
                                <i class="fas fa-envelope me-2"></i><?php echo CONTACT_EMAIL; ?>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://maps.google.com/?q=<?php echo urlencode(CONTACT_ADDRESS); ?>" class="text-muted text-decoration-none" target="_blank">
                                <i class="fas fa-map-marker-alt me-2"></i><?php echo CONTACT_ADDRESS; ?>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', CONTACT_PHONE); ?>" class="text-muted text-decoration-none" target="_blank">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://www.instagram.com/restaurant" class="text-muted text-decoration-none" target="_blank">
                                <i class="fab fa-instagram me-2"></i>Follow us on Instagram
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.1);">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted mb-0">
                        &copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">
                        Made with <i class="fas fa-heart text-danger"></i> for great dining experiences
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>