<?php
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$order_code = sanitize($_POST['order_code'] ?? '');

if (empty($order_code)) {
    echo json_encode(['success' => false, 'message' => 'Order code is required']);
    exit;
}

try {
    $stmt = db()->prepare("SELECT status_id FROM orders WHERE order_code = ?");
    $stmt->bind_param("s", $order_code);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result) {
        echo json_encode([
            'success' => true,
            'status' => $result['status_id'],
            'message' => 'Status retrieved successfully'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }

} catch (Exception $e) {
    error_log("Status check error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to check order status']);
}
?>