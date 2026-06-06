<?php
session_start();
require_once '../includes/db.php';

$page_title = "Shopping Cart";
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0">Shopping Cart</h1>
                    <p class="text-white-50 mb-0">Review your order before checkout</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-back" data-back-url="menu.php">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </button>
                    <a href="menu.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add More Items
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Cart Items</h5>
                </div>
                <div class="card-body">
                    <div id="cart-items-container">
                        <!-- Cart items will be loaded via JavaScript -->
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Your cart is empty</h4>
                            <p class="text-white-50">Add some delicious items from our menu!</p>
                            <a href="menu.php" class="btn btn-primary">
                                <i class="fas fa-utensils me-2"></i>Browse Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary & Checkout -->
        <div class="col-lg-4">
            <!-- Order Type Selection -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Method</h5>
                </div>
                <div class="card-body">
                    <div class="order-method-selector">
                        <div class="method-option mb-3 <?php echo (!isset($_SESSION['order_method']) || $_SESSION['order_method'] === 'delivery') ? 'selected' : ''; ?>" data-method="delivery">
                            <input class="form-check-input d-none" type="radio" name="order_type" id="order_delivery" value="delivery"
                                   <?php echo (!isset($_SESSION['order_method']) || $_SESSION['order_method'] === 'delivery') ? 'checked' : ''; ?>>
                            <label class="form-check-label d-block" for="order_delivery">
                                <i class="fas fa-truck text-primary me-2"></i>Delivery
                                <small class="text-white-50 d-block">Get food delivered to your doorstep</small>
                            </label>
                        </div>
                        <div class="method-option mb-3 <?php echo (isset($_SESSION['order_method']) && $_SESSION['order_method'] === 'dine_in') ? 'selected' : ''; ?>" data-method="dine_in">
                            <input class="form-check-input d-none" type="radio" name="order_type" id="order_dine_in" value="dine_in"
                                   <?php echo (isset($_SESSION['order_method']) && $_SESSION['order_method'] === 'dine_in') ? 'checked' : ''; ?>>
                            <label class="form-check-label d-block" for="order_dine_in">
                                <i class="fas fa-utensils text-success me-2"></i>Dine In
                                <small class="text-white-50 d-block">Enjoy food at our restaurant</small>
                            </label>
                        </div>
                        <div class="method-option <?php echo (isset($_SESSION['order_method']) && $_SESSION['order_method'] === 'pickup') ? 'selected' : ''; ?>" data-method="pickup">
                            <input class="form-check-input d-none" type="radio" name="order_type" id="order_pickup" value="pickup"
                                   <?php echo (isset($_SESSION['order_method']) && $_SESSION['order_method'] === 'pickup') ? 'checked' : ''; ?>>
                            <label class="form-check-label d-block" for="order_pickup">
                                <i class="fas fa-shopping-bag text-warning me-2"></i>Pick Up
                                <small class="text-white-50 d-block">Pick up your order at counter</small>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="card mb-4" id="order-summary" style="display: none;">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (8%):</span>
                        <span id="tax">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee:</span>
                        <span id="delivery-fee">$0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-0">
                        <strong>Total:</strong>
                        <strong id="total" class="text-primary">$0.00</strong>
                    </div>
                </div>
            </div>

            <!-- Checkout Button -->
            <div class="d-grid" id="checkout-section" style="display: none;">
                <button class="btn btn-success btn-lg" id="proceed-checkout">
                    <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Complete Your Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="checkout-form" class="needs-validation" novalidate>
                <div class="modal-body">
                    <!-- Customer Information -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-user me-2"></i>Customer Information
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="customer_phone" class="form-label">Phone Number *</label>
                                <input type="text" class="form-control" id="customer_phone" name="customer_phone"
                                       placeholder="Enter numbers only (e.g., 1234567890)" required>
                                <div class="form-text">Numbers only, no letters allowed</div>
                            </div>
                        </div>
                    </div>

                    <!-- Conditional Fields based on Order Type -->
                    <div id="conditional-fields">
                        <!-- Delivery Fields -->
                        <div class="delivery-fields" style="display: none;">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-truck me-2"></i>Delivery Information
                            </h6>
                            <div class="mb-3">
                                <label for="delivery_address" class="form-label">Delivery Address *</label>
                                <textarea class="form-control" id="delivery_address" name="delivery_address"
                                          rows="3" placeholder="Enter your full delivery address" required></textarea>
                            </div>
                        </div>

                        <!-- Dine-in Fields -->
                        <div class="dine-in-fields" style="display: none;">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-utensils me-2"></i>Dine-in Information
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="father_name" class="form-label">Father's Name *</label>
                                    <input type="text" class="form-control" id="father_name" name="father_name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="table_id" class="form-label">Table Number *</label>
                                    <select class="form-select" id="table_id" name="table_id" required>
                                        <option value="">Select Table</option>
                                        <!-- Tables will be loaded here -->
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="dine_in_location" class="form-label">Additional Location Details</label>
                                    <input type="text" class="form-control" id="dine_in_location" name="dine_in_location"
                                           placeholder="Any specific location details (optional)">
                                </div>
                            </div>
                        </div>

                        <!-- Pickup Fields (minimal) -->
                        <div class="pickup-fields" style="display: none;">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-shopping-bag me-2"></i>Pickup Information
                            </h6>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Please arrive at the counter with your order code ready for pickup.
                            </div>
                        </div>
                    </div>

                    <!-- Order Notes -->
                    <div class="mb-4">
                        <label for="order_notes" class="form-label">
                            <i class="fas fa-sticky-note me-2"></i>Special Instructions
                        </label>
                        <textarea class="form-control" id="order_notes" name="order_notes" rows="3"
                                  placeholder="Any special requests or dietary requirements..."></textarea>
                    </div>

                    <!-- Order Summary in Modal -->
                    <div class="order-summary-modal">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-receipt me-2"></i>Order Summary
                        </h6>
                        <div id="modal-cart-items"></div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total Amount:</strong>
                            <strong id="modal-total" class="text-primary">$0.00</strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Place Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.cart-item {
    background: rgba(51, 65, 85, 0.6);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 1px solid rgba(71, 85, 105, 0.3);
    transition: var(--transition);
}

