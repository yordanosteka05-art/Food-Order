<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: login.php");
    exit;
}

$page_title = "Admin Dashboard";

// Get dashboard statistics
$stats = [];
try {
    // Total orders today
    $stmt = db()->prepare("
        SELECT COUNT(*) as total_orders
        FROM orders
        WHERE DATE(created_at) = CURDATE()
    ");
    $stmt->execute();
    $stats['today_orders'] = $stmt->get_result()->fetch_assoc()['total_orders'];

    // Total revenue today
    $stmt = db()->prepare("
        SELECT COALESCE(SUM(total_amount), 0) as today_revenue
        FROM orders
        WHERE DATE(created_at) = CURDATE()
    ");
    $stmt->execute();
    $stats['today_revenue'] = $stmt->get_result()->fetch_assoc()['today_revenue'];

    // Pending orders
    $stmt = db()->prepare("
        SELECT COUNT(*) as pending_orders
        FROM orders
        WHERE status_id IN (1, 2)
    ");
    $stmt->execute();
    $stats['pending_orders'] = $stmt->get_result()->fetch_assoc()['pending_orders'];

    // Total menu items
    $stmt = db()->prepare("SELECT COUNT(*) as total_items FROM menu_items WHERE is_available = TRUE");
    $stmt->execute();
    $stats['total_items'] = $stmt->get_result()->fetch_assoc()['total_items'];

} catch (Exception $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
    $stats = array_fill_keys(['today_orders', 'today_revenue', 'pending_orders', 'total_items'], 0);
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0">Admin Dashboard</h1>
                    <p class="text-white-50 mb-0">Welcome back! Here's what's happening today.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-shopping-cart fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0"><?php echo $stats['today_orders']; ?></h3>
                            <p class="text-white-50 mb-0">Orders Today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success">
                            <i class="fas fa-dollar-sign fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0">$<?php echo number_format($stats['today_revenue'], 2); ?></h3>
                            <p class="text-white-50 mb-0">Revenue Today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-clock fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0"><?php echo $stats['pending_orders']; ?></h3>
                            <p class="text-white-50 mb-0">Pending Orders</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info">
                            <i class="fas fa-utensils fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="mb-0"><?php echo $stats['total_items']; ?></h3>
                            <p class="text-white-50 mb-0">Menu Items</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="manage_menu.php" class="btn btn-primary w-100">
                                <i class="fas fa-utensils me-2"></i>Manage Menu
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="manage_orders.php" class="btn btn-success w-100">
                                <i class="fas fa-clipboard-list me-2"></i>Manage Orders
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="manage_tables.php" class="btn btn-info w-100">
                                <i class="fas fa-chair me-2"></i>Manage Tables
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="reports.php" class="btn btn-warning w-100">
                                <i class="fas fa-chart-bar me-2"></i>View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: var(--transition);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php include '../includes/footer.php'; ?>