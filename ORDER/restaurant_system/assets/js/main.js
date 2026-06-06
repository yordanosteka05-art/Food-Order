// Restaurant Management System - Enhanced Main JavaScript
$(document).ready(function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Phone number validation - only allow numeric input
    $(document).on('input', 'input[name="phone"], input[name="customer_phone"]', function() {
        let phone = $(this).val();
        // Remove any non-numeric characters
        phone = phone.replace(/\D/g, '');
        $(this).val(phone);
    });

    // Back button functionality
    $('.btn-back, .back-btn').on('click', function(e) {
        e.preventDefault();
        const backUrl = $(this).data('back-url') || getBackUrl();
        if (backUrl) {
            window.location.href = backUrl;
        } else if (window.history.length > 1) {
            window.history.back();
        } else {
            // Fallback: go to home page based on current location
            const currentPath = window.location.pathname;
            if (currentPath.includes('/admin/')) {
                window.location.href = 'dashboard.php';
            } else if (currentPath.includes('/kitchen/')) {
                window.location.href = 'dashboard.php';
            } else {
                window.location.href = 'index.php';
            }
        }
    });

    // Auto-refresh for kitchen dashboard
    if (window.location.pathname.includes('/kitchen/dashboard.php')) {
        setInterval(function() {
            // Only refresh if no modal is open
            if (!$('.modal').hasClass('show')) {
                location.reload();
            }
        }, 30000); // Refresh every 30 seconds
    }

    // Cart functionality
    updateCartCount();

    // Add to cart animation
    $(document).on('click', '.add-to-cart-btn', function() {
        const btn = $(this);
        const originalHtml = btn.html();
        const itemId = btn.data('item-id');
        const itemName = btn.data('item-name');
        const itemPrice = btn.data('item-price');
        const itemImage = btn.data('item-image');

        // Add loading state
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Adding...');
        btn.prop('disabled', true);

        // Add to cart
        addToCart(itemId, itemName, itemPrice, itemImage);

        // Success animation
        setTimeout(function() {
            btn.html('<i class="fas fa-check me-2"></i>Added!');
            btn.removeClass('btn-primary').addClass('btn-success');

            setTimeout(function() {
                btn.html(originalHtml);
                btn.removeClass('btn-success').addClass('btn-primary');
                btn.prop('disabled', false);
                updateCartCount();

                // Show brief cart preview
                showCartPreview();
            }, 1000);
        }, 500);
    });

    // Remove from cart
    $(document).on('click', '.remove-from-cart', function() {
        const itemId = $(this).data('item-id');
        const itemName = $(this).data('item-name') || 'this item';

        if (confirm(`Remove "${itemName}" from your cart?`)) {
            removeFromCart(itemId);
            updateCartDisplay();
        }
    });

    // Update cart quantity
    $(document).on('change', '.cart-quantity', function() {
        const itemId = $(this).data('item-id');
        const quantity = parseInt($(this).val());

        if (quantity > 0) {
            updateCartQuantity(itemId, quantity);
        } else {
            removeFromCart(itemId);
        }
        updateCartDisplay();
    });

    // Order type selection
    $(document).on('change', 'input[name="order_type"]', function() {
        const orderType = $(this).val();
        toggleOrderFormFields(orderType);
        updateOrderSummary();
    });

    // Order method selection (visual)
    $(document).on('click', '.method-option', function() {
        const method = $(this).data('method');
        $('.method-option').removeClass('selected');
        $(this).addClass('selected');
        $(`input[name="order_type"][value="${method}"]`).prop('checked', true).trigger('change');
    });

    // Form validation
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });

    // Alert auto-dismiss
    $('.alert').each(function() {
        const alert = $(this);
        setTimeout(function() {
            alert.fadeOut('slow', function() {
                alert.remove();
            });
        }, 5000);
    });

    // Search functionality with order method integration
    $('#menu-search').on('input', function() {
        const query = $(this).val().toLowerCase();
        const selectedMethod = $('.method-option.selected').data('method') || 'all';

        $('.menu-item').each(function() {
            const item = $(this);
            const itemName = item.find('.card-title').text().toLowerCase();
            const itemDesc = item.find('.card-text').text().toLowerCase();
            const itemCategory = item.data('category');

            let show = true;

            // Text search
            if (query && !itemName.includes(query) && !itemDesc.includes(query)) {
                show = false;
            }

            // Method filter (if implemented)
            if (selectedMethod !== 'all' && itemCategory !== selectedMethod) {
                // Add method-based filtering logic here if needed
            }

            if (show) {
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
            $(`.menu-item[data-category="${categoryId}"]`).fadeIn();
        }
    });

    // Print functionality
    $('.btn-print').on('click', function() {
        window.print();
    });

    // External links open in new tabs (already handled by target="_blank")

    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        const target = $($(this).attr('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 70
            }, 500);
        }
    });

    // Initialize page-specific functionality
    initializePage();
});

// Cart management functions
function getCart() {
    const cart = localStorage.getItem('restaurant_cart');
    return cart ? JSON.parse(cart) : {};
}

function saveCart(cart) {
    localStorage.setItem('restaurant_cart', JSON.stringify(cart));
    updateCartCount();
}

function addToCart(itemId, name, price, image) {
    const cart = getCart();
    if (cart[itemId]) {
        cart[itemId].quantity += 1;
    } else {
        cart[itemId] = {
            name: name,
            price: parseFloat(price),
            image: image || '',
            quantity: 1
        };
    }
    saveCart(cart);
}

function removeFromCart(itemId) {
    const cart = getCart();
    delete cart[itemId];
    saveCart(cart);
}

function updateCartQuantity(itemId, quantity) {
    const cart = getCart();
    if (cart[itemId]) {
        if (quantity <= 0) {
            delete cart[itemId];
        } else {
            cart[itemId].quantity = parseInt(quantity);
        }
        saveCart(cart);
    }
}

function clearCart() {
    localStorage.removeItem('restaurant_cart');
    updateCartCount();
}

function getCartTotal() {
    const cart = getCart();
    let total = 0;
    for (const item in cart) {
        total += cart[item].price * cart[item].quantity;
    }
    return total.toFixed(2);
}

function updateCartCount() {
    const cart = getCart();
    let count = 0;
    for (const item in cart) {
        count += cart[item].quantity;
    }
    $('#cart-count').text(count);
}

function updateCartDisplay() {
    updateCartCount();
    // Update cart total if on cart page
    if ($('#cart-total').length) {
        const total = getCartTotal();
        $('#cart-total').text(formatCurrency(total));
    }
}

function showCartPreview() {
    const cart = getCart();
    if (Object.keys(cart).length > 0) {
        // Could show a toast or mini cart preview
        showToast('Item added to cart!', 'success');
    }
}

// Order form field toggling
function toggleOrderFormFields(orderType) {
    // Hide all conditional fields first
    $('.dine-in-fields, .delivery-fields, .pickup-fields').hide();

    // Show relevant fields based on order type
    if (orderType === 'dine_in') {
        $('.dine-in-fields').show();
        $('.method-option[data-method="dine_in"]').addClass('selected');
    } else if (orderType === 'delivery') {
        $('.delivery-fields').show();
        $('.method-option[data-method="delivery"]').addClass('selected');
    } else if (orderType === 'pickup') {
        $('.pickup-fields').show();
        $('.method-option[data-method="pickup"]').addClass('selected');
    }
}

// Update order summary
function updateOrderSummary() {
    const subtotal = parseFloat(getCartTotal());
    const orderType = $('input[name="order_type"]:checked').val();
    const deliveryFee = orderType === 'delivery' ? 2.99 : 0;
    const tax = subtotal * 0.08; // 8% tax
    const total = subtotal + tax + deliveryFee;

    if ($('#subtotal').length) {
        $('#subtotal').text(formatCurrency(subtotal));
        $('#tax').text(formatCurrency(tax));
        $('#delivery-fee').text(formatCurrency(deliveryFee));
        $('#total').text(formatCurrency(total));
    }
}

// Utility functions
function formatCurrency(amount) {
    return '$' + parseFloat(amount).toFixed(2);
}

function getBackUrl() {
    // This could be enhanced to determine the correct back URL based on referer
    return document.referrer || 'index.php';
}

function initializePage() {
    // Page-specific initialization
    const currentPath = window.location.pathname;

    // Initialize cart on cart page
    if (currentPath.includes('/cart.php')) {
        loadCartItems();
    }

    // Initialize order method selection
    const orderType = $('input[name="order_type"]:checked').val();
    if (orderType) {
        toggleOrderFormFields(orderType);
    }
}

function loadCartItems() {
    const cart = getCart();
    const container = $('#cart-items-container');

    if (Object.keys(cart).length === 0) {
        container.html(`
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Your cart is empty</h4>
                <p class="text-white-50">Add some delicious items from our menu!</p>
                <a href="menu.php" class="btn btn-primary">
                    <i class="fas fa-utensils me-2"></i>Browse Menu
                </a>
            </div>
        `);
        return;
    }

    let cartHtml = '';
    let total = 0;

    for (const itemId in cart) {
        const item = cart[itemId];
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        cartHtml += `
            <div class="cart-item mb-3">
                <img src="../assets/images/${item.image || 'placeholder.jpg'}" alt="${item.name}">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="text-white-50 mb-2">${formatCurrency(item.price)} each</p>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-danger me-2 remove-from-cart" data-item-id="${itemId}" data-item-name="${item.name}">
                            <i class="fas fa-trash"></i>
                        </button>
                        <input type="number" class="form-control form-control-sm cart-quantity" value="${item.quantity}"
                               min="1" data-item-id="${itemId}" style="width: 80px;">
                    </div>
                </div>
                <div class="text-end">
                    <h5 class="text-primary mb-0">${formatCurrency(itemTotal)}</h5>
                </div>
            </div>
        `;
    }

    container.html(cartHtml);
    updateOrderSummary();
}

// Toast notification
function showToast(message, type = 'info') {
    const toastClass = 'alert-' + type;
    const toast = $(`
        <div class="alert ${toastClass} alert-dismissible fade show position-fixed"
             style="top: 20px; right: 20px; z-index: 10000; min-width: 300px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    $('body').append(toast);

    setTimeout(function() {
        toast.fadeOut('slow', function() {
            toast.remove();
        });
    }, 3000);
}

// Loading overlay
function showLoading() {
    $('body').append(`
        <div id="loading-overlay" style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        ">
            <div class="spinner"></div>
        </div>
    `);
}

function hideLoading() {
    $('#loading-overlay').remove();
}

// AJAX helper
function makeAjaxRequest(url, data, successCallback, errorCallback) {
    showLoading();
    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        success: function(response) {
            hideLoading();
            if (successCallback) successCallback(response);
        },
        error: function(xhr, status, error) {
            hideLoading();
            console.error('AJAX Error:', error);
            if (errorCallback) errorCallback(xhr, status, error);
        }
    });
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast('Copied to clipboard!', 'success');
    });
}

// Confirm dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}