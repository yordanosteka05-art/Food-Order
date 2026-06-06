<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: login.php");
    exit;
}

$page_title = "Manage Menu";

// Handle form submissions
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'add_category') {
            $name = sanitize($_POST['category_name']);
            $description = sanitize($_POST['category_description']);

            if (!empty($name)) {
                try {
                    $stmt = db()->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
                    $stmt->bind_param("ss", $name, $description);
                    $stmt->execute();
                    $message = "Category added successfully!";
                    $message_type = "success";
                } catch (Exception $e) {
                    $message = "Error adding category: " . $e->getMessage();
                    $message_type = "danger";
                }
            }
        } elseif ($action === 'add_item') {
            $name = sanitize($_POST['item_name']);
            $description = sanitize($_POST['item_description']);
            $price = floatval($_POST['item_price']);
            $category_id = intval($_POST['category_id']);
            $is_available = isset($_POST['is_available']) ? 1 : 0;

            if (!empty($name) && $price > 0 && $category_id > 0) {
                try {
                    $stmt = db()->prepare("
                        INSERT INTO menu_items (name, description, price, category_id, is_available)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->bind_param("ssdii", $name, $description, $price, $category_id, $is_available);
                    $stmt->execute();
                    $message = "Menu item added successfully!";
                    $message_type = "success";
                } catch (Exception $e) {
                    $message = "Error adding menu item: " . $e->getMessage();
                    $message_type = "danger";
                }
            }
        } elseif ($action === 'update_item') {
            $id = intval($_POST['item_id']);
            $name = sanitize($_POST['item_name']);
            $description = sanitize($_POST['item_description']);
            $price = floatval($_POST['item_price']);
            $category_id = intval($_POST['category_id']);
            $is_available = isset($_POST['is_available']) ? 1 : 0;

            if (!empty($name) && $price > 0 && $category_id > 0) {
                try {
                    $stmt = db()->prepare("
                        UPDATE menu_items
                        SET name = ?, description = ?, price = ?, category_id = ?, is_available = ?
                        WHERE id = ?
                    ");
                    $stmt->bind_param("ssdiii", $name, $description, $price, $category_id, $is_available, $id);
                    $stmt->execute();
                    $message = "Menu item updated successfully!";
                    $message_type = "success";
                } catch (Exception $e) {
                    $message = "Error updating menu item: " . $e->getMessage();
                    $message_type = "danger";
                }
            }
        } elseif ($action === 'delete_item') {
            $id = intval($_POST['item_id']);
            try {
                $stmt = db()->prepare("DELETE FROM menu_items WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $message = "Menu item deleted successfully!";
                $message_type = "success";
            } catch (Exception $e) {
                $message = "Error deleting menu item: " . $e->getMessage();
                $message_type = "danger";
            }
        }
    }
}

// Get categories and menu items
$categories = [];
$menu_items = [];

try {
    $stmt = db()->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    $categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $stmt = db()->prepare("
        SELECT mi.*, c.name as category_name
        FROM menu_items mi
        LEFT JOIN categories c ON mi.category_id = c.id
        ORDER BY c.name, mi.name
    ");
    $stmt->execute();
    $menu_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

} catch (Exception $e) {
    error_log("Menu management error: " . $e->getMessage());
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0">Manage Menu</h1>
                    <p class="text-white-50 mb-0">Add, edit, and organize your restaurant menu</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-back" data-back-url="dashboard.php">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="fas fa-plus me-2"></i>Add Category
                    </button>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="fas fa-plus me-2"></i>Add Menu Item
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i><?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Menu Items Grid -->
    <div class="row">
        <?php
        $current_category = '';
        foreach ($menu_items as $item):
            if ($current_category !== $item['category_name']):
                if ($current_category !== '') echo '</div>';
                $current_category = $item['category_name'];
        ?>
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?php echo htmlspecialchars($current_category); ?></h5>
                            <span class="badge bg-primary">
                                <?php echo count(array_filter($menu_items, function($i) use ($current_category) { return $i['category_name'] === $current_category; })); ?> items
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row">
        <?php endif; ?>

                                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                    <div class="menu-item-admin card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                                            data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item edit-item" href="#" data-item='<?php echo json_encode($item); ?>'>
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        </a></li>
                                                        <li><a class="dropdown-item text-danger delete-item" href="#"
                                                               data-item-id="<?php echo $item['id']; ?>" data-item-name="<?php echo htmlspecialchars($item['name']); ?>">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <p class="card-text text-white-50 small"><?php echo htmlspecialchars($item['description']); ?></p>

                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="price h6 text-primary mb-0"><?php echo formatCurrency($item['price']); ?></span>
                                                <span class="badge <?php echo $item['is_available'] ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

        <?php endforeach; ?>

        <?php if ($current_category !== ''): ?>
                            </div>
                        </div>
                    </div>
                </div>
        <?php endif; ?>

        <?php if (empty($menu_items)): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No menu items found</h4>
                        <p class="text-white-50">Start by adding categories and menu items to your restaurant.</p>
                        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="fas fa-plus me-2"></i>Add Category
                        </button>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal">
                            <i class="fas fa-plus me-2"></i>Add Menu Item
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_category">
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="category_name" name="category_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="category_description" class="form-label">Description</label>
                        <textarea class="form-control" id="category_description" name="category_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Menu Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_item">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="item_name" class="form-label">Item Name *</label>
                                <input type="text" class="form-control" id="item_name" name="item_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="item_price" class="form-label">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="item_price" name="item_price"
                                           step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category *</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="item_description" class="form-label">Description</label>
                        <textarea class="form-control" id="item_description" name="item_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available" checked>
                            <label class="form-check-label" for="is_available">
                                Available for ordering
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add Menu Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Menu Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_item">
                    <input type="hidden" name="item_id" id="edit_item_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_item_name" class="form-label">Item Name *</label>
                                <input type="text" class="form-control" id="edit_item_name" name="item_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_item_price" class="form-label">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="edit_item_price" name="item_price"
                                           step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_id" class="form-label">Category *</label>
                        <select class="form-select" id="edit_category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_item_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_item_description" name="item_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="edit_is_available" name="is_available">
                            <label class="form-check-label" for="edit_is_available">
                                Available for ordering
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="delete_item_name"></strong>?</p>
                <p class="text-danger small">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="delete_item">
                    <input type="hidden" name="item_id" id="delete_item_id">
                    <button type="submit" class="btn btn-danger">Delete Item</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.menu-item-admin {
    transition: var(--transition);
}

.menu-item-admin:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.dropdown-menu {
    background: rgba(31, 41, 55, 0.95);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(75, 85, 99, 0.3);
}

.dropdown-item {
    color: var(--gray-100);
}

.dropdown-item:hover {
    background: rgba(55, 65, 81, 0.8);
    color: var(--light-color);
}
</style>

<?php
$extra_js = "
// Edit item functionality
$('.edit-item').on('click', function(e) {
    e.preventDefault();
    var item = $(this).data('item');

    $('#edit_item_id').val(item.id);
    $('#edit_item_name').val(item.name);
    $('#edit_item_description').val(item.description);
    $('#edit_item_price').val(item.price);
    $('#edit_category_id').val(item.category_id);
    $('#edit_is_available').prop('checked', item.is_available == 1);

    $('#editItemModal').modal('show');
});

// Delete item functionality
$('.delete-item').on('click', function(e) {
    e.preventDefault();
    var itemId = $(this).data('item-id');
    var itemName = $(this).data('item-name');

    $('#delete_item_id').val(itemId);
    $('#delete_item_name').text(itemName);

    $('#deleteItemModal').modal('show');
});
";
?>

<?php include '../includes/footer.php'; ?>