.cart-item:hover {
    background: rgba(51, 65, 85, 0.8);
    border-color: var(--primary-color);
}

.cart-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: var(--border-radius);
    margin-right: 1rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quantity-controls button {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: var(--primary-color);
    color: white;
    transition: var(--transition);
}

.quantity-controls button:hover {
    background: var(--secondary-color);
    transform: scale(1.1);
}

.quantity-controls input {
    width: 60px;
    text-align: center;
    border: 1px solid rgba(71, 85, 105, 0.3);
    border-radius: 4px;
    background: rgba(51, 65, 85, 0.5);
    color: white;
}

.method-option {
    border: 2px solid rgba(71, 85, 105, 0.3);
    border-radius: var(--border-radius-lg);
    padding: 1.5rem;
    cursor: pointer;
    transition: var(--transition);
    background: rgba(51, 65, 85, 0.3);
}

.method-option:hover {
    border-color: var(--primary-color);
    background: rgba(99, 102, 241, 0.1);
    transform: translateY(-2px);
}

.method-option.selected {
    border-color: var(--primary-color);
    background: rgba(99, 102, 241, 0.2);
    box-shadow: var(--shadow-md);
}

.cart-total {
    background: var(--gradient-primary);
    color: white;
    padding: 2rem;
    border-radius: var(--border-radius-lg);
    text-align: center;
    font-size: 1.5rem;
    font-weight: 700;
    box-shadow: var(--shadow-xl);
}

@media (max-width: 768px) {
    .cart-item {
        flex-direction: column;
        text-align: center;
    }

    .cart-item img {
        margin-right: 0;
        margin-bottom: 1rem;
    }

    .method-option {
        margin-bottom: 1rem;
    }
}
</style>

<?php
$extra_js = "
// Load cart items on page load
$(document).ready(function() {
    loadCartItems();
    loadAvailableTables();
    toggleOrderFormFields($('input[name=\"order_type\"]:checked').val());
});

// Order method selection
$('.method-option').on('click', function() {
    $('.method-option').removeClass('selected');
    $(this).addClass('selected');
    const method = $(this).data('method');
    $(`input[name=\"order_type\"][value=\"${method}\"]`).prop('checked', true);

    // Store method preference
    localStorage.setItem('selected_order_method', method);

    toggleOrderFormFields(method);
    updateOrderSummary();
});

// Proceed to checkout
$('#proceed-checkout').on('click', function() {
    const cart = getCart();
    if (Object.keys(cart).length === 0) {
        showToast('Your cart is empty!', 'warning');
        return;
    }
    $('#checkoutModal').modal('show');
});

// Checkout form submission
$('#checkout-form').on('submit', function(e) {
    e.preventDefault();

    if (!this.checkValidity()) {
        $(this).addClass('was-validated');
        return;
    }

    const formData = new FormData(this);
    const cart = getCart();

    // Add cart data to form
    formData.append('cart_data', JSON.stringify(cart));

    showLoading();

    $.ajax({
        url: '../includes/process_order.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            hideLoading();
            try {
                const result = JSON.parse(response);
                if (result.success) {
                    clearCart();
                    $('#checkoutModal').modal('hide');
                    window.location.href = 'order_confirmation.php?order_id=' + result.order_id;
                } else {
                    showToast('Error: ' + result.message, 'danger');
                }
            } catch (e) {
                showToast('Error processing order. Please try again.', 'danger');
            }
        },
        error: function() {
            hideLoading();
            showToast('Error processing order. Please try again.', 'danger');
        }
    });
});
";
?>

<?php include '../includes/footer.php'; ?>