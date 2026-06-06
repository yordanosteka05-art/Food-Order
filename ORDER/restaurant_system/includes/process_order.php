<?php
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get form data
$customer_name = sanitize($_POST['customer_name'] ?? '');
$customer_phone = sanitize($_POST['customer_phone'] ?? '');
$order_type = sanitize($_POST['order_type'] ?? '');
$order_notes = sanitize($_POST['order_notes'] ?? '');
$cart_data = json_decode($_POST['cart_data'] ?? '[]', true);

// Additional fields based on order type
$customer_father_name = '';
$delivery_address = '';
$table_id = null;
$location_details = '';

if ($order_type === 'dine_in') {
    $customer_father_name = sanitize($_POST['father_name'] ?? '');
    $table_id = intval($_POST['table_id'] ?? 0);
    $location_details = sanitize($_POST['dine_in_location'] ?? '');
    // Mark table as occupied
    if ($table_id > 0) {
        $stmt = db()->prepare("UPDATE tables SET is_occupied = TRUE WHERE id = ?");
        $stmt->bind_param("i", $table_id);
        $stmt->execute();
    }
} elseif ($order_type === 'delivery') {
    $delivery_address = sanitize($_POST['delivery_address'] ?? '');
}

// Validate required fields
$errors = [];

if (empty($customer_name)) {
    $errors[] = 'Customer name is required';
}

if (empty($customer_phone)) {
    $errors[] = 'Phone number is required';
} elseif (!preg_match('/^\d+$/', $customer_phone)) {
    $errors[] = 'Phone number must contain only numbers';
}

if (empty($order_type) || !in_array($order_type, ['delivery', 'dine_in', 'pickup'])) {
    $errors[] = 'Invalid order type';
}

if ($order_type === 'dine_in') {
    if (empty($customer_father_name)) {
        $errors[] = 'Father\'s name is required for dine-in orders';
    }
    if ($table_id <= 0) {
        $errors[] = 'Please select a table for dine-in orders';
    }
} elseif ($order_type === 'delivery') {
    if (empty($delivery_address)) {
        $errors[] = 'Delivery address is required for delivery orders';
    }
}

if (empty($cart_data) || !is_array($cart_data)) {
    $errors[] = 'Cart is empty';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Calculate total and validate items
$total_amount = 0;
$valid_items = [];

foreach ($cart_data as $item_id => $item) {
    // Verify item exists and is available
    $stmt = db()->prepare("SELECT * FROM menu_items WHERE id = ? AND is_available = TRUE");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $menu_item = $stmt->get_result()->fetch_assoc();

    if (!$menu_item) {
        $errors[] = "Item '{$item['name']}' is no longer available";
        continue;
    }

    $quantity = intval($item['quantity']);
    if ($quantity <= 0) {
        continue;
    }

    $unit_price = floatval($menu_item['price']);
    $item_total = $unit_price * $quantity;
    $total_amount += $item_total;

    $valid_items[] = [
        'menu_item_id' => $item_id,
        'quantity' => $quantity,
        'unit_price' => $unit_price,
        'total_price' => $item_total
    ];
}

if (empty($valid_items)) {
    echo json_encode(['success' => false, 'message' => 'No valid items in cart']);
    exit;
}

// Add tax and delivery fee
$subtotal = $total_amount;
$tax_amount = $total_amount * 0.08; // 8% tax
$delivery_fee = ($order_type === 'delivery') ? 2.99 : 0;
$total_amount += $tax_amount + $delivery_fee;

// Generate unique order code and food code
$order_code = generateOrderCode();
$food_code = generateFoodCode($order_type);

// Prepare order notes
$final_notes = $order_notes;
if ($order_type === 'dine_in' && $location_details) {
    $final_notes = "Location: " . $location_details . ($order_notes ? "\n" . $order_notes : "");
}

// Start transaction
db()->begin_transaction();

try {
    // Insert order
    $stmt = db()->prepare("
        INSERT INTO orders (
            order_code, customer_name, customer_phone, customer_father_name,
            delivery_address, table_id, order_type, status_id, total_amount, notes, food_code
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssisdss",
        $order_code,
        $customer_name,
        $customer_phone,
        $customer_father_name,
        $delivery_address,
        $table_id,
        $order_type,
        $total_amount,
        $final_notes,
        $food_code
    );

    if (!$stmt->execute()) {
        throw new Exception('Failed to create order');
    }

    $order_id = db()->insert_id;

    // Insert order items
    $stmt = db()->prepare("
        INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($valid_items as $item) {
        $stmt->bind_param(
            "iiidd",
            $order_id,
            $item['menu_item_id'],
            $item['quantity'],
            $item['unit_price'],
            $item['total_price']
        );

        if (!$stmt->execute()) {
            throw new Exception('Failed to add order item');
        }
    }

    // Commit transaction
    db()->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully',
        'order_id' => $order_code,
        'food_code' => $food_code,
        'total_amount' => $total_amount
    ]);

} catch (Exception $e) {
    // Rollback transaction
    db()->rollback();
    error_log("Order processing error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to process order. Please try again.']);
}
?>