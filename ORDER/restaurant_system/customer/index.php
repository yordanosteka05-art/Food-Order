<?php
session_start();
require_once '../includes/db.php';

$page_title = "Welcome";
$hide_navbar = true; // We'll create a custom homepage layout
?>

<?php include '../includes/header.php'; ?>

<div class="hero-section" style="
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.9) 0%, rgba(139, 92, 246, 0.9) 100%),
                url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1200') center/cover;
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-4 fw-bold text-white mb-4 fade-in">
                    Welcome to <?php echo APP_NAME; ?>
                </h1>
                <p class="lead text-white-50 mb-5 fade-in" style="animation-delay: 0.2s;">
                    Experience culinary excellence with our modern restaurant management system.
                    Choose your preferred dining method and enjoy delicious food.
                </p>

                <!-- Enhanced Order Method Selector -->
                <div class="order-method-selector fade-in mb-5" style="animation-delay: 0.4s;">
                    <h3 class="text-white mb-4">Choose Your Dining Method</h3>
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-4">
                            <div class="method-option" data-method="delivery">
                                <i class="fas fa-truck method-icon text-primary"></i>
                                <h5 class="text-white">Delivery</h5>
                                <p class="text-white-50 small mb-0">Get food delivered to your doorstep</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="method-option" data-method="dine_in">
                                <i class="fas fa-utensils method-icon text-success"></i>
                                <h5 class="text-white">Dine In</h5>
                                <p class="text-white-50 small mb-0">Enjoy food at our restaurant</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="method-option" data-method="pickup">
                                <i class="fas fa-shopping-bag method-icon text-warning"></i>
                                <h5 class="text-white">Pick Up</h5>
                                <p class="text-white-50 small mb-0">Pick up your order at counter</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="fade-in" style="animation-delay: 0.6s;">
                    <div class="row g-3 justify-content-center mb-4">
                        <div class="col-md-4">
                            <a href="menu.php" class="btn btn-light btn-lg w-100">
                                <i class="fas fa-utensils me-2"></i>Browse Menu
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="track.php" class="btn btn-outline-light btn-lg w-100">
                                <i class="fas fa-search me-2"></i>Track Order
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="cart.php" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-shopping-cart me-2"></i>View Cart
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="search-container fade-in" style="animation-delay: 0.8s;">
                    <form action="menu.php" method="GET" class="d-flex">
                        <input type="text" name="search" class="search-input" placeholder="Search for your favorite dishes..."
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <i class="fas fa-search search-icon"></i>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating elements for futuristic effect -->
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
</div>

<!-- Features Section -->
<section class="py-5 bg-dark">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-white mb-3">Why Choose Us?</h2>
                <p class="lead text-white-50">Experience the future of dining with our innovative features</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h5 class="text-white">Real-time Updates</h5>
                    <p class="text-white-50">Track your order status in real-time from preparation to delivery</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-mobile-alt fa-3x text-success mb-3"></i>
                    <h5 class="text-white">Mobile Friendly</h5>
                    <p class="text-white-50">Order from anywhere with our responsive mobile-first design</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                    <h5 class="text-white">Secure & Safe</h5>
                    <p class="text-white-50">Your data is protected with enterprise-grade security measures</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="display-4 fw-bold text-primary">50+</h3>
                    <p class="text-white-50 mb-0">Menu Items</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="display-4 fw-bold text-success">1000+</h3>
                    <p class="text-white-50 mb-0">Happy Customers</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="display-4 fw-bold text-warning">24/7</h3>
                    <p class="text-white-50 mb-0">Service Available</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="display-4 fw-bold text-danger">5★</h3>
                    <p class="text-white-50 mb-0">Customer Rating</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    position: relative;
    overflow: hidden;
}

.method-option {
    transition: var(--transition);
    cursor: pointer;
    border-radius: var(--border-radius-lg);
    padding: 2rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.method-option:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.4);
}

.method-option.selected {
    background: rgba(255, 255, 255, 0.2);
    border-color: var(--primary-color);
    box-shadow: var(--shadow-lg);
}

.feature-card {
    padding: 2rem;
    border-radius: var(--border-radius-lg);
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(71, 85, 105, 0.3);
    transition: var(--transition);
}

.feature-card:hover {
    transform: translateY(-5px);
    border-color: rgba(99, 102, 241, 0.5);
}

.stat-card {
    padding: 2rem;
    background: rgba(30, 41, 59, 0.6);
    border-radius: var(--border-radius-lg);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(71, 85, 105, 0.3);
}

.floating-shapes {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: hidden;
}

.shape {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    animation: float 6s ease-in-out infinite;
}

.shape-1 {
    width: 80px;
    height: 80px;
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 60px;
    height: 60px;
    top: 60%;
    right: 10%;
    animation-delay: 2s;
}

.shape-3 {
    width: 100px;
    height: 100px;
    bottom: 10%;
    left: 50%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.fade-in {
    opacity: 0;
    animation: fadeInUp 1s ease-out forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Enhanced search bar */
.search-container {
    position: relative;
    max-width: 500px;
    margin: 0 auto;
}

.search-input {
    background: rgba(255, 255, 255, 0.9);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: var(--border-radius-xl);
    padding: 1rem 3rem 1rem 1.5rem;
    font-size: 1.1rem;
    width: 100%;
    transition: var(--transition);
    color: var(--gray-900);
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    background: rgba(255, 255, 255, 1);
    outline: none;
}

.search-input::placeholder {
    color: var(--gray-500);
}

.search-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
    font-size: 1.2rem;
}
</style>

<?php
$extra_js = "
// Method selection and navigation
$('.method-option').on('click', function() {
    const method = $(this).data('method');
    $('.method-option').removeClass('selected');
    $(this).addClass('selected bounce');

    // Store selected method in session/localStorage
    localStorage.setItem('selected_order_method', method);

    // Navigate to menu with selected method
    setTimeout(function() {
        window.location.href = 'menu.php?method=' + method;
    }, 500);
});

// Search form submission
$('.search-container form').on('submit', function(e) {
    const searchQuery = $(this).find('.search-input').val().trim();
    if (searchQuery) {
        e.preventDefault();
        const selectedMethod = localStorage.getItem('selected_order_method') || 'delivery';
        window.location.href = 'menu.php?method=' + selectedMethod + '&search=' + encodeURIComponent(searchQuery);
    }
});

// Initialize from stored method
const storedMethod = localStorage.getItem('selected_order_method');
if (storedMethod) {
    $('.method-option[data-method=\"' + storedMethod + '\"]').addClass('selected');
}
";
?>

<?php include '../includes/footer.php'; ?>