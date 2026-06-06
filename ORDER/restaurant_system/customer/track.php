<?php
session_start();
require_once '../includes/db.php';

$page_title = "Track Order";
$order = null;
$order_items = [];
$order_code = isset($_GET['order_code']) ? sanitize($_GET['order_code']) : '';

if ($order_code) {
    try {
        // Get order details
        $stmt = db()->prepare("
            SELECT o.*, s.status_name, s.id as status_id
            FROM orders o
            LEFT JOIN order_statuses s ON o.status_id = s.id
            WHERE o.order_code = ?
        ");
        $stmt->bind_param("s", $order_code);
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
        error_log("Order tracking error: " . $e->getMessage());
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0">Track Your Order</h1>
                    <p class="text-white-50 mb-0">Enter your order code to check the status</p>
                </div>
                <button class="btn btn-outline-primary btn-back" data-back-url="index.php">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </button>
            </div>
        </div>
    </div>

    <?php if (!$order_code || !$order): ?>
        <!-- Order Code Input -->
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-search me-2"></i>Enter Order Code
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="track-form" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="order_code_input" class="form-label">Order Code</label>
                                <input type="text" class="form-control form-control-lg text-center"
                                       id="order_code_input" name="order_code"
                                       placeholder="e.g., ORD123456789ABC"
                                       style="font-family: 'Courier New', monospace; letter-spacing: 1px;"
                                       required>
                                <div class="form-text text-center">
                                    Enter the order code you received after placing your order
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-search me-2"></i>Track Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Text -->
                <div class="text-center mt-4">
                    <p class="text-white-50">
                        Don't have your order code?
                        <a href="menu.php" class="text-primary">Place a new order</a>
                    </p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Order Status Display -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Order Status Card -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-clock me-2"></i>Order Status
                        </h5>
                        <div class="text-end">
                            <div class="order-code-display" onclick="copyToClipboard('<?php echo htmlspecialchars($order['order_code']); ?>')">
                                <code><?php echo htmlspecialchars($order['order_code']); ?></code>
                                <small class="d-block text-white-50">Click to copy</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Status Progress Bar -->
                        <div class="status-progress mb-4">
                            <?php
                            $statuses = [
                                1 => ['label' => 'Pending', 'icon' => 'fas fa-clock', 'color' => 'warning'],
                                2 => ['label' => 'Confirmed', 'icon' => 'fas fa-check-circle', 'color' => 'info'],
                                3 => ['label' => 'Preparing', 'icon' => 'fas fa-utensils', 'color' => 'primary'],
                                4 => ['label' => 'Ready', 'icon' => 'fas fa-check-double', 'color' => 'success'],
                                5 => ['label' => 'Delivered', 'icon' => 'fas fa-truck', 'color' => 'success'],
                                6 => ['label' => 'Cancelled', 'icon' => 'fas fa-times-circle', 'color' => 'danger']
                            ];

                            $current_status = $order['status_id'];
                            ?>

                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-<?php echo $statuses[$current_status]['color']; ?>"
                                     style="width: <?php echo ($current_status / 6) * 100; ?>%"></div>
                            </div>

                            <div class="status-steps d-flex justify-content-between">
                                <?php foreach ($statuses as $status_id => $status): ?>
                                    <div class="status-step text-center <?php echo $status_id <= $current_status ? 'active' : ''; ?>">
                                        <div class="status-icon mb-2">
                                            <i class="<?php echo $status['icon']; ?> fa-2x <?php
                                                echo $status_id <= $current_status ? 'text-' . $status['color'] : 'text-muted';
                                            ?>"></i>
                                        </div>
                                        <small class="<?php echo $status_id <= $current_status ? 'text-' . $status['color'] : 'text-muted'; ?>">
                                            <?php echo $status['label']; ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Current Status Message -->
                        <div class="alert alert-<?php echo $statuses[$current_status]['color']; ?> text-center">
                            <i class="<?php echo $statuses[$current_status]['icon']; ?> me-2"></i>
                            <strong><?php echo $statuses[$current_status]['label']; ?></strong>
                            <?php if ($current_status == 1): ?>
                                - Your order has been received and is being reviewed.
                            <?php elseif ($current_status == 2): ?>
                                - Your order has been confirmed and will be prepared soon.
                            <?php elseif ($current_status == 3): ?>
                                - Our chefs are preparing your delicious meal.
                            <?php elseif ($current_status == 4): ?>
                                - Your order is ready!
                                <?php if ($order['order_type'] === 'pickup'): ?>
                                    Please come to the counter to pick it up.
                                <?php elseif ($order['order_type'] === 'dine_in'): ?>
                                    Your food will be served at your table (T<?php echo str_pad($order['table_id'], 2, '0', STR_PAD_LEFT); ?>) soon.
                                <?php else: ?>
                                    It will be delivered to you shortly.
                                <?php endif; ?>
                            <?php elseif ($current_status == 5): ?>
                                - Your order has been delivered. Enjoy your meal!
                            <?php elseif ($current_status == 6): ?>
                                - Your order has been cancelled.
                            <?php endif; ?>
                        </div>

                        <!-- Estimated Time (if applicable) -->
                        <?php if (in_array($current_status, [1, 2, 3])): ?>
                            <div class="text-center mb-3">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <span class="text-white-50">
                                    <?php if ($current_status == 1): ?>
                                        Estimated confirmation time: 5-10 minutes
                                    <?php elseif ($current_status == 2): ?>
                                        Estimated preparation time: 15-25 minutes
                                    <?php elseif ($current_status == 3): ?>
                                        Your order should be ready in 5-10 minutes
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Food Code Display -->
                        <?php if ($order['food_code']): ?>
                            <div class="text-center mb-3">
                                <div class="food-code-display" onclick="copyToClipboard('<?php echo htmlspecialchars($order['food_code']); ?>')">
                                    <h6 class="mb-1">Food Code</h6>
                                    <code class="fs-5"><?php echo htmlspecialchars($order['food_code']); ?></code>
                                    <small class="d-block text-white-50 mt-1">Click to copy - For <?php echo getOrderTypeLabel($order['order_type']); ?></small>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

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
                                <strong>Order Time:</strong><br>
                                <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Customer:</strong><br>
                                <?php echo htmlspecialchars($order['customer_name']); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Phone:</strong><br>
                                <?php echo htmlspecialchars($order['customer_phone']); ?>
                            </div>
                            <?php if ($order['order_type'] === 'delivery' && $order['delivery_address']): ?>
                                <div class="col-12">
                                    <strong>Delivery Address:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                                </div>
                            <?php elseif ($order['order_type'] === 'dine_in' && $order['table_id']): ?>
                                <div class="col-md-6">
                                    <strong>Table:</strong><br>
                                    <span class="badge bg-info">T<?php echo str_pad($order['table_id'], 2, '0', STR_PAD_LEFT); ?></span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Father's Name:</strong><br>
                                    <?php echo htmlspecialchars($order['customer_father_name']); ?>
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
                        <div class="d-flex justify-content-between">
                            <strong>Total Amount:</strong>
                            <strong class="text-primary h5"><?php echo formatCurrency($order['total_amount']); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card">
                    <div class="card-body text-center">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="track.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-search me-2"></i>Track Another Order
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="menu.php" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-2"></i>Place New Order
                                </a>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top border-secondary">
                            <p class="text-white-50 mb-2">
                                Need help with your order?
                            </p>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <a href="tel:<?php echo CONTACT_PHONE; ?>" class="btn btn-outline-success w-100" target="_blank">
                                        <i class="fas fa-phone me-2"></i>Call Us
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="mailto:<?php echo CONTACT_EMAIL; ?>" class="btn btn-outline-info w-100" target="_blank">
                                        <i class="fas fa-envelope me-2"></i>Email Support
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', CONTACT_PHONE); ?>" class="btn btn-outline-success w-100" target="_blank">
                                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.status-progress {
    position: relative;
}

.status-steps {
    position: relative;
}

.status-step {
    flex: 1;
    opacity: 0.5;
    transition: var(--transition);
}

.status-step.active {
    opacity: 1;
}

.status-icon {
    transition: var(--transition);
}

.status-step.active .status-icon {
    transform: scale(1.1);
}

.progress {
    background: rgba(71, 85, 105, 0.3);
}

.order-code-display {
    background: var(--gradient-primary);
    color: white;
    padding: 0.75rem 1rem;
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
}

.order-code-display:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.food-code-display {
    background: rgba(16, 185, 129, 0.2);
    border: 2px solid var(--success-color);
    color: var(--success-color);
    padding: 1rem;
    border-radius: var(--border-radius-lg);
    cursor: pointer;
    transition: var(--transition);
}

.food-code-display:hover {
    background: rgba(16, 185, 129, 0.3);
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .status-steps {
        flex-direction: column;
        gap: 1rem;
    }

    .status-step {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        text-align: left;
    }

    .status-step .status-icon {
        margin-right: 1rem;
        margin-bottom: 0;
    }
}
</style>

<?php
$extra_js = "
// Form submission
$('#track-form').on('submit', function(e) {
    e.preventDefault();

    if (!this.checkValidity()) {
        $(this).addClass('was-validated');
        return;
    }

    var orderCode = $('#order_code_input').val().trim().toUpperCase();
    window.location.href = 'track.php?order_code=' + encodeURIComponent(orderCode);
});

// Auto-refresh status for active orders
<?php if ($order && in_array($order['status_id'], [1, 2, 3])): ?>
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
}, 30000); // Check every 30 seconds
<?php endif; ?>
";
?>

<?php include '../includes/footer.php'; ?>