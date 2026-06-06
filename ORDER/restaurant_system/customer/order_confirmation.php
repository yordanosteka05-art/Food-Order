<?php
session_start();
require_once '../includes/db.php';

$page_title = "Order Confirmation";

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? sanitize($_GET['order_id']) : null;
$order = null;
$order_items = [];

if ($order_id) {
    try {
        // Get order details
        $stmt = db()->prepare("
            SELECT o.*, s.status_name, s.id as status_id
            FROM orders o
            LEFT JOIN order_statuses s ON o.status_id = s.id
            WHERE o.order_code = ?
        ");
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if ($order) {
            // Get order items
            $stmt = db()->prepare("
                SELECT oi.*, mi.name, mi.image
                FROM order_items oi
                LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
                WHERE oi.order_id = ?
            ");
            $stmt->bind_param("i", $order['id']);
            $stmt->execute();
            $order_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
    } catch (Exception $e) {
        error_log("Order confirmation error: " . $e->getMessage());
    }
}

if (!$order) {
    // Order not found
    header("Location: index.php");
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Success Header -->
    <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="success-icon mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h1 class="h2 text-success mb-3">Order Placed Successfully!</h1>
                    <p class="lead text-white-50 mb-4">
                        Thank you for your order. Your food will be prepared with care.
                    </p>

                    <!-- Order Code and Food Code Display -->
                    <div class="order-codes-display mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="mb-2">Order Code</h4>
                                <div class="order-code-badge" onclick="copyToClipboard('<?php echo htmlspecialchars($order['order_code']); ?>')">
                                    <span class="h3 mb-0"><?php echo htmlspecialchars($order['order_code']); ?></span>
                                    <small class="d-block text-white-50 mt-1">Click to copy</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h4 class="mb-2">Food Code</h4>
                                <div class="food-code-badge" onclick="copyToClipboard('<?php echo htmlspecialchars($order['food_code']); ?>')">
                                    <span class="h3 mb-0"><?php echo htmlspecialchars($order['food_code']); ?></span>
                                    <small class="d-block text-white-50 mt-1">Click to copy</small>
                                </div>
                            </div>
                        </div>
                        <p class="text-white-50 mt-3">
                            Use these codes to track your order and for <?php echo $order['order_type'] === 'dine_in' ? 'dine-in service' : ($order['order_type'] === 'pickup' ? 'pickup' : 'delivery'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Order Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>Order Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <strong>Order Type:</strong><br>
                            <span class="badge bg-primary"><?php echo getOrderTypeLabel($order['order_type']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Order Status:</strong><br>
                            <?php
                            $status_badge = getOrderStatusBadge($order['status_id']);
                            echo "<span class='badge {$status_badge['class']}'>{$status_badge['label']}</span>";
                            ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Customer Name:</strong><br>
                            <?php echo htmlspecialchars($order['customer_name']); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Phone:</strong><br>
                            <?php echo htmlspecialchars($order['customer_phone']); ?>
                        </div>
                        <?php if ($order['order_type'] === 'delivery'): ?>
                            <div class="col-12">
                                <strong>Delivery Address:</strong><br>
                                <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                            </div>
                        <?php elseif ($order['order_type'] === 'dine_in'): ?>
                            <div class="col-md-6">
                                <strong>Father's Name:</strong><br>
                                <?php echo htmlspecialchars($order['customer_father_name']); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Table Number:</strong><br>
                                <span class="badge bg-info">T<?php echo str_pad($order['table_id'], 2, '0', STR_PAD_LEFT); ?></span>
                            </div>
                            <?php if ($order['notes'] && strpos($order['notes'], 'Location:') === 0): ?>
                                <div class="col-12">
                                    <strong>Location Details:</strong><br>
                                    <?php echo htmlspecialchars(substr($order['notes'], 9)); ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <div class="col-12">
                            <strong>Order Time:</strong><br>
                            <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?>
                        </div>
                        <?php if ($order['notes'] && $order['order_type'] !== 'dine_in'): ?>
                            <div class="col-12">
                                <strong>Special Instructions:</strong><br>
                                <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-utensils me-2"></i>Order Items
                    </h5>
                </div>
                <div class="card-body">
                    <?php foreach ($order_items as $item): ?>
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom border-secondary">
                            <div class="flex-shrink-0 me-3">
                                <?php if ($item['image']): ?>
                                    <img src="../assets/images/<?php echo htmlspecialchars($item['image']); ?>"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px;">
                                        <i class="fas fa-utensils text-white"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <small class="text-white-50">
                                    <?php echo formatCurrency($item['unit_price']); ?> × <?php echo $item['quantity']; ?>
                                </small>
                            </div>
                            <div class="text-end">
                                <strong class="text-primary"><?php echo formatCurrency($item['total_price']); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <span><?php echo formatCurrency($order['total_amount'] / 1.08 * 0.92); ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Tax (8%):</span>
                                <span><?php echo formatCurrency($order['total_amount'] / 1.08 * 0.08); ?></span>
                            </div>
                            <?php if ($order['order_type'] === 'delivery'): ?>
                                <div class="d-flex justify-content-between">
                                    <span>Delivery Fee:</span>
                                    <span>$2.99</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="d-flex justify-content-between">
                                <strong>Total Amount:</strong>
                                <strong class="text-primary h5"><?php echo formatCurrency($order['total_amount']); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card">
                <div class="card-body text-center">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="track.php?order_code=<?php echo urlencode($order['order_code']); ?>"
                               class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Track Order
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="menu.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-plus me-2"></i>Order Again
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top border-secondary">
                        <p class="text-white-50 mb-2">
                            Need help with your order?
                        </p>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <a href="tel:<?php echo CONTACT_PHONE; ?>" class="btn btn-outline-success w-100" target="_blank">
                                    <i class="fas fa-phone me-2"></i>Call Us
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="mailto:<?php echo CONTACT_EMAIL; ?>" class="btn btn-outline-info w-100" target="_blank">
                                    <i class="fas fa-envelope me-2"></i>Email Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-icon {
    animation: checkmark 0.8s ease-in-out;
}

@keyframes checkmark {
    0% { transform: scale(0); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

.order-codes-display {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
    border-radius: var(--border-radius-xl);
    padding: 2rem;
    border: 2px solid rgba(99, 102, 241, 0.3);
}

.order-code-badge, .food-code-badge {
    background: var(--gradient-primary);
    color: white;
    padding: 1rem 2rem;
    border-radius: var(--border-radius-lg);
    display: inline-block;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-lg);
}

.order-code-badge:hover, .food-code-badge:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-xl);
}

@media print {
    body * {
        visibility: hidden;
    }
    .container-fluid, .container-fluid * {
        visibility: visible;
    }
    .btn, .card-header .btn {
        display: none !important;
    }
    .card {
        border: 1px solid #000 !important;
        background: white !important;
        color: black !important;
    }
    .text-white, .text-white-50, .text-primary, .text-success {
        color: black !important;
    }
}
</style>

<?php
$extra_js = "
// Auto-refresh order status every 30 seconds
setInterval(function() {
    $.ajax({
        url: '../includes/check_order_status.php',
        type: 'POST',
        data: { order_code: '{$order['order_code']}' },
        success: function(response) {
            try {
                var result = JSON.parse(response);
                if (result.success && result.status !== '{$order['status_id']}') {
                    location.reload();
                }
            } catch (e) {
                console.log('Status check failed');
            }
        }
    });
}, 30000);
";
?>

<?php include '../includes/footer.php'; ?>