<?php
session_start();
require_once '../includes/db.php';

// Redirect if already logged in
if (isset($_SESSION['kitchen_logged_in']) && $_SESSION['kitchen_logged_in']) {
    header("Location: dashboard.php");
    exit;
}

$page_title = "Kitchen Login";
$hide_navbar = true;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if ($password === KITCHEN_PASSWORD) {
        $_SESSION['kitchen_logged_in'] = true;
        $_SESSION['kitchen_login_time'] = time();
        header("Location: dashboard.php");
        exit;
    } else {
        $error = 'Invalid password. Please try again.';
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-lg-4 col-md-6 col-sm-8">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-utensils fa-4x text-warning mb-3"></i>
                        <h2 class="card-title">Kitchen Login</h2>
                        <p class="text-muted">Access the kitchen order management system</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="needs-validation" novalidate>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control form-control-lg"
                                       id="password" name="password" required
                                       placeholder="Enter kitchen password">
                                <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Enter Kitchen
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="../customer/index.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Back to Customer View
                        </a>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="text-center mt-4">
                <div class="row g-3">
                    <div class="col-4">
                        <div class="feature-icon">
                            <i class="fas fa-clock text-primary"></i>
                            <small class="d-block text-white-50">Real-time</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-icon">
                            <i class="fas fa-bell text-warning"></i>
                            <small class="d-block text-white-50">Alerts</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-icon">
                            <i class="fas fa-check-circle text-success"></i>
                            <small class="d-block text-white-50">Status Updates</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.card {
    border: none;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95);
}

.btn-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #e887f0 0%, #e54c61 100%);
    transform: translateY(-1px);
}

.feature-icon {
    padding: 1rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: inline-block;
}

#toggle-password {
    border-left: none;
}
</style>

<?php
$extra_js = "
// Toggle password visibility
$('#toggle-password').on('click', function() {
    var passwordInput = $('#password');
    var icon = $(this).find('i');

    if (passwordInput.attr('type') === 'password') {
        passwordInput.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        passwordInput.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
});
";
?>

<?php include '../includes/footer.php'; ?>