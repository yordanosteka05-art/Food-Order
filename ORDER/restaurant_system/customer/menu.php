<?php
session_start();
require_once '../includes/db.php';

// Get order method from URL parameter or localStorage
$order_method = isset($_GET['method']) ? sanitize($_GET['method']) : 'delivery';
$search_query = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Validate order method
if (!in_array($order_method, ['delivery', 'dine_in', 'pickup'])) {
    $order_method = 'delivery';
}

$page_title = "Menu - " . getOrderTypeLabel($order_method);

// Get categories and menu items
$categories = [];
$menu_items = [];

try {
    // Get categories
    $stmt = db()->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    $categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Get menu items with category info
    $stmt = db()->prepare("
        SELECT mi.*, c.name as category_name
        FROM menu_items mi
        LEFT JOIN categories c ON mi.category_id = c.id
        WHERE mi.is_available = TRUE
        ORDER BY c.name, mi.name
    ");
    $stmt->execute();
    $menu_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

} catch (Exception $e) {
    error_log("Menu loading error: " . $e->getMessage());
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-1">Our Menu</h1>
                    <p class="text-white-50 mb-0">
                        Order Type: <span class="badge bg-primary"><?php echo getOrderTypeLabel($order_method); ?></span>
                        <?php if ($search_query): ?>
                            | Search: "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                        <?php endif; ?>
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-back" data-back-url="index.php">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </button>
                    <a href="cart.php" class="btn btn-primary position-relative">
                        <i class="fas fa-shopping-cart me-2"></i>Cart
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Method Selector -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-utensils me-2"></i>Change Order Method
                    </h5>
                    <div class="order-method-selector">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="method-option <?php echo $order_method === 'delivery' ? 'selected' : ''; ?>" data-method="delivery">
                                    <input class="form-check-input d-none" type="radio" name="order_method" id="delivery_method"
                                           value="delivery" <?php echo $order_method === 'delivery' ? 'checked' : ''; ?>>
                                    <label class="form-check-label d-block" for="delivery_method">
                                        <i class="fas fa-truck method-icon text-primary"></i>
                                        <strong>Delivery</strong>
                                        <small class="text-white-50 d-block">Get food delivered to your address</small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="method-option <?php echo $order_method === 'dine_in' ? 'selected' : ''; ?>" data-method="dine_in">
                                    <input class="form-check-input d-none" type="radio" name="order_method" id="dine_in_method"
                                           value="dine_in" <?php echo $order_method === 'dine_in' ? 'checked' : ''; ?>>
                                    <label class="form-check-label d-block" for="dine_in_method">
                                        <i class="fas fa-utensils method-icon text-success"></i>
                                        <strong>Dine In</strong>
                                        <small class="text-white-50 d-block">Enjoy food at our restaurant</small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="method-option <?php echo $order_method === 'pickup' ? 'selected' : ''; ?>" data-method="pickup">
                                    <input class="form-check-input d-none" type="radio" name="order_method" id="pickup_method"
                                           value="pickup" <?php echo $order_method === 'pickup' ? 'checked' : ''; ?>>
                                    <label class="form-check-label d-block" for="pickup_method">
                                        <i class="fas fa-shopping-bag method-icon text-warning"></i>
                                        <strong>Pick Up</strong>
                                        <small class="text-white-50 d-block">Pick up your order at counter</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="search-container">
                                <input type="text" class="search-input" id="menu-search"
                                       placeholder="Search menu items..."
                                       value="<?php echo htmlspecialchars($search_query); ?>">
                                <i class="fas fa-search search-icon"></i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="category-filter">
                                <option value="all">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" <?php echo isset($_GET['category']) && $_GET['category'] == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Items Grid -->
    <div class="row" id="menu-grid">
        <?php if (empty($menu_items)): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No menu items available</h4>
                        <p class="text-white-50">Please check back later or contact us for more information.</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php
            $current_category = '';
            foreach ($menu_items as $item):
                if ($current_category !== $item['category_name']):
                    if ($current_category !== '') echo '</div>';
                    $current_category = $item['category_name'];
            ?>
                    <div class="col-12 mb-4">
                        <h3 class="text-white border-bottom border-primary pb-2 mb-3">
                            <i class="fas fa-circle text-primary me-2" style="font-size: 0.5em;"></i>
                            <?php echo htmlspecialchars($current_category); ?>
                        </h3>
                    </div>
                    <div class="row">
            <?php endif; ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 menu-item"
                             data-category="<?php echo $item['category_id']; ?>"
                             data-name="<?php echo htmlspecialchars(strtolower($item['name'])); ?>"
                             data-description="<?php echo htmlspecialchars(strtolower($item['description'])); ?>">
                            <div class="card h-100">
                                <?php if ($item['image']): ?>
                                    <img src="../assets/images/<?php echo htmlspecialchars($item['image']); ?>"
                                         class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                         style="height: 200px;">
                                        <i class="fas fa-utensils fa-3x text-white"></i>
                                    </div>
                                <?php endif; ?>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <p class="card-text text-white-50 flex-grow-1"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <span class="price h5 text-primary mb-0"><?php echo formatCurrency($item['price']); ?></span>
                                        <button class="btn btn-primary add-to-cart-btn"
                                                data-item-id="<?php echo $item['id']; ?>"
                                                data-item-name="<?php echo htmlspecialchars($item['name']); ?>"
                                                data-item-price="<?php echo $item['price']; ?>"
                                                data-item-image="<?php echo htmlspecialchars($item['image'] ?? ''); ?>">
                                            <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
            <?php endforeach; ?>
                    </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Cart Preview -->
<div class="cart-preview" id="cart-preview" style="display: none;">
    <div class="cart-preview-header">
        <h6 class="mb-0">Item added to cart!</h6>
        <button class="btn-close btn-close-white" id="close-preview"></button>
    </div>
    <div class="cart-preview-body">
        <p class="mb-2">Total items: <span id="preview-count">0</span></p>
        <p class="mb-3">Total: <span id="preview-total">$0.00</span></p>
        <a href="cart.php" class="btn btn-primary btn-sm w-100">View Cart</a>
    </div>
</div>

<style>
.method-option {
    border: 2px solid rgba(71, 85, 105, 0.3);
    border-radius: var(--border-radius-lg);
    padding: 1.5rem;
    text-align: center;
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

.method-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    display: block;
}

.search-container {
    position: relative;
}

.search-input {
    width: 100%;
    padding: 0.75rem 3rem 0.75rem 1rem;
    border: 2px solid rgba(71, 85, 105, 0.3);
    border-radius: var(--border-radius);
    background: rgba(51, 65, 85, 0.6);
    color: var(--gray-100);
    transition: var(--transition);
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    background: rgba(51, 65, 85, 0.8);
    outline: none;
}

.search-input::placeholder {
    color: var(--gray-400);
}

.search-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
}

.cart-preview {
    position: fixed;
    top: 20px;
    right: 20px;
    width: 300px;
    background: rgba(30, 41, 59, 0.95);
    border: 1px solid rgba(71, 85, 105, 0.3);
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-xl);
    z-index: 1050;
    backdrop-filter: blur(10px);
}

.cart-preview-header {
    padding: 1rem;
    border-bottom: 1px solid rgba(71, 85, 105, 0.3);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-preview-body {
    padding: 1rem;
}

@media (max-width: 768px) {
    .cart-preview {
        width: calc(100vw - 40px);
        left: 20px;
        right: 20px;
    }
}
</style>

<?php
$extra_js = "
// Order method change
$('.method-option').on('click', function() {
    const method = $(this).data('method');
    $('.method-option').removeClass('selected');
    $(this).addClass('selected');

    // Store method preference
    localStorage.setItem('selected_order_method', method);

    // Update URL and reload
    const url = new URL(window.location);
    url.searchParams.set('method', method);
    window.location.href = url.toString();
});

// Search functionality
$('#menu-search').on('input', function() {
    const query = $(this).val().toLowerCase();

    $('.menu-item').each(function() {
        const item = $(this);
        const itemName = item.data('name');
        const itemDesc = item.data('description');

        if (itemName.includes(query) || itemDesc.includes(query)) {
            item.fadeIn();
        } else {
            item.fadeOut();
        }
    });
});

// Category filter
$('#category-filter').on('change', function() {
    const categoryId = $(this).val();
    if (categoryId === 'all') {
        $('.menu-item').fadeIn();
    } else {
        $('.menu-item').hide();
        $('.menu-item[data-category=\"' + categoryId + '\"]').fadeIn();
    }
});

// Cart preview functionality
function showCartPreview() {
    const cart = getCart();
    let count = 0;
    let total = 0;

    for (const item in cart) {
        count += cart[item].quantity;
        total += cart[item].price * cart[item].quantity;
    }

    $('#preview-count').text(count);
    $('#preview-total').text(formatCurrency(total));
    $('#cart-preview').fadeIn();

    // Auto hide after 3 seconds
    setTimeout(function() {
        $('#cart-preview').fadeOut();
    }, 3000);
}

$('#close-preview').on('click', function() {
    $('#cart-preview').fadeOut();
});

// Initialize search if query exists
$(document).ready(function() {
    const searchQuery = '{$search_query}';
    if (searchQuery) {
        $('#menu-search').trigger('input');
    }
});
";
?>

<?php include '../includes/footer.php'; ?>