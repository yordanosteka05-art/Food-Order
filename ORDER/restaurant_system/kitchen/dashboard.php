<?php
session_start();
require_once '../includes/db.php';

// Check if kitchen staff is logged in
if (!isset($_SESSION['kitchen_logged_in']) || !$_SESSION['kitchen_logged_in']) {
    header("Location: login.php");
    exit;
}

$page_title = "Kitchen Dashboard";

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'update_status') {
        $order_id = intval($_POST['order_id']);
        $new_status = intval($_POST['new_status']);

        try {
            $stmt = db()->prepare("UPDATE orders SET status_id = ? WHERE id = ?");
            $stmt->bind_param("ii", $new_status, $order_id);
            $stmt->execute();

            $message = "Order status updated successfully!";
            $message_type = "success";
        } catch (Exception $e) {
            $message = "Error updating order status: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}

// Get pending orders
$pending_orders = [];
$preparing_orders = [];

try {
    // Get orders that need kitchen attention (pending, confirmed, preparing)
    $stmt = db()->prepare("
        SELECT o.*, s.status_name,
               GROUP_CONCAT(CONCAT(oi.quantity, 'x ', mi.name) SEPARATOR ', ') as items_list
        FROM orders o
        LEFT JOIN order_statuses s ON o.status_id = s.id
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
        WHERE o.status_id IN (1, 2, 3)
        GROUP BY o.id
        ORDER BY
            CASE
                WHEN o.status_id = 1 THEN 1
                WHEN o.status_id = 2 THEN 2
                WHEN o.status_id = 3 THEN 3
            END,
            o.created_at ASC
    ");
    $stmt->execute();
    $all_orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    foreach ($all_orders as $order) {
        if ($order['status_id'] <= 2) {
            $pending_orders[] = $order;
        } else {
            $preparing_orders[] = $order;
        }
    }

} catch (Exception $e) {
    error_log("Kitchen dashboard error: " . $e->getMessage());
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0">Kitchen Dashboard</h1>
                    <p class="text-white-50 mb-0">Real-time order management system</p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <div class="text-end me-3">
                        <div class="h6 mb-0"><?php echo count($pending_orders); ?> Pending</div>
                        <small class="text-white-50"><?php echo count($preparing_orders); ?> Preparing</small>
                    </div>
                    <a href="logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i><?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Pending Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clock text-warning me-2"></i>Pending Orders
                    </h5>
                    <span class="badge bg-warning"><?php echo count($pending_orders); ?></span>
                </div>
                <div class="card-body">
                    <?php if (empty($pending_orders)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-muted">No pending orders</h5>
                            <p class="text-white-50">All orders are being prepared or completed.</p>
                        </div>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php foreach ($pending_orders as $order): ?>
                                <div class="kitchen-order pending mb-3" data-order-id="<?php echo $order['id']; ?>">
                                    <div class="order-header d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1">
                                                Order #<?php echo htmlspecialchars($order['order_code']); ?>
                                                <span class="badge bg-<?php echo $order['status_id'] == 1 ? 'warning' : 'info'; ?> ms-2">
                                                    <?php echo htmlspecialchars($order['status_name']); ?>
                                                </span>
                                            </h6>
                                            <small class="text-white-50">
                                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($order['customer_name']); ?>
                                                • <i class="fas fa-<?php echo $order['order_type'] === 'dine_in' ? 'chair' : ($order['order_type'] === 'delivery' ? 'truck' : 'shopping-bag'); ?> me-1"></i>
                                                <?php
                                                if ($order['order_type'] === 'dine_in' && $order['table_id']) {
                                                    echo 'Table T' . str_pad($order['table_id'], 2, '0', STR_PAD_LEFT);
                                                } else {
                                                    echo ucfirst(str_replace('_', ' ', $order['order_type']));
                                                }
                                                ?>
                                            </small>
                                        </div>
                                        <small class="text-white-50">
                                            <?php echo date('H:i', strtotime($order['created_at'])); ?>
                                        </small>
                                    </div>

                                    <div class="order-items mb-2">
                                        <small class="text-white-50"><?php echo htmlspecialchars($order['items_list']); ?></small>
                                    </div>

                                    <?php if ($order['notes']): ?>
                                        <div class="order-notes mb-2">
                                            <small class="text-warning">
                                                <i class="fas fa-sticky-note me-1"></i><?php echo htmlspecialchars($order['notes']); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>

                                    <div class="order-actions">
                                        <?php if ($order['status_id'] == 1): ?>
                                            <button class="btn btn-info btn-sm me-2" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 2)">
                                                <i class="fas fa-check me-1"></i>Confirm
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-success btn-sm" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 3)">
                                            <i class="fas fa-play me-1"></i>Start Preparing
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Preparing Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-cog text-primary me-2"></i>Preparing Orders
                    </h5>
                    <span class="badge bg-primary"><?php echo count($preparing_orders); ?></span>
                </div>
                <div class="card-body">
                    <?php if (empty($preparing_orders)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-pause-circle fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No orders in preparation</h5>
                            <p class="text-white-50">Orders will appear here when you start preparing them.</p>
                        </div>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php foreach ($preparing_orders as $order): ?>
                                <div class="kitchen-order preparing mb-3" data-order-id="<?php echo $order['id']; ?>">
                                    <div class="order-header d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1">
                                                Order #<?php echo htmlspecialchars($order['order_code']); ?>
                                                <span class="badge bg-primary ms-2">Preparing</span>
                                            </h6>
                                            <small class="text-white-50">
                                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($order['customer_name']); ?>
                                                • <i class="fas fa-<?php echo $order['order_type'] === 'dine_in' ? 'chair' : ($order['order_type'] === 'delivery' ? 'truck' : 'shopping-bag'); ?> me-1"></i>
                                                <?php
                                                if ($order['order_type'] === 'dine_in' && $order['table_id']) {
                                                    echo 'Table T' . str_pad($order['table_id'], 2, '0', STR_PAD_LEFT);
                                                } else {
                                                    echo ucfirst(str_replace('_', ' ', $order['order_type']));
                                                }
                                                ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-white-50 d-block">
                                                Started: <?php echo date('H:i', strtotime($order['updated_at'])); ?>
                                            </small>
                                            <div class="cooking-timer text-warning" data-start-time="<?php echo strtotime($order['updated_at']); ?>">
                                                <i class="fas fa-clock me-1"></i><span>00:00</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="order-items mb-2">
                                        <small class="text-white-50"><?php echo htmlspecialchars($order['items_list']); ?></small>
                                    </div>

                                    <?php if ($order['notes']): ?>
                                        <div class="order-notes mb-2">
                                            <small class="text-warning">
                                                <i class="fas fa-sticky-note me-1"></i><?php echo htmlspecialchars($order['notes']); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>

                                    <div class="order-actions">
                                        <button class="btn btn-success btn-sm" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 4)">
                                            <i class="fas fa-check-double me-1"></i>Mark as Ready
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" id="modal_order_id">
                    <input type="hidden" name="new_status" id="modal_new_status">

                    <p>Are you sure you want to <strong id="status_action_text"></strong> order <strong id="order_code_text"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Confirm Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.kitchen-order {
    border-radius: var(--border-radius-lg);
    padding: 1.5rem;
    transition: var(--transition);
}

.kitchen-order.pending {
    border-left: 4px solid var(--warning-color);
    background: rgba(245, 158, 11, 0.1);
}

.kitchen-order.preparing {
    border-left: 4px solid var(--primary-color);
    background: rgba(99, 102, 241, 0.1);
}

.cooking-timer {
    font-weight: bold;
    font-variant-numeric: tabular-nums;
}

.orders-list {
    max-height: 600px;
    overflow-y: auto;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>

<?php
$extra_js = "
// Auto-refresh every 30 seconds
setInterval(function() {
    location.reload();
}, 30000);

// Update cooking timers
function updateTimers() {
    $('.cooking-timer').each(function() {
        var startTime = $(this).data('start-time');
        var now = Math.floor(Date.now() / 1000);
        var elapsed = now - startTime;

        var minutes = Math.floor(elapsed / 60);
        var seconds = elapsed % 60;

        $(this).find('span').text(
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0')
        );
    });
}

// Update timers every second
setInterval(updateTimers, 1000);
updateTimers();

function updateOrderStatus(orderId, newStatus) {
    $('#modal_order_id').val(orderId);
    $('#modal_new_status').val(newStatus);

    var statusTexts = {
        2: 'confirm',
        3: 'start preparing',
        4: 'mark as ready'
    };

    $('#status_action_text').text(statusTexts[newStatus] || 'update');

    // Get order code
    var orderCard = $('.kitchen-order[data-order-id=\"' + orderId + '\"]');
    var orderCode = orderCard.find('h6').text().match(/Order #(.*?) /)[1];
    $('#order_code_text').text(orderCode);

    $('#statusUpdateModal').modal('show');
}
";
?>

<?php include '../includes/footer.php'; ?